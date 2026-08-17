<?php
/**
 * Truy vấn phụ trên database english_hub (schema cũ).
 * Chỉ dùng khi cần đọc dữ liệu còn nằm ở hub.
 */
class HubDb {
    private $conn;

    public function __construct() {
        $this->conn = Database::conn('hub');
    }

    public function pdo() {
        return $this->conn;
    }

    /** Kiểm tra kết nối + liệt kê bảng */
    public function ping() {
        try {
            $tables = $this->conn->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
            return ['ok' => true, 'db' => 'english_hub', 'tables' => $tables];
        } catch (Exception $e) {
            return ['ok' => false, 'db' => 'english_hub', 'error' => $e->getMessage()];
        }
    }

    public function query($sql, $params = []) {
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
