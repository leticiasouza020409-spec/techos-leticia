<?php
class DatabaseSingleton {
    private static $instance = null;
    private $connection;

    private function __construct() {
        $host = '127.0.0.1';
        $db   = 'techos_db';
        $user = 'root';
        $pass = '';
        $port = '3306';

        try {
            $this->connection = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
            $this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            die("Erro na conexão Singleton: " . $e->getMessage());
        }
    }

    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new DatabaseSingleton();
        }
        return self::$instance->connection;
    }

    // Evita a clonagem da instância
    private function __clone() {}
    public function __wakeup() {}
}
?>
