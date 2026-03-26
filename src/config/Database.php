<?php

class Database {
    public static function getConnection(){
        $envPath = realpath(dirname(__FILE__) . '/../env.ini');
        $env = parse_ini_file($envPath);

        try {
            $dsn = "mysql:host={$env['host']};dbname={$env['database']};charset=utf8mb4";

            $pdo = new PDO(
                $dsn,
                $env['username'],
                $env['password']
            );

            // Configurações importantes
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // erros como exceção
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC); // fetch como array associativo
            $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false); // prepared statements reais

            return $pdo;

        } catch (PDOException $e) {
            die("Erro na conexão: " . $e->getMessage());
        }
    }
}