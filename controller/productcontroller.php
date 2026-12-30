
<?php

class ProductController extends Controller {

    private $model;
    private $imageDirectory;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->model = $this->model("productmodel");
        $this->imageDirectory = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'images' . DIRECTORY_SEPARATOR;
    }

    // Check whether the current staff is Admin
    private function requireAdmin() {
        if (
            !isset($_SESSION['staff_role']) ||
            $_SESSION['staff_role'] !== 'Admin'
        ) {
            http_response_code(403);
            exit('Access Denied: Admin permission required.');
        }
    }

    // Set a one-shot flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Upload and validate a product image
    // Returns the uploaded filename, or false if validation/upload fails.
    private function uploadProductImage($required = false) {

        if (
            !isset($_FILES['product_image']) ||
            $_FILES['product_image']['error'] === UPLOAD_ERR_NO_FILE
        ) {
            if ($required) {
                $this->flash('Please select a product image.', 'danger');
                return false;
            }

            return null;
        }

        $file = $_FILES['product_image'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $this->flash('Image upload failed. Please try again.', 'danger');
            return false;
        }

        // Maximum file size: 5 MB
        if ($file['size'] > 5 * 1024 * 1024) {
            $this->flash('Image file must not exceed 5 MB.', 'danger');
            return false;
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            $this->flash('Invalid uploaded file.', 'danger');
            return false;
        }

        // Verify the actual file content, not only its extension
        $imageInfo = @getimagesize($file['tmp_name']);

        if ($imageInfo === false) {
            $this->flash('Invalid image file. Please upload a valid image.', 'danger');
            return false;
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        $allowedTypes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/gif'  => 'gif',
            'image/webp' => 'webp'
        ];

        if (!isset($allowedTypes[$mimeType])) {
            $this->flash('Only JPG, PNG, GIF and WEBP image files are allowed.', 'danger');
            return false;
        }

        if (!is_dir($this->imageDirectory)) {
            $this->flash('The product images directory does not exist.', 'danger');
            return false;
        }

        if (!is_writable($this->imageDirectory)) {
            $this->flash('The product images directory is not writable.', 'danger');
            return false;
        }

        // Generate a unique filename to avoid overwriting existing images
        try {
            $newFileName = 'product_' . bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mimeType];
        } catch (Exception $e) {
            $this->flash('Unable to generate an image filename.', 'danger');
            return false;
        }

        $destination = $this->imageDirectory . $newFileName;

        if (!move_uploaded_file($file['tmp_name'], $destination)) {
            $this->flash('Unable to save the uploaded image.', 'danger');
            return false;
        }

        return $newFileName;
    }

    // Delete an uploaded image file safely
    private function removeUploadedImage($fileName) {
        if (empty($fileName)) {
            return;
        }

        $filePath = $this->imageDirectory . basename($fileName);

        if (is_file($filePath)) {
            @unlink($filePath);
        }
    }

    // Display all products - Admin and Normal Staff
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "products" => $records,
            "flash" => $flash
        ]);
    }

    // Create a new product - Admin only
    public function save() {
        $this->requireAdmin();

        $imageName = $this->uploadProductImage(true);

        if ($imageName === false) {
            $this->index();
            return;
        }

        $data = $_POST;
        $data['product_image'] = $imageName;

        $result = $this->model->create($data);

        if (!$result) {
            $this->removeUploadedImage($imageName);
            $this->flash('Unable to create product. Please check the product information.', 'danger');
            $this->index();
            return;
        }

        $this->flash('Product created successfully.', 'success');
        $this->index();
    }

    // Edit an existing product - Admin only
    public function edit($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll(),
            "flash" => $flash
        ]);
    }

    // Update an existing product - Admin only
    public function update() {
        $this->requireAdmin();

        $originalProductNum = $_POST['original_product_num'] ?? '';

        if ($originalProductNum === '') {
            $this->flash('Invalid product information.', 'danger');
            $this->index();
            return;
        }

        $existingProduct = $this->model->readById($originalProductNum);

        if (!$existingProduct) {
            $this->flash('Product not found.', 'danger');
            $this->index();
            return;
        }

        // If no new image is uploaded, keep the existing image filename
        $imageName = $this->uploadProductImage(false);

        if ($imageName === false) {
            $this->view("products", [
                "aproduct" => $existingProduct,
                "products" => $this->model->readAll(),
                "flash" => $_SESSION['flash'] ?? null
            ]);
            unset($_SESSION['flash']);
            return;
        }

        $data = $_POST;

        if ($imageName === null) {
            $data['product_image'] = $existingProduct['fld_product_image'] ?? '';
        } else {
            $data['product_image'] = $imageName;
        }

        $result = $this->model->update($data);

        if (!$result) {
            if ($imageName !== null) {
                $this->removeUploadedImage($imageName);
            }

            $this->flash('Unable to update product. Please check the product information.', 'danger');
            $this->index();
            return;
        }

        // Remove the old image only after the database update succeeds
        if (
            $imageName !== null &&
            !empty($existingProduct['fld_product_image']) &&
            $existingProduct['fld_product_image'] !== $imageName
        ) {
            $this->removeUploadedImage($existingProduct['fld_product_image']);
        }

        $this->flash('Product updated successfully.', 'success');
        $this->index();
    }

    // Delete a product - Admin only
    public function delete($id) {
        $this->requireAdmin();

        $aproduct = $this->model->readById($id);

        if (!$aproduct) {
            http_response_code(404);
            exit('Product not found.');
        }

        $result = $this->model->delete($id);

        if ($result) {
            // Remove the associated image after successful deletion
            if (!empty($aproduct['fld_product_image'])) {
                $this->removeUploadedImage($aproduct['fld_product_image']);
            }

            $this->flash('Product deleted successfully.', 'danger');
        } else {
            $this->flash('Unable to delete product.', 'danger');
        }

        $this->index();
    }
}

?>
