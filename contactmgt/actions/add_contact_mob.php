<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once 'db_connection.php';

// Get POST data - try both methods
$ufullname = isset($_POST['ufullname']) ? trim($_POST['ufullname']) : '';
$uphonename = isset($_POST['uphonename']) ? trim($_POST['uphonename']) : '';

// If not found in $_POST, try reading from php://input (for JSON requests)
if (empty($ufullname) || empty($uphonename)) {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (is_array($data)) {
        $ufullname = isset($data['ufullname']) ? trim($data['ufullname']) : '';
        $uphonename = isset($data['uphonename']) ? trim($data['uphonename']) : '';
    }
}

// Debug: Log what we received (comment out in production)
// error_log("Received - ufullname: " . $ufullname . ", uphonename: " . $uphonename);

// Validate input
if (empty($ufullname) || empty($uphonename)) {
    echo json_encode("failed");
    exit();
}

try {
    $sql = "INSERT INTO contacts (pname, pphone) VALUES (:name, :phone)";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':name', $ufullname);
    $stmt->bindParam(':phone', $uphonename);
    
    if ($stmt->execute()) {
        echo json_encode("success");
    } else {
        echo json_encode("failed");
    }
    
} catch(PDOException $e) {
    // Debug: Log error (comment out in production)
    // error_log("Database error: " . $e->getMessage());
    echo json_encode("failed");
}

$conn = null;
?>
