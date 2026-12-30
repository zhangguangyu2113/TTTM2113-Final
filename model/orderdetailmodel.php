
<?php

class OrderDetailModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function readByOrder($orderNum) {
        $sql = "SELECT d.*, p.fld_product_name, p.fld_product_price
                FROM tbl_orders_details_a215526 d
                LEFT JOIN tbl_products_a215526 p
                ON p.fld_product_num = d.fld_product_num
                WHERE d.fld_order_num = :order_num
                ORDER BY d.fld_order_detail_num ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':order_num', $orderNum, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function readById($id) {
        $sql = "SELECT * FROM tbl_orders_details_a215526
                WHERE fld_order_detail_num = :detail_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':detail_num', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $sql = "INSERT INTO tbl_orders_details_a215526
                (fld_order_num, fld_product_num, fld_order_detail_quantity)
                VALUES (:order_num, :product_num, :quantity)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':order_num', $data['order_num'], PDO::PARAM_INT);
        $stmt->bindValue(':product_num', $data['product_num'], PDO::PARAM_STR);
        $stmt->bindValue(':quantity', $data['quantity'], PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function update($data) {
        $sql = "UPDATE tbl_orders_details_a215526
                SET fld_product_num = :product_num,
                    fld_order_detail_quantity = :quantity
                WHERE fld_order_detail_num = :detail_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':detail_num', $data['detail_num'], PDO::PARAM_INT);
        $stmt->bindValue(':product_num', $data['product_num'], PDO::PARAM_STR);
        $stmt->bindValue(':quantity', $data['quantity'], PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete($id) {
        $sql = "DELETE FROM tbl_orders_details_a215526
                WHERE fld_order_detail_num = :detail_num";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':detail_num', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    // Dashboard: Best-selling products
    public function getBestSellingProducts() {
        $sql = "SELECT
                    p.fld_product_num,
                    p.fld_product_name,
                    SUM(d.fld_order_detail_quantity) AS total_quantity,
                    SUM(d.fld_order_detail_quantity * p.fld_product_price) AS estimated_revenue
                FROM tbl_orders_details_a215526 d
                INNER JOIN tbl_orders_a215526 o
                    ON o.fld_order_num = d.fld_order_num
                INNER JOIN tbl_products_a215526 p
                    ON p.fld_product_num = d.fld_product_num
                GROUP BY p.fld_product_num, p.fld_product_name
                ORDER BY total_quantity DESC, p.fld_product_name ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

?>
