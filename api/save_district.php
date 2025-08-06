<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header('Content-Type: application/json');
require_once 'db_config.php';

// JSON verisini al
$data = json_decode(file_get_contents('php://input'), true);

// Gerekli alanları kontrol et
if (!isset($data['id']) || !isset($data['district_name']) || !isset($data['province_id'])) {
    echo json_encode(['success' => false, 'message' => 'Eksik veri gönderildi.']);
    exit;
}

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // İlçeyi veritabanına ekle
    $stmt = $pdo->prepare("INSERT INTO districts (id, district_name, province_id) VALUES (:id, :district_name, :province_id)");
    $stmt->bindParam(':id', $data['id']);
    $stmt->bindParam(':district_name', $data['district_name']);
    $stmt->bindParam(':province_id', $data['province_id']);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'İlçe başarıyla kaydedildi.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'İlçe kaydedilemedi.']);
    }
} catch (PDOException $e) {
    // Eğer kayıt zaten varsa, hatayı görmezden gel (veya farklı bir işlem yap)
    if ($e->getCode() == 23000) { // Duplicate entry
        echo json_encode(['success' => true, 'message' => 'İlçe zaten kayıtlı.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Veritabanı hatası: ' . $e->getMessage()]);
    }
}
?>