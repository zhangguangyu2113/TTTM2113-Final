
<?php

class StaffController extends Controller {

    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Only Admin can access Staffs
        $this->requireAdmin();

        $this->model = $this->model("staffmodel");
    }

    // Check Admin permission
    private function requireAdmin() {
        if (
            !isset($_SESSION['staff_role']) ||
            $_SESSION['staff_role'] !== 'Admin'
        ) {
            http_response_code(403);
            exit('Access Denied: Admin permission required.');
        }
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display all staff
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("staffs", [
            "staffs" => $records,
            "flash" => $flash
        ]);
    }

    // Save a new staff
    public function save() {
        $data = $_POST;

        if (
            empty($data['staff_num']) ||
            empty($data['staff_name']) ||
            empty($data['staff_phone']) ||
            empty($data['staff_email']) ||
            empty($data['staff_password']) ||
            empty($data['staff_role'])
        ) {
            $this->flash("Please complete all required fields.", "danger");
            $this->index();
            return;
        }

        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'], true)) {
            $this->flash("Invalid staff role.", "danger");
            $this->index();
            return;
        }

        if ($this->model->create($data)) {
            $this->flash("Staff account created successfully.", "success");
        } else {
            $this->flash("Unable to create staff account.", "danger");
        }

        $this->index();
    }

    // Edit staff
    public function edit($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->view("staffs", [
            "astaff" => $astaff,
            "staffs" => $this->model->readAll()
        ]);
    }

    // Update staff
    public function update() {
        $data = $_POST;

        if (
            empty($data['original_staff_num']) ||
            empty($data['staff_name']) ||
            empty($data['staff_phone']) ||
            empty($data['staff_email']) ||
            empty($data['staff_role'])
        ) {
            $this->flash("Please complete all required fields.", "danger");
            $this->index();
            return;
        }

        if (!in_array($data['staff_role'], ['Admin', 'Normal Staff'], true)) {
            $this->flash("Invalid staff role.", "danger");
            $this->index();
            return;
        }

        if ($this->model->update($data)) {
            $this->flash("Staff account updated successfully.", "success");
        } else {
            $this->flash("Unable to update staff account.", "danger");
        }

        $this->index();
    }

    // Delete staff
    public function delete($id) {
        $astaff = $this->model->readById($id);

        if (!$astaff) {
            exit;
        }

        $this->model->delete($id);

        $this->flash("Staff account deleted successfully.", "danger");
        $this->index();
    }
}

?>
