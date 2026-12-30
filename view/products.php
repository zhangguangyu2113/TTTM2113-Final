
<?php
ob_start();

$products = $products ?? [];
$aproduct = $aproduct ?? null;
$flash = $flash ?? null;

$isAdmin = isset($_SESSION['staff_role']) &&
           $_SESSION['staff_role'] === 'Admin';
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <h2 class="mb-1">Products</h2>
        <p class="text-muted mb-0">
            Manage and track all your products
        </p>
    </div>
</div>

<?php if ($isAdmin): ?>

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="row g-0 align-items-center mb-3">
            <div class="col">
                <h5 class="mb-0">
                    <i class="bi bi-pencil-square text-primary me-2"></i>
                    Product Form
                </h5>
                <small class="text-muted">
                    Fill in the details of a product
                </small>
            </div>

            <div class="col-auto">
                <span class="badge bg-primary">* Required fields</span>
            </div>
        </div>

        <form action="<?= BASE_URL ?>index.php?controller=productcontroller&action=<?= isset($aproduct) ? 'update' : 'save' ?>"
              method="post"
              enctype="multipart/form-data"
              class="needs-validation"
              novalidate>

            <?php if (isset($aproduct)): ?>
                <input type="hidden"
                       name="original_product_num"
                       value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
            <?php endif; ?>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label class="form-label">Product ID *</label>

                    <input name="product_num"
                           type="text"
                           class="form-control"
                           placeholder="Enter product ID"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_num']) : '' ?>"
                           <?= isset($aproduct) ? 'readonly' : '' ?>
                           required>

                    <div class="invalid-feedback">
                        Please enter the product ID.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Product Name *</label>

                    <input name="product_name"
                           type="text"
                           class="form-control"
                           placeholder="Enter product name"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_name']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the product name.
                    </div>
                </div>

            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label class="form-label">Unit Price (RM) *</label>

                    <input name="product_price"
                           type="number"
                           step="0.01"
                           min="0"
                           class="form-control"
                           placeholder="Enter unit price"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_price']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter a valid price (0 or more).
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Brand *</label>

                    <input name="product_brand"
                           type="text"
                           class="form-control"
                           placeholder="Enter product brand"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_brand']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter the product brand.
                    </div>
                </div>

            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label class="form-label">Condition *</label>

                    <select name="product_condition"
                            class="form-select"
                            required>

                        <option value="">Select Condition</option>

                        <option value="New"
                            <?= (isset($aproduct) && $aproduct['fld_product_condition'] == 'New') ? 'selected' : '' ?>>
                            New
                        </option>

                        <option value="Used"
                            <?= (isset($aproduct) && $aproduct['fld_product_condition'] == 'Used') ? 'selected' : '' ?>>
                            Used
                        </option>

                    </select>

                    <div class="invalid-feedback">
                        Please select a condition.
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Manufacturing Year *</label>

                    <input name="product_year"
                           type="number"
                           min="1900"
                           max="2100"
                           class="form-control"
                           placeholder="Enter manufacturing year"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_year']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter a year between 1900 and 2100.
                    </div>
                </div>

            </div>

            <div class="row g-3 mb-3">

                <div class="col-md-6">
                    <label class="form-label">Quantity *</label>

                    <input name="product_quantity"
                           type="number"
                           min="0"
                           class="form-control"
                           placeholder="Enter quantity"
                           value="<?= isset($aproduct) ? htmlspecialchars($aproduct['fld_product_quantity']) : '' ?>"
                           required>

                    <div class="invalid-feedback">
                        Please enter a quantity (0 or more).
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="form-label">
                        Product Image <?= isset($aproduct) ? '' : '*' ?>
                    </label>

                    <input name="product_image"
                           id="product_image"
                           type="file"
                           class="form-control"
                           accept="image/jpeg,image/png,image/gif,image/webp"
                           <?= isset($aproduct) ? '' : 'required' ?>>

                    <div class="form-text">
                        Allowed formats: JPG, JPEG, PNG, GIF and WEBP. Maximum size: 5 MB.
                        <?= isset($aproduct) ? 'Leave empty to keep the current image.' : 'Please select a product image.' ?>
                    </div>

                    <div class="invalid-feedback">
                        Please select a product image.
                    </div>

                    <?php if (isset($aproduct) && !empty($aproduct['fld_product_image'])): ?>
                        <div class="mt-3">
                            <p class="mb-2">Current Image:</p>
                            <img src="<?= BASE_URL ?>images/<?= rawurlencode(basename($aproduct['fld_product_image'])) ?>"
                                 alt="Current product image"
                                 class="img-thumbnail"
                                 style="max-width: 180px; max-height: 150px; object-fit: contain;">
                        </div>
                    <?php endif; ?>

                    <div class="mt-3 d-none" id="newImagePreviewContainer">
                        <p class="mb-2">New Image Preview:</p>
                        <img id="newImagePreview"
                             src=""
                             alt="New product image preview"
                             class="img-thumbnail"
                             style="max-width: 180px; max-height: 150px; object-fit: contain;">
                    </div>
                </div>

            </div>

            <hr class="mt-4 mb-3">

            <div>
                <?php if (isset($aproduct)): ?>

                    <button type="submit" class="btn btn-primary">
                        Update
                    </button>

                    <a href="<?= BASE_URL ?>index.php?controller=productcontroller&action=index"
                       class="btn btn-secondary">
                        Cancel
                    </a>

                <?php else: ?>

                    <button type="submit" class="btn btn-success">
                        Create
                    </button>

                <?php endif; ?>

                <button type="reset" class="btn btn-secondary">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Clear
                </button>
            </div>

        </form>
    </div>
