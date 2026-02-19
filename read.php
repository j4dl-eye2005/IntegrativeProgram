<?php
require 'connection.php';
header('Content-Type: application/json');

try {
    $stmt = $conn->query('SELECT * FROM students');
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($students);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}
?>
