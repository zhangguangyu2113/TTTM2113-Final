
<?php
ob_start();

require_once __DIR__ . '/../core/database.php';

$database = new Database();
$conn = $database->getConnection();

$product_result = $conn->query("SELECT COUNT(*) FROM tbl_products_a215526");
$customer_result = $conn->query("SELECT COUNT(*) FROM tbl_customers_a215526");
$staff_result = $conn->query("SELECT COUNT(*) FROM tbl_staffs_a215526");
$order_result = $conn->query("SELECT COUNT(*) FROM tbl_orders_a215526");

$product_count = $product_result->fetchColumn();
$customer_count = $customer_result->fetchColumn();
$staff_count = $staff_result->fetchColumn();
$order_count = $order_result->fetchColumn();
?>

<div class="container-fluid">
    <h2>Welcome to Weekly Desk Pad Calendars</h2>
    <p class="text-muted">Sales and Management System</p>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary h-100">
                <div class="card-body">
                    <h5 class="card-title">Products</h5>
                    <h2><?= (int)$product_count ?></h2>
                    <a href="<?= BASE_URL ?>home.php?controller=productcontroller&action=index" class="btn btn-light btn-sm">Manage Products</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success h-100">
                <div class="card-body">
                    <h5 class="card-title">Customers</h5>
                    <h2><?= (int)$customer_count ?></h2>
                    <a href="<?= BASE_URL ?>home.php?controller=customercontroller&action=index" class="btn btn-light btn-sm">Manage Customers</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning h-100">
                <div class="card-body">
                    <h5 class="card-title">Staffs</h5>
                    <h2><?= (int)$staff_count ?></h2>
                    <a href="<?= BASE_URL ?>home.php?controller=staffcontroller&action=index" class="btn btn-dark btn-sm">Manage Staffs</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-info h-100">
                <div class="card-body">
                    <h5 class="card-title">Orders</h5>
                    <h2><?= (int)$order_count ?></h2>
                    <a href="<?= BASE_URL ?>home.php?controller=ordercontroller&action=index" class="btn btn-light btn-sm">Manage Orders</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <h5>Quick Links</h5>
        </div>
        <div class="card-body">
            <p>Use the links below to access the main system functions.</p>
            <a href="<?= BASE_URL ?>home.php?controller=productcontroller&action=index" class="btn btn-outline-primary me-2 mb-2">Products</a>
            <a href="<?= BASE_URL ?>home.php?controller=customercontroller&action=index" class="btn btn-outline-success me-2 mb-2">Customers</a>
            <a href="<?= BASE_URL ?>home.php?controller=staffcontroller&action=index" class="btn btn-outline-dark me-2 mb-2">Staffs</a>
            <a href="<?= BASE_URL ?>home.php?controller=ordercontroller&action=index" class="btn btn-outline-info me-2 mb-2">Orders</a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5>About the System</h5>
        </div>
        <div class="card-body">
            <p>
                This system helps manage weekly desk pad calendar products,
                customer records, staff information and customer orders.
            </p>
            <p class="mb-0">
                You can create and manage records, track orders,
                view order details and generate invoices.
            </p>
        </div>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