</div>

<?php endif; ?>

<!-- Product List -->

<div class="card shadow-sm mb-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">

            <div>
                <h5 class="mb-1">Product List</h5>

                <small class="text-muted">
                    <?= $isAdmin ? 'View and manage your products' : 'View available products' ?>
                </small>
            </div>

            <span class="badge bg-success">
                Total: <?= count($products) ?> items
            </span>

        </div>

        <div class="table-responsive">

            <table id="productsTable" class="table table-bordered table-striped align-middle w-100">

                <thead class="table-light">
                    <tr>
                        <th class="export-col">Product ID</th>
                        <th class="export-col">Product Name</th>
                        <th class="export-col">Unit Price (RM)</th>
                        <th class="export-col">Brand</th>
                        <th class="export-col">Condition</th>
                        <th class="export-col">Manufacturing Year</th>
                        <th class="export-col">Quantity</th>
                        <th>Image</th>

                        <?php if ($isAdmin): ?>
                            <th>Actions</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($products)): ?>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_num']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_name']) ?>
                                </td>

                                <td>
                                    <?= number_format((float)$product['fld_product_price'], 2) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_brand']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_condition']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_year']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($product['fld_product_quantity']) ?>
                                </td>

                                <td>
                                    <?php if (!empty($product['fld_product_image'])): ?>
                                        <a href="#"
                                           class="btn btn-sm btn-info text-white"
                                           data-bs-toggle="modal"
                                           data-bs-target="#imageModal"
                                           data-image="<?= htmlspecialchars(basename($product['fld_product_image']), ENT_QUOTES, 'UTF-8') ?>"
                                           data-product="<?= htmlspecialchars($product['fld_product_num'] . ' - ' . $product['fld_product_name'], ENT_QUOTES, 'UTF-8') ?>">

                                            <i class="bi bi-image"></i>
                                            View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">No image</span>
                                    <?php endif; ?>
                                </td>

                                <?php if ($isAdmin): ?>

                                    <td>

                                        <a href="<?= BASE_URL ?>index.php?controller=productcontroller&action=edit&id=<?= rawurlencode($product['fld_product_num']) ?>"
                                           class="btn btn-sm btn-warning">

                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <a href="<?= BASE_URL ?>index.php?controller=productcontroller&action=delete&id=<?= rawurlencode($product['fld_product_num']) ?>"
                                           class="btn btn-sm btn-danger"
                                           onclick="return confirm('Are you sure to delete?');">

                                            <i class="bi bi-trash"></i>
                                        </a>

                                    </td>

                                <?php endif; ?>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="<?= $isAdmin ? 9 : 8 ?>"
                                class="text-center">
                                No products found
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>
    </div>
