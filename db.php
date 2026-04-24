<?php
// Подключение к базе данных MySQL
class Database {
    private $host = 'localhost';
    private $dbname = 'tech_store';
    private $username = 'root';     // По умолчанию для XAMPP/OpenServer
    private $password = '';         // Для OpenServer пароль ''
    private $conn;
    
    public function getConnection() {
        $this->conn = null;
        
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->dbname . ";charset=utf8",
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            echo "Ошибка подключения: " . $e->getMessage();
        }
        
        return $this->conn;
    }
}

// Инициализация сессии для корзины
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}
?>