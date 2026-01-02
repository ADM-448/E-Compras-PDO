<?php
class Database
{
    private static $instance = null;

    public static function getConnection()
    {
        if (!self::$instance) {
            $host = "localhost";
            $port = "3307"; // Sua porta personalizada
            $db   = "e_compras_pdo";
            $user = "root";
            $pass = "root";

            try {
                // A porta é incluída logo após o host
                self::$instance = new PDO(
                    "mysql:host=$host;port=$port;dbname=$db;charset=utf8",
                    $user,
                    $pass
                );
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                die("Erro de conexão: " . $e->getMessage());
            }
        }
        return self::$instance;
    }
}