<?php
// ============================================
// PHASE 3: SYSTEM INTEGRATION (PHP & CONNECTION)
// Database Configuration using PDO
// ============================================

// Database connection settings - Mga setting para sa database
define('DB_HOST', 'localhost'); // Server ng database (localhost para sa XAMPP)
define('DB_NAME', 'hospital_system'); // Pangalan ng database
define('DB_USER', 'root'); // Username (default sa XAMPP)
define('DB_PASS', ''); // Password (walang password sa default XAMPP)
define('DB_CHARSET', 'utf8mb4'); // Character set para sa Unicode support

// Database class - Para sa secure na koneksyon gamit ang PDO
class PDODatabase {
    private static $pdo = null; // Static variable para sa PDO connection
    
    // Method para kumuha ng database connection
    public static function connect() {
        // Kung wala pang connection, gumawa ng bago
        if (self::$pdo === null) {
            try {
                // DSN (Data Source Name) - Detalye ng database connection
                $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
                
                // Options para sa PDO connection
                $options = [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Magpakita ng error kapag may problema
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Default fetch mode (associative array)
                    PDO::ATTR_EMULATE_PREPARES => false, // Gumamit ng tunay na prepared statements para sa security
                ];
                
                // Gumawa ng bagong PDO connection
                self::$pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
                
            } catch (PDOException $e) {
                // Kapag may error sa connection, ipakita ang error message
                die("Database Connection Error: " . $e->getMessage());
            }
        }
        
        // Ibalik ang PDO connection
        return self::$pdo;
    }
    
    // Method para mag-execute ng query (SELECT, INSERT, UPDATE, DELETE)
    public static function query($sql, $params = []) {
        try {
            $pdo = self::connect(); // Kumuha ng connection
            $stmt = $pdo->prepare($sql); // I-prepare ang SQL statement (para sa security)
            $stmt->execute($params); // I-execute ang query kasama ang parameters
            return $stmt; // Ibalik ang statement para sa pag-fetch ng results
        } catch (PDOException $e) {
            // Kapag may error, ipakita ang error message
            die("Query Error: " . $e->getMessage());
        }
    }
    
    // Method para kumuha ng lahat ng rows (SELECT query)
    public static function fetchAll($sql, $params = []) {
        $stmt = self::query($sql, $params); // I-execute ang query
        return $stmt->fetchAll(); // Ibalik ang lahat ng rows
    }
    
    // Method para kumuha ng isang row lang (SELECT query)
    public static function fetchOne($sql, $params = []) {
        $stmt = self::query($sql, $params); // I-execute ang query
        return $stmt->fetch(); // Ibalik ang isang row
    }
    
    // Method para kumuha ng last inserted ID (para sa INSERT queries)
    public static function lastInsertId() {
        return self::connect()->lastInsertId(); // Ibalik ang last inserted ID
    }
    
    // Method para simulan ang transaction (para sa critical operations)
    public static function beginTransaction() {
        return self::connect()->beginTransaction(); // Simulan ang transaction
    }
    
    // Method para i-commit ang transaction (i-save ang changes)
    public static function commit() {
        return self::connect()->commit(); // I-commit ang transaction
    }
    
    // Method para i-rollback ang transaction (i-cancel ang changes)
    public static function rollback() {
        return self::connect()->rollback(); // I-rollback ang transaction
    }
}

// ============================================
// CRUD HELPER FUNCTIONS
// ============================================

// Function para mag-INSERT ng data
function db_insert($table, $data) {
    // Gumawa ng column names at placeholders para sa prepared statement
    $columns = implode(', ', array_keys($data)); // Halimbawa: "first_name, last_name, email"
    $placeholders = ':' . implode(', :', array_keys($data)); // Halimbawa: ":first_name, :last_name, :email"
    
    // Gumawa ng SQL query
    $sql = "INSERT INTO $table ($columns) VALUES ($placeholders)";
    
    // I-execute ang query
    PDODatabase::query($sql, $data);
    
    // Ibalik ang ID ng bagong inserted row
    return PDODatabase::lastInsertId();
}

// Function para mag-UPDATE ng data
function db_update($table, $data, $where, $whereParams = []) {
    // Gumawa ng SET clause para sa UPDATE query
    $set = [];
    foreach ($data as $key => $value) {
        $set[] = "$key = :$key"; // Halimbawa: "first_name = :first_name"
    }
    $setClause = implode(', ', $set); // Halimbawa: "first_name = :first_name, last_name = :last_name"
    
    // Gumawa ng SQL query
    $sql = "UPDATE $table SET $setClause WHERE $where";
    
    // Pagsamahin ang data at where parameters
    $params = array_merge($data, $whereParams);
    
    // I-execute ang query
    PDODatabase::query($sql, $params);
}

// Function para mag-DELETE ng data
function db_delete($table, $where, $whereParams = []) {
    // Gumawa ng SQL query
    $sql = "DELETE FROM $table WHERE $where";
    
    // I-execute ang query
    PDODatabase::query($sql, $whereParams);
}

// Function para mag-SELECT ng data
function db_select($table, $where = '1=1', $whereParams = [], $columns = '*') {
    // Gumawa ng SQL query
    $sql = "SELECT $columns FROM $table WHERE $where";
    
    // Ibalik ang lahat ng rows
    return PDODatabase::fetchAll($sql, $whereParams);
}
