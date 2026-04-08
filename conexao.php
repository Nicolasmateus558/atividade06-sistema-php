<?php
$host = 'localhost';
$port = '5432';
$dbname = 'empresa_db';
$user = 'postgres'; // Mude para o seu usuário do banco
$password = '123456'; // Mude para a sua senha do banco

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>