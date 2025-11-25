<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['student_id'])) {
    echo json_encode(['valid' => false, 'redirect' => '/FRONTEND/login.php']);
} else {
    echo json_encode([
        'valid' => true, 
        'student_name' => $_SESSION['student_name'] ?? 'Student',
        'student_id' => $_SESSION['student_student_id'] ?? ''
    ]);
}
?>