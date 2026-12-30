
<?php
ob_start();

$customers = $customers ?? [];
$acustomer = $acustomer ?? null;
$flash = $flash ?? null;
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Customers</h2>
        <p class="text-muted mb-0">Manage and track all your customers</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">
            <i class="bi bi-person-plus text-primary me-2"></i>
            Customer Form
        </h5>

        <form action="<?= BASE_URL ?>index.php?controller=customercontroller&action=<?= isset($acustomer) ? 'update' : 'save' ?>"
              method="post" class="needs-validation" novalidate>

            <?php if (isset($acustomer)): ?>
                <input type="hidden" name="original_customer_num"
                       value="<?= htmlspecialchars($acustomer['fld_customer_num']) ?>">
            <?php endif; ?>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label">Customer ID *</label>
                    <input name="customer_num" type="text" class="form-control"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_num']) : '' ?>"
                        <?= isset($acustomer) ? 'readonly' : '' ?> required>
                    <div class="invalid-feedback">
                        Please enter the customer ID.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Customer Name *</label>
                    <input name="customer_name" type="text" class="form-control"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_name']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the customer name.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Gender *</label>
                    <select name="customer_gender" class="form-select" required>
                        <option value="">Select Gender</option>
                        <option value="Male" <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Male') ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= (isset($acustomer) && $acustomer['fld_customer_gender'] == 'Female') ? 'selected' : '' ?>>Female</option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a gender.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone *</label>
                    <input name="customer_phone" type="text" class="form-control"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_phone']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the customer phone number.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Register Date *</label>
                    <input name="customer_register_date" type="date" class="form-control"
                        value="<?= isset($acustomer) ? htmlspecialchars($acustomer['fld_customer_register_date']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please select a registration date.
                    </div>
                </div>
            </div>

            <hr class="mt-4 mb-3">

            <?php if (isset($acustomer)): ?>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= BASE_URL ?>index.php?controller=customercontroller&action=index"
                   class="btn btn-secondary">Cancel</a>
            <?php else: ?>
                <button type="submit" class="btn btn-success">Create</button>
            <?php endif; ?>

            <button type="reset" class="btn btn-secondary">Clear</button>
        </form>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Customer List</h5>

            <span class="badge bg-success">
                Total: <?= count($customers) ?> items
            </span>
        </div>

        <div class="table-responsive">
            <table id="customersTable" class="table table-bordered table-striped align-middle w-100">
                <thead class="table-light">
                    <tr>
                        <th class="export-col">Customer ID</th>
                        <th class="export-col">Name</th>
                        <th class="export-col">Gender</th>
                        <th class="export-col">Phone</th>
                        <th class="export-col">Register Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($customers)): ?>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><?= htmlspecialchars($customer['fld_customer_num']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_name']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_gender']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_phone']) ?></td>
                                <td><?= htmlspecialchars($customer['fld_customer_register_date']) ?></td>
                                <td>
                                    <a href="<?= BASE_URL ?>index.php?controller=customercontroller&action=edit&id=<?= rawurlencode($customer['fld_customer_num']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>index.php?controller=customercontroller&action=delete&id=<?= rawurlencode($customer['fld_customer_num']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No customers found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="customerToast"
         class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true">

        <div class="d-flex">
            <div class="toast-body">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close"></button>
        </div>
    </div>
</div>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toastEl = document.getElementById('customerToast');

    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });

        toast.show();
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const table = document.getElementById('customersTable');

    if (!table) return;

    if (typeof window.jQuery === 'undefined' ||
        !jQuery.fn ||
        !jQuery.fn.DataTable) {
        console.error('DataTables is not loaded. Check footer.php.');
        return;
    }

    if (jQuery.fn.DataTable.isDataTable(table)) return;

    jQuery(table).DataTable({
        pageLength: 10,
        lengthMenu: [5, 10, 25, 50, 100],
        ordering: true,
        searching: true,
        paging: true,
        info: true,
        autoWidth: false,
        scrollX: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
                className: 'btn btn-success btn-sm',
                title: 'Customers_List',
                exportOptions: {
                    columns: '.export-col'
                }
            }
        ],
        language: {
            search: 'Search customers:',
            lengthMenu: 'Show _MENU_ customers',
            info: 'Showing _START_ to _END_ of _TOTAL_ customers',
            infoEmpty: 'No customers available',
            infoFiltered: '(filtered from _MAX_ total customers)',
            zeroRecords: 'No matching customers found',
            emptyTable: 'No customers available',
            paginate: {
                first: 'First',
                last: 'Last',
                previous: 'Previous',
                next: 'Next'
            }
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
