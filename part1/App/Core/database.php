<?php
declare(strict_types=1);

namespace App\Core;

use PDO;
use PDOException;

final class Database
{
    private static ?Database $instance = null;
    private PDO $connection;

    
    private function __construct()
    {
        try {
            $this->connection = new PDO(
                'mysql:host=localhost;dbname=taskflow;charset=utf8mb4',
                'root',
                'Yahya2025@',
                );
            $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $e) {
            throw new PDOException('Database connection failed: ' . $e->getMessage());
        }
    }

  
    private function __clone() {}

    
    private function __wakeup() {}

    
    public static function getInstance(): Database
    {
        if (self::$instance === null) {
            self::$instance = new Database();
        }

        return self::$instance;
    }

    
    public function getConnection(): PDO
    {
        return $this->connection;
    }
}
