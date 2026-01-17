<?php

class Database {
    private static $instance = null;
    private $conn;

    private $host = '127.0.0.1';
    private $db_name = 'secon_db';
    private $username = 'root';
    private $password = ''; // Default XAMPP password

    private function __construct() {
        try {
            $this->conn = new PDO("mysql:host=" . $this->host, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            // Create database if not exists (bootstrapping)
            $this->conn->exec("CREATE DATABASE IF NOT EXISTS " . $this->db_name);
            $this->conn->exec("USE " . $this->db_name);

            // AUTO-MIGRATE: Ensure latest schema changes exist
            try { $this->conn->exec("ALTER TABLE schools ADD COLUMN cutoff_mark DECIMAL(5,2) DEFAULT 0.00"); } catch (PDOException $e) {}
            try { $this->conn->exec("ALTER TABLE schools ADD COLUMN requirements TEXT"); } catch (PDOException $e) {}
            try { $this->conn->exec("ALTER TABLE schools MODIFY capacity INT NOT NULL DEFAULT 100"); } catch (PDOException $e) {}
            try { $this->conn->exec("ALTER TABLE applications ADD COLUMN choice_level ENUM('1', '2') NOT NULL DEFAULT '1'"); } catch (PDOException $e) {}
            try { $this->conn->exec("ALTER TABLE schools ADD COLUMN application_deadline DATETIME DEFAULT NULL"); } catch (PDOException $e) {}
            
        } catch(PDOException $e) {
            die("Connection Error: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (!self::$instance) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    public function getConnection() {
        return $this->conn;
    }
}
