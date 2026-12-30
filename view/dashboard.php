
<?php

$monthlySales = $monthlySales ?? [];
$bestProducts = $bestProducts ?? [];
$monthlyAnalysis = $monthlyAnalysis ?? '';
$productAnalysis = $productAnalysis ?? '';
$apiError = $apiError ?? '';

if (!function_exists('dashboard_render_markdown')) {

    function dashboard_inline_markdown($text)
    {
        // Text is escaped before reaching this function.
        $text = preg_replace(
            '/`([^`]+)`/',
            '<code>$1</code>',
            $text
        );

        $text = preg_replace(
            '/\*\*(.+?)\*\*/s',
            '<strong>$1</strong>',
            $text
        );

        $text = preg_replace(
            '/(?<!\*)\*([^*]+)\*(?!\*)/',
            '<em>$1</em>',
            $text
        );

        return $text;
    }

    function dashboard_render_markdown($markdown)
    {
        $markdown = trim((string)$markdown);

        // Remove escaped or ordinary Markdown horizontal-rule markers.
        $markdown = preg_replace(
            '/^\s*(?:\\\\\*{3,}|\*{3,}|-{3,}|_{3,})\s*$/m',
            '',
            $markdown
        );

        $lines = preg_split('/\r\n|\r|\n/', $markdown);

        $html = '';
        $listOpen = false;
        $listType = '';

        $closeList = function () use (&$html, &$listOpen, &$listType) {
            if ($listOpen) {
                $html .= '</' . $listType . '>';
                $listOpen = false;
                $listType = '';
            }
        };

        foreach ($lines as $line) {

            $line = trim($line);

            if ($line === '') {
                $closeList();
                continue;
            }

            // Horizontal rule
            if (preg_match('/^(---+|___+|\*\*\*+)$/', $line)) {
                $closeList();
                $html .= '<hr class="my-3">';
                continue;
            }

            // Escape all untrusted Gemini content first.
            $safe = htmlspecialchars(
                $line,
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            );

            // Headings
            if (preg_match('/^(#{1,6})\s+(.+)$/', $safe, $match)) {

                $closeList();

                $level = strlen($match[1]);

                // Keep headings readable inside the analysis cards.
                $headingLevel = min($level, 4);

                $html .= '<h' . $headingLevel . ' class="mt-3 mb-2">'
                    . dashboard_inline_markdown($match[2])
                    . '</h' . $headingLevel . '>';

                continue;
            }

            // Unordered list
            if (preg_match('/^[-*]\s+(.+)$/', $safe, $match)) {

                if (!$listOpen || $listType !== 'ul') {
                    $closeList();
                    $html .= '<ul class="mb-3">';
                    $listOpen = true;
                    $listType = 'ul';
                }

                $html .= '<li>'
                    . dashboard_inline_markdown($match[1])
                    . '</li>';

                continue;
            }

            // Ordered list
            if (preg_match('/^\d+\.\s+(.+)$/', $safe, $match)) {

                if (!$listOpen || $listType !== 'ol') {
                    $closeList();
                    $html .= '<ol class="mb-3">';
                    $listOpen = true;
                    $listType = 'ol';
                }

                $html .= '<li>'
                    . dashboard_inline_markdown($match[1])
                    . '</li>';

                continue;
            }

            $closeList();

            $html .= '<p class="mb-2">'
                . dashboard_inline_markdown($safe)
                . '</p>';
        }

        $closeList();

        return $html;
    }
}
?>

<style>
    .gemini-analysis {
        font-size: 0.95rem;
        line-height: 1.7;
        color: #343a40;
        overflow-wrap: anywhere;
    }

    .gemini-analysis h1,
    .gemini-analysis h2,
    .gemini-analysis h3,
    .gemini-analysis h4 {
        color: #212529;
        font-weight: 600;
    }

    .gemini-analysis h1 {
        font-size: 1.35rem;
    }

    .gemini-analysis h2 {
        font-size: 1.2rem;
    }

    .gemini-analysis h3 {
        font-size: 1.08rem;
    }

    .gemini-analysis h4 {
        font-size: 1rem;
    }

    .gemini-analysis p {
        margin-bottom: 0.75rem;
    }

    .gemini-analysis ul,
    .gemini-analysis ol {
        padding-left: 1.5rem;
    }

    .gemini-analysis li {
        margin-bottom: 0.4rem;
    }

    .gemini-analysis hr {
        border-color: #dee2e6;
    }

    .gemini-analysis code {
        background: #f1f3f5;
        padding: 2px 5px;
        border-radius: 4px;
    }
</style>

