
<?php
$order = $order ?? [];
$details = $details ?? [];

ob_start();

$grandTotal = 0;
?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Invoice</h2>
        <div>
            <button type="button" class="btn btn-primary"
                    onclick="window.print()">Print Invoice</button>

            <a href="<?= BASE_URL ?>index.php?controller=ordercontroller&action=index"
               class="btn btn-secondary">Back to Orders</a>
        </div>
    </div>

    <div class="card shadow-sm" id="invoice">
        <div class="card-body p-4">

            <div class="row mb-4">
                <div class="col-sm-6">
                    <h3>Weekly Desk Pad Calendars</h3>
                    <p class="mb-0">Sales Invoice</p>
                </div>

                <div class="col-sm-6 text-sm-end">
                    <h4>INVOICE</h4>
                    <p class="mb-0">
                        <strong>Invoice No:</strong>
                        INV-<?= htmlspecialchars($order['fld_order_num'] ?? '') ?>
                    </p>
                    <p>
                        <strong>Order Date:</strong>
                        <?= htmlspecialchars($order['fld_order_date'] ?? '') ?>
                    </p>
                </div>
            </div>

            <hr>

            <div class="row mb-4">
                <div class="col-sm-6">
                    <h5>Bill To</h5>
                    <p class="mb-1">
                        <strong>
                            <?= htmlspecialchars($order['fld_customer_name'] ?? $order['fld_customer_num'] ?? '') ?>
                        </strong>
                    </p>

                    <?php if (!empty($order['fld_customer_phone'])): ?>
                        <p class="mb-1">
                            <?= htmlspecialchars($order['fld_customer_phone']) ?>
                        </p>
                    <?php endif; ?>
                </div>

                <div class="col-sm-6">
                    <h5>Order Information</h5>
                    <p class="mb-1">
                        <strong>Order No:</strong>
                        <?= htmlspecialchars($order['fld_order_num'] ?? '') ?>
                    </p>
                    <p class="mb-1">
                        <strong>Handled By:</strong>
                        <?= htmlspecialchars($order['fld_staff_name'] ?? $order['fld_staff_num'] ?? '') ?>
                    </p>

                    <?php if (!empty($order['fld_staff_email'])): ?>
                        <p class="mb-1">
                            <strong>Staff Email:</strong>
                            <?= htmlspecialchars($order['fld_staff_email']) ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Product</th>
                            <th class="text-end">Quantity</th>
                            <th class="text-end">Unit Price (RM)</th>
                            <th class="text-end">Total (RM)</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (!empty($details)): ?>
                            <?php foreach ($details as $index => $detail): ?>
                                <?php
                                $lineTotal =
                                    (float) ($detail['fld_product_price'] ?? 0)
                                    * (int) ($detail['fld_order_detail_quantity'] ?? 0);

                                $grandTotal += $lineTotal;
                                ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <?= htmlspecialchars($detail['fld_product_name'] ?? $detail['fld_product_num'] ?? '') ?>
                                    </td>
                                    <td class="text-end">
                                        <?= (int) ($detail['fld_order_detail_quantity'] ?? 0) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format((float) ($detail['fld_product_price'] ?? 0), 2) ?>
                                    </td>
                                    <td class="text-end">
                                        <?= number_format($lineTotal, 2) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center">
                                    No products found for this order.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>

                    <tfoot>
                        <tr>
                            <th colspan="4" class="text-end">
                                Grand Total (RM)
                            </th>
                            <th class="text-end">
                                <?= number_format($grandTotal, 2) ?>
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <div class="mt-4">
                <p><strong>Thank you for your purchase!</strong></p>
            </div>

        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
