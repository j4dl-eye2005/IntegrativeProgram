<?php
require 'connection.php';

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

$name = $data['name'] ?? null;
$age = $data['age'] ?? null;
$program = $data['program'] ?? null;
$semester = $data['semester'] ?? null;
$email = $data['email'] ?? null;

if($name === null || $age === null || $program === null || $semester === null || $email === null){
    http_response_code(400);
    echo json_encode([
        "status" => "failed",
        "message" => "All fields are required"
    ]);
    exit();
}

if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    http_response_code(400);
    echo json_encode([
        "status" => "failed",
        "message" => "Invalid email format"
    ]);
    exit();
}

try {
    $sql = "INSERT INTO students(name, age, program, semester, email) VALUES(?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    $stmt->execute([
        $name,
        $age,
        $program,
        $semester,
        $email
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Record is added"
    ]);
} 
catch(PDOException $e) {
    echo $e->getMessage();
}
?>