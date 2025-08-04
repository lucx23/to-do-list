<?php 

$hostname = 'localhost';
$database = 'to_do';
$username = 'postgres'; // usuário padrão do PostgreSQL
$password = '2304Biel#';

try {
    $pdo = new PDO("pgsql:host=$hostname;dbname=$database", $username, $password);
} catch (PDOException $e) {
    echo "Erro encontrado:" . $e->getMessage();
}