</div>

<!-- Product Image Modal -->

<div class="modal fade"
     id="imageModal"
     tabindex="-1"
     aria-labelledby="imageModalLabel"
     aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="imageModalLabel">
                    Product Image
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close">
                </button>

            </div>

            <div class="modal-body text-center">

                <img id="modalImage"
                     src=""
                     alt="Product image"
                     class="img-fluid rounded"
                     style="max-height: 70vh;">

                <p id="modalNoImage"
                   class="text-muted d-none mt-3">
                    No image available for this product.
                </p>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-bs-dismiss="modal">
                    Close
                </button>

            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // New image preview
    const imageInput = document.getElementById('product_image');
    const previewContainer = document.getElementById('newImagePreviewContainer');
    const previewImage = document.getElementById('newImagePreview');

    if (imageInput) {
        imageInput.addEventListener('change', function () {

            const file = this.files[0];

            if (!file) {
                previewContainer.classList.add('d-none');
                previewImage.src = '';
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/gif',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Only JPG, PNG, GIF and WEBP image files are allowed.');
                this.value = '';
                previewContainer.classList.add('d-none');
                previewImage.src = '';
                return;
            }

            if (file.size > 5 * 1024 * 1024) {
                alert('Image file must not exceed 5 MB.');
                this.value = '';
                previewContainer.classList.add('d-none');
                previewImage.src = '';
                return;
            }

            const reader = new FileReader();

            reader.onload = function (event) {
                previewImage.src = event.target.result;
                previewContainer.classList.remove('d-none');
            };

            reader.readAsDataURL(file);
        });
    }

    // Product image modal
    const imageModal = document.getElementById('imageModal');

    if (imageModal) {
        imageModal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            const imageFile = button.getAttribute('data-image');
            const productLabel = button.getAttribute('data-product');

            const modalImage = document.getElementById('modalImage');
            const modalNoImage = document.getElementById('modalNoImage');
            const modalTitle = document.getElementById('imageModalLabel');

            modalTitle.textContent = productLabel || 'Product Image';

            if (imageFile && imageFile.trim() !== '') {

                modalImage.src = '<?= BASE_URL ?>images/' + encodeURIComponent(imageFile);

                modalImage.classList.remove('d-none');
                modalNoImage.classList.add('d-none');

                modalImage.onerror = function () {
                    modalImage.src = '';
                    modalImage.classList.add('d-none');
                    modalNoImage.classList.remove('d-none');
                };

            } else {

                modalImage.src = '';

                modalImage.classList.add('d-none');
                modalNoImage.classList.remove('d-none');
            }

        });
    }

    // Clear new image preview when the form is reset
    const productForm = imageInput ? imageInput.closest('form') : null;

    if (productForm) {
        productForm.addEventListener('reset', function () {
            setTimeout(function () {
                if (previewContainer) {
                    previewContainer.classList.add('d-none');
                }

                if (previewImage) {
                    previewImage.src = '';
                }
            }, 0);
        });
    }

});
</script>

<?php if (!empty($flash)): ?>

<div class="toast-container position-fixed bottom-0 end-0 p-3">

    <div id="productToast"
         class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true">

        <div class="d-flex">

            <div class="toast-body">
                <i class="bi bi-info-circle-fill me-2"></i>
                <?= htmlspecialchars($flash['message']) ?>
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast"
                    aria-label="Close">
            </button>

        </div>
    </div>
</div>

<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const toastEl = document.getElementById('productToast');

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
    const table = document.getElementById('productsTable');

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
                title: 'Products_List',
                exportOptions: {
                    columns: '.export-col'
                }
            }
        ],
        language: {
            search: 'Search products:',
            lengthMenu: 'Show _MENU_ products',
            info: 'Showing _START_ to _END_ of _TOTAL_ products',
            infoEmpty: 'No products available',
            infoFiltered: '(filtered from _MAX_ total products)',
            zeroRecords: 'No matching products found',
            emptyTable: 'No products available',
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
