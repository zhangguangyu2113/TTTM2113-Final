<?php

class LoginModel
{
    private $db;

    public function __construct()
    {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getStaffById($staffId)
    {
        $sql = "SELECT
                    fld_staff_num,
                    fld_staff_name,
                    fld_staff_email,
                    fld_staff_password,
                    fld_staff_role
                FROM tbl_staffs_a215526
                WHERE fld_staff_num = :staff_num
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':staff_num', $staffId);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function authenticate($staffId, $password)
    {
        $staff = $this->getStaffById($staffId);

        if (!$staff) {
            return false;
        }

        // Teacher requires MD5 password storage.
        if (md5($password) !== $staff['fld_staff_password']) {
            return false;
        }

        return $staff;
    }
}