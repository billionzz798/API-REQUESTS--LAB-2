<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once 'db_connection.php';

// Get contact ID from query parameter
$contid = isset($_GET['contid']) ? intval($_GET['contid']) : 0;

if ($contid <= 0) {
    echo json_encode(["error" => "Invalid contact ID"]);
    exit();
}

try {
    $sql = "SELECT pid, pname, pphone FROM contacts WHERE pid = :id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id', $contid, PDO::PARAM_INT);
    $stmt->execute();
    
    $contact = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($contact) {
        echo json_encode($contact);
    } else {
        echo json_encode(["error" => "Contact not found"]);
    }
    
} catch(PDOException $e) {
    echo json_encode(["error" => $e->getMessage()]);
}

$conn = null;
?>