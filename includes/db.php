<?php
$host = getenv("POSTGRES_HOST") ?: "db";
$db   = getenv("POSTGRES_DB") ?: "reciclagem";
$user = getenv("POSTGRES_USER") ?: "reciclagem";
$pass = getenv("POSTGRES_PASSWORD") ?: "reciclagem";
$port = getenv("POSTGRES_PORT") ?: "5432";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8"
    ]);
    
    // Teste de conexão
    $pdo->query("SELECT 1");
    
} catch (PDOException $e) {
    error_log("Erro ao conectar ao banco de dados: " . $e->getMessage());
    
    // Em ambiente de desenvolvimento, mostrar erro detalhado
    if (getenv("APP_ENV") === "development") {
        die("Erro ao conectar ao banco de dados: " . $e->getMessage());
    } else {
        die("Erro de conexão com o banco de dados. Tente novamente mais tarde.");
    }
}
