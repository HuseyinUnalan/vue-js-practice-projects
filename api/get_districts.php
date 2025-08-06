<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
require_once 'db_config.php';

$province_id = $_GET['province_id'] ?? null;

if (!$province_id || !is_numeric($province_id)) {
    http_response_code(400);
    echo json_encode(['error' => 'Geçersiz il ID']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    $stmt = $pdo->prepare("SELECT * FROM districts WHERE province_id = ? ORDER BY district_name");
    $stmt->execute([$province_id]);
    $districts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode($districts);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Veritabanı hatası: ' . $e->getMessage()]);
}
?>