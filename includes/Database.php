<?php
class Database {
    private static $conn = null;

    public static function connect() {
        if (self::$conn === null) {
            require_once __DIR__ . '/../config/database.php';
            self::$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            
            if (self::$conn->connect_error) {
                die("Connection failed: " . self::$conn->connect_error);
            }
        }
        return self::$conn;
    }

    public static function query($sql, $params = [], $types = '') {
        $conn = self::connect();
        $stmt = $conn->prepare($sql);
        
        if (!$stmt) {
            die("Prepare failed: " . $conn->error);
        }

        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }

        $stmt->execute();
        return $stmt;
    }

    public static function fetchAll($sql, $params = [], $types = '') {
        $stmt = self::query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function fetchOne($sql, $params = [], $types = '') {
        $stmt = self::query($sql, $params, $types);
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }
}
