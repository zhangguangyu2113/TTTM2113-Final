
<?php

class OrderController extends Controller {
    private $orderModel;
    private $customerModel;
    private $staffModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->orderModel = $this->model("ordermodel");
        $this->customerModel = $this->model("customermodel");
        $this->staffModel = $this->model("staffmodel");
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display all orders
    public function index() {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orders", [
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Save a new order
    public function save() {
        $data = $_POST;
        $orderNum = $this->orderModel->create($data);

        $this->flash("Order created successfully", "success");
        $this->index();
    }

    // Edit an order
    public function edit($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->view("orders", [
            "aorder" => $order,
            "orders" => $this->orderModel->readAll(),
            "customers" => $this->customerModel->readAll(),
            "staffs" => $this->staffModel->readAll()
        ]);
    }

    // Update an order
    public function update() {
        $data = $_POST;
        $this->orderModel->update($data);

        $this->flash("Order updated successfully", "success");
        $this->index();
    }

    // Delete an order
    public function delete($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $this->orderModel->delete($id);

        $this->flash("Order deleted successfully", "danger");
        $this->index();
    }

    // Display invoice
    public function invoice($id) {
        $order = $this->orderModel->readById($id);

        if (!$order) {
            exit;
        }

        $detailModel = $this->model("orderdetailmodel");

        $this->view("invoice", [
            "order" => $order,
            "details" => $detailModel->readByOrder($id)
        ]);
    }
}

?>
