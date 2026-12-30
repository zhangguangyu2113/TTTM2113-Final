
<?php

class OrderDetailController extends Controller {
    private $detailModel;
    private $orderModel;
    private $productModel;

    public function __construct() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $this->detailModel = $this->model("orderdetailmodel");
        $this->orderModel = $this->model("ordermodel");
        $this->productModel = $this->model("productmodel");
    }

    // Flash message
    private function flash($message, $context = 'success') {
        $_SESSION['flash'] = [
            'message' => $message,
            'context' => $context
        ];
    }

    // Display order details
    public function index($orderNum = null) {
        if ($orderNum === null || $orderNum === '') {
            exit;
        }

        $order = $this->orderModel->readById($orderNum);

        if (!$order) {
            exit;
        }

        $_SESSION['current_order_num'] = $orderNum;

        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $this->view("orderdetails", [
            "order" => $order,
            "details" => $this->detailModel->readByOrder($orderNum),
            "products" => $this->productModel->readAll(),
            "flash" => $flash
        ]);
    }

    // Save a new order detail
    public function save() {
        $data = $_POST;
        $orderNum = $data['order_num'] ?? ($_SESSION['current_order_num'] ?? null);

        if (!$orderNum || empty($data['product_num']) || empty($data['quantity'])) {
            exit("Missing order or product information.");
        }

        $this->detailModel->create($data);

        $this->flash("Order detail added successfully", "success");
        $this->index($orderNum);
    }

    // Edit order detail
    public function edit($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $_SESSION['current_order_num'] = $detail['fld_order_num'];

        $this->view("orderdetails", [
            "order" => $this->orderModel->readById($detail['fld_order_num']),
            "details" => $this->detailModel->readByOrder($detail['fld_order_num']),
            "products" => $this->productModel->readAll(),
            "adetail" => $detail
        ]);
    }

    // Update order detail
    public function update() {
        $data = $_POST;
        $detail = $this->detailModel->readById($data['detail_num']);

        if (!$detail) {
            exit;
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->update($data);

        $this->flash("Order detail updated successfully", "success");
        $this->index($orderNum);
    }

    // Delete order detail
    public function delete($id) {
        $detail = $this->detailModel->readById($id);

        if (!$detail) {
            exit;
        }

        $orderNum = $detail['fld_order_num'];

        $this->detailModel->delete($id);

        $this->flash("Order detail deleted successfully", "danger");
        $this->index($orderNum);
    }
}

?>
