
<?php

class CustomerController extends Controller {

    private $model;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // Only Admin can access Customers
        $this->requireAdmin();

        $this->model = $this->model("customermodel");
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

    // Display all customers
    public function index() {
        $records = $this->model->readAll();

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("customers", [
            "customers" => $records,
            "flash" => $flash
        ]);
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Save a new customer
    public function save() {
        $data = $_POST;
        $this->model->create($data);

        $this->flash("Customer created successfully", "success");
        $this->index();
    }

    // Edit a customer
    public function edit($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            exit;
        }

        $this->view("customers", [
            "acustomer" => $acustomer,
            "customers" => $this->model->readAll()
        ]);
    }

    // Update a customer
    public function update() {
        $data = $_POST;
        $this->model->update($data);

        $this->flash("Customer updated successfully", "success");
        $this->index();
    }

    // Delete a customer
    public function delete($id) {
        $acustomer = $this->model->readById($id);

        if (!$acustomer) {
            exit;
        }

        $this->model->delete($id);

        $this->flash("Customer deleted successfully", "danger");
        $this->index();
    }
}

?>
