<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require_once 'db_config.php';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->query("SELECT * FROM provinces ORDER BY province_name");
    $provinces = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($provinces);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>