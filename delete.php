<?php
require 'connection.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;

if($id === null){
    echo json_encode([
        "status" => "failed",
        "message" => "ID is required"
    ]);
    exit();
}

try {
    $sql = "DELETE FROM students WHERE id = ?";
    $stmt = $conn->prepare($sql);
    
    $stmt->execute([$id]);

    if($stmt->rowCount() == 0){
        echo json_encode([
            "status" => "failed",
            "message" => "Record not found"
        ]);
    } else {
        echo json_encode([
            "status" => "success",
            "message" => "Record is deleted"
        ]);   
    }
} 
catch(PDOException $e) {
    echo $e->getMessage();
}
?>