<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_connection.php';

// Get POST data
$cid = isset($_POST['cid']) ? intval($_POST['cid']) : 0;

// Also handle JSON input
if ($cid <= 0) {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $cid = isset($data['cid']) ? intval($data['cid']) : 0;
}

if ($cid <= 0) {
    echo json_encode(false);
    exit();
}

try {
    $sql = "DELETE FROM contacts WHERE pid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $cid, PDO::PARAM_INT);
    
    if ($stmt->execute() && $stmt->rowCount() > 0) {
        echo json_encode(true);
    } else {
        echo json_encode(false);
    }
    
} catch(PDOException $e) {
    echo json_encode(false);
}

$conn = null;
?>