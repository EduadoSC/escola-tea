<?php
define('DB_HOST', 'localhost');
define('DB_NAME', 'escola_tea');
define('DB_USER', 'root');       
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

function conectar(): PDO {
    $dsn = "mysql:host=" . DB_HOST
         . ";dbname=" . DB_NAME
         . ";charset=" . DB_CHARSET;

    $opcoes = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lança exceções em erros
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Retorna arrays associativos
        PDO::ATTR_EMULATE_PREPARES   => false,                   // Usa prepared statements reais
    ];

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASS, $opcoes);
        return $pdo;

    } catch (PDOException $e) {
        error_log("Erro de conexão: " . $e->getMessage());
        die("<p style='color:red;text-align:center;padding:2rem;'>
              Erro ao conectar com o banco de dados. Contate o administrador.
             </p>");
    }
}