<div class="container-fluid">

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h2 class="mb-2">Dashboard</h2>
            <p class="text-muted mb-0">
                Welcome to Weekly Desk Pad Calendars Management System.
            </p>
        </div>
    </div>

    <!-- Navigation Cards -->

    <div class="row g-3 mb-4">

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Products</h5>
                    <p class="text-muted">Manage your products.</p>
                    <a href="<?= BASE_URL ?>home.php?controller=productcontroller&action=index"
                       class="btn btn-primary">View Products</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Customers</h5>
                    <p class="text-muted">Manage your customers.</p>
                    <a href="<?= BASE_URL ?>home.php?controller=customercontroller&action=index"
                       class="btn btn-primary">View Customers</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Staffs</h5>
                    <p class="text-muted">Manage your staffs.</p>
                    <a href="<?= BASE_URL ?>home.php?controller=staffcontroller&action=index"
                       class="btn btn-primary">View Staffs</a>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-3">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h5>Orders</h5>
                    <p class="text-muted">Manage customer orders.</p>
                    <a href="<?= BASE_URL ?>home.php?controller=ordercontroller&action=index"
                       class="btn btn-primary">View Orders</a>
                </div>
            </div>
        </div>

    </div>

    <!-- API Error -->

    <?php if ($apiError !== ''): ?>
        <div class="alert alert-warning">
            <strong>Gemini API Notice:</strong>
            <?= htmlspecialchars($apiError, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <!-- Analysis 1: Monthly Sales -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                <i class="bi bi-graph-up me-2"></i>
                Analysis 1: Monthly Sales Trend
            </h5>
        </div>

        <div class="card-body">

            <p class="text-muted">
                Monthly sales performance based on historical order records.
            </p>

            <div class="table-responsive mb-4">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Month</th>
                            <th>Total Orders</th>
                            <th>Quantity Sold</th>
                            <th>Estimated Sales (RM)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($monthlySales)): ?>

                            <?php foreach ($monthlySales as $month): ?>
                                <tr>
                                    <td>
                                        <?= htmlspecialchars($month['sales_month'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= number_format((int)$month['total_orders']) ?>
                                    </td>

                                    <td>
                                        <?= number_format((int)$month['total_quantity']) ?>
                                    </td>

                                    <td>
                                        RM <?= number_format((float)$month['total_sales'], 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="4" class="text-center text-muted">
                                    No historical sales data available.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <div class="border rounded p-3">

                <h6 class="text-primary mb-3">
                    <i class="bi bi-robot me-2"></i>
                    Gemini AI Sales Analysis
                </h6>

                <?php if ($monthlyAnalysis !== ''): ?>

                    <div class="gemini-analysis">
                        <?= dashboard_render_markdown($monthlyAnalysis) ?>
                    </div>

                <?php else: ?>

                    <p class="text-muted mb-0">
                        Gemini sales analysis is currently unavailable.
                        Please check the API configuration or quota.
                    </p>

                <?php endif; ?>

            </div>

        </div>
    </div>

    <!-- Analysis 2: Best-Selling Products -->

    <div class="card shadow-sm mb-4">

        <div class="card-header bg-success text-white">
            <h5 class="mb-0">
                <i class="bi bi-trophy me-2"></i>
                Analysis 2: Best-Selling Products
            </h5>
        </div>

        <div class="card-body">

            <p class="text-muted">
                Product ranking based on total quantities sold in historical orders.
            </p>

            <div class="table-responsive mb-4">

                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Rank</th>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Total Quantity Sold</th>
                            <th>Estimated Revenue (RM)</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (!empty($bestProducts)): ?>

                            <?php foreach ($bestProducts as $index => $product): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>

                                    <td>
                                        <?= htmlspecialchars($product['fld_product_num'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($product['fld_product_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </td>

                                    <td>
                                        <?= number_format((int)$product['total_quantity']) ?>
                                    </td>

                                    <td>
                                        RM <?= number_format((float)$product['estimated_revenue'], 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No product sales data available.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <div class="border rounded p-3">

                <h6 class="text-success mb-3">
                    <i class="bi bi-robot me-2"></i>
                    Gemini AI Product Performance Analysis
                </h6>

                <?php if ($productAnalysis !== ''): ?>

                    <div class="gemini-analysis">
                        <?= dashboard_render_markdown($productAnalysis) ?>
                    </div>

                <?php else: ?>

                    <p class="text-muted mb-0">
                        Gemini product analysis is currently unavailable.
                        Please check the API configuration or quota.
                    </p>

                <?php endif; ?>

            </div>

        </div>
    </div>

    <div class="alert alert-info">
        <strong>Note:</strong>
        Sales revenue is estimated using the current product prices
        stored in the database. Historical transaction prices are not
        separately stored in the current database design.
    </div>

</div>
