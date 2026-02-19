<?php
require 'connection.php';
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$id = $data['id'] ?? null;
$name = $data['name'] ?? null;
$age = $data['age'] ?? null;
$program = $data['program'] ?? null;
$semester = $data['semester'] ?? null;
$email = $data['email'] ?? null;

if($id === null){
    echo json_encode([
        "status" => "failed",
        "message" => "ID is required"
    ]);
    exit();
}

try {
    $sql = "UPDATE students 
            SET name = COALESCE(?, name), 
                age = COALESCE(?, age), 
                program = COALESCE(?, program),
                semester = COALESCE(?, semester),
                email = COALESCE(?, email)
            WHERE id = ?";
            
    $stmt = $conn->prepare($sql);
    
    $stmt->execute([
        $name,
        $age,
        $program,
        $semester,
        $email,
        $id
    ]);

    if($stmt->rowCount() == 0){
        echo json_encode([
            "status" => "failed",
            "message" => "Record not found or no changes made"
        ]);
    } else {
        echo json_encode([
            "status" => "success",
            "message" => "Record is updated"
        ]);
    }
} 
catch(PDOException $e){
    echo $e->getMessage();
}
?>