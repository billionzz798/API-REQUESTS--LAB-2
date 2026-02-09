<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_connection.php';

// Get POST data
$cid = isset($_POST['cid']) ? intval($_POST['cid']) : 0;
$cname = isset($_POST['cname']) ? trim($_POST['cname']) : '';
$cnum = isset($_POST['cnum']) ? trim($_POST['cnum']) : '';

// Also handle JSON input
if ($cid <= 0 || empty($cname) || empty($cnum)) {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    $cid = isset($data['cid']) ? intval($data['cid']) : 0;
    $cname = isset($data['cname']) ? trim($data['cname']) : '';
    $cnum = isset($data['cnum']) ? trim($data['cnum']) : '';
}

// Validate
if ($cid <= 0 || empty($cname) || empty($cnum)) {
    echo json_encode("failed");
    exit();
}

try {
    $sql = "UPDATE contacts SET pname = :name, pphone = :phone WHERE pid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $cname);
    $stmt->bindParam(':phone', $cnum);
    $stmt->bindParam(':id', $cid, PDO::PARAM_INT);
    
    if ($stmt->execute()) {
        echo json_encode("success");
    } else {
        echo json_encode("failed");
    }
    
} catch(PDOException $e) {
    echo json_encode("failed");
}

$conn = null;
?>

