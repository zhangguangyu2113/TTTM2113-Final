
<?php
ob_start();

$staffs = $staffs ?? [];
$astaff = $astaff ?? null;
$flash = $flash ?? null;
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Staffs</h2>
        <p class="text-muted mb-0">Manage staff accounts, passwords and roles</p>
    </div>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body">
        <h5 class="mb-3">
            <i class="bi bi-person-badge text-primary me-2"></i>
            Staff Form
        </h5>

        <form action="<?= BASE_URL ?>index.php?controller=staffcontroller&action=<?= isset($astaff) ? 'update' : 'save' ?>"
              method="post" class="needs-validation" novalidate>

            <?php if (isset($astaff)): ?>
                <input type="hidden" name="original_staff_num"
                       value="<?= htmlspecialchars($astaff['fld_staff_num']) ?>">
            <?php endif; ?>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label class="form-label">Staff ID *</label>
                    <input name="staff_num" type="text" class="form-control"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_num']) : '' ?>"
                        <?= isset($astaff) ? 'readonly' : '' ?>
                        required>
                    <div class="invalid-feedback">
                        Please enter the staff ID.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Staff Name *</label>
                    <input name="staff_name" type="text" class="form-control"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_name']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the staff name.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Phone *</label>
                    <input name="staff_phone" type="text" class="form-control"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_phone']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter the staff phone number.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Email *</label>
                    <input name="staff_email" type="email" class="form-control"
                        value="<?= isset($astaff) ? htmlspecialchars($astaff['fld_staff_email']) : '' ?>"
                        required>
                    <div class="invalid-feedback">
                        Please enter a valid email address.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Password <?= isset($astaff) ? '(Leave blank to keep current password)' : '*' ?>
                    </label>
                    <input name="staff_password" type="password"
                           class="form-control"
                           <?= isset($astaff) ? '' : 'required' ?>>
                    <div class="invalid-feedback">
                        Please enter a password.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Role *</label>
                    <select name="staff_role" class="form-select" required>
                        <option value="">Select Role</option>
                        <option value="Admin"
                            <?= (($astaff['fld_staff_role'] ?? '') === 'Admin') ? 'selected' : '' ?>>
                            Admin
                        </option>
                        <option value="Normal Staff"
                            <?= (($astaff['fld_staff_role'] ?? 'Normal Staff') === 'Normal Staff') ? 'selected' : '' ?>>
                            Normal Staff
                        </option>
                    </select>
                    <div class="invalid-feedback">
                        Please select a staff role.
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <?php if (isset($astaff)): ?>
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="<?= BASE_URL ?>index.php?controller=staffcontroller&action=index"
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
            <h5 class="mb-0">Staff List</h5>

            <span class="badge bg-success">
                Total: <?= count($staffs) ?> items
            </span>
        </div>

        <div class="table-responsive">
            <table id="staffsTable" class="table table-bordered table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th class="export-col">Staff ID</th>
                        <th class="export-col">Name</th>
                        <th class="export-col">Phone</th>
                        <th class="export-col">Email</th>
                        <th class="export-col">Role</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($staffs)): ?>
                        <?php foreach ($staffs as $staff): ?>
                            <tr>
                                <td><?= htmlspecialchars($staff['fld_staff_num']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_name']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_phone']) ?></td>
                                <td><?= htmlspecialchars($staff['fld_staff_email']) ?></td>
                                <td>
                                    <span class="badge <?= ($staff['fld_staff_role'] === 'Admin') ? 'bg-primary' : 'bg-secondary' ?>">
                                        <?= htmlspecialchars($staff['fld_staff_role']) ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="<?= BASE_URL ?>index.php?controller=staffcontroller&action=edit&id=<?= rawurlencode($staff['fld_staff_num']) ?>"
                                       class="btn btn-sm btn-warning">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <a href="<?= BASE_URL ?>index.php?controller=staffcontroller&action=delete&id=<?= rawurlencode($staff['fld_staff_num']) ?>"
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure to delete?');">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center">No staff found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php if (!empty($flash)): ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="staffToast"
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
    const toastEl = document.getElementById('staffToast');

    if (toastEl) {
        const toast = new bootstrap.Toast(toastEl, {
            autohide: true,
            delay: 4000
        });

        toast.show();
    }

    const table = document.getElementById('staffsTable');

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
        buttons: [{
            extend: 'excelHtml5',
            text: '<i class="bi bi-file-earmark-excel"></i> Export Excel',
            className: 'btn btn-success btn-sm',
            title: 'Staffs_List',
            exportOptions: {
                columns: '.export-col'
            }
        }],
        language: {
            search: 'Search staffs:',
            lengthMenu: 'Show _MENU_ staffs',
            info: 'Showing _START_ to _END_ of _TOTAL_ staffs',
            infoEmpty: 'No staffs available',
            infoFiltered: '(filtered from _MAX_ total staffs)',
            zeroRecords: 'No matching staffs found',
            emptyTable: 'No staffs available',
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
