<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');
require_once 'db_config.php';

// JSON verisini al
$data = json_decode(file_get_contents('php://input'), true);

// Gerekli alanları kontrol et
if (!isset($data['id']) || !isset($data['province_name'])) {
    echo json_encode(['success' => false, 'message' => 'Eksik veri gönderildi.']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // İli veritabanına ekle
    $stmt = $pdo->prepare("INSERT INTO provinces (id, province_name) VALUES (:id, :province_name)");
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':province_name', $data['province_name']);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'İl başarıyla kaydedildi.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'İl kaydedilemedi.']);
    }
} catch (PDOException $e) {
    // Eğer kayıt zaten varsa, hatayı görmezden gel (veya farklı bir işlem yap)
    if ($e->getCode() == 23000) { // Duplicate entry
        echo json_encode(['success' => true, 'message' => 'İl zaten kayıtlı.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
    }
}
?>