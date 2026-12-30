<?php
$currentRole = $_SESSION['staff_role'] ?? '';
$isAdmin = ($currentRole === 'Admin');
?>

<div class="col-md-3">

    <!-- Logged-in Staff Information -->
    <div class="card mb-3">
        <div class="card-body">

            <div class="d-flex align-items-center mb-2">
                <i class="bi bi-person-circle fs-2 me-2"></i>

                <div>
                    <strong>
                        <?= htmlspecialchars($_SESSION['staff_name'] ?? '') ?>
                    </strong>

                    <div class="text-muted small">
                        <?= htmlspecialchars($currentRole) ?>
                    </div>
                </div>
            </div>

            <div class="small text-muted">
                <i class="bi bi-envelope"></i>
                <?= htmlspecialchars($_SESSION['staff_email'] ?? '') ?>
            </div>

            <a href="<?= BASE_URL ?>home.php?controller=logincontroller&action=logout"
               class="btn btn-outline-danger btn-sm w-100 mt-3">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>

        </div>
    </div>

    <!-- Navigation Menu -->
    <div class="list-group mb-3">

        <a href="<?= BASE_URL ?>home.php"
           class="list-group-item list-group-item-action">
            Home
        </a>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>home.php?controller=dashboardcontroller&action=index"
               class="list-group-item list-group-item-action">
                Dashboard
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>home.php?controller=productcontroller&action=index"
           class="list-group-item list-group-item-action">
            Products
        </a>

        <?php if ($isAdmin): ?>
            <a href="<?= BASE_URL ?>home.php?controller=customercontroller&action=index"
               class="list-group-item list-group-item-action">
                Customers
            </a>

            <a href="<?= BASE_URL ?>home.php?controller=staffcontroller&action=index"
               class="list-group-item list-group-item-action">
                Staffs
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>home.php?controller=ordercontroller&action=index"
           class="list-group-item list-group-item-action">
            Orders
        </a>

    </div>

</div>