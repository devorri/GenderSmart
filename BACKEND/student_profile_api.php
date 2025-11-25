<?php
session_start();
header('Content-Type: application/json');

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'error' => 'Not logged in']);
    exit;
}

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gendersmart_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_student_data':
        getStudentData($conn);
        break;
    case 'update_profile':
        updateProfile($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function getStudentData($conn) {
    $student_id = $_SESSION['student_id'];
    
    // Get student basic info from students table
    $stmt = $conn->prepare("
        SELECT 
            id,
            student_id,
            full_name, 
            gender,
            course,
            year_level,
            status,
            created_at
        FROM students 
        WHERE id = ?
    ");
    
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    
    if (!$student) {
        echo json_encode(['success' => false, 'error' => 'Student not found']);
        return;
    }
    
    // Get student statistics (using existing tables)
    $stats = getStudentStats($conn, $student_id);
    
    echo json_encode([
        'success' => true,
        'student' => $student,
        'stats' => $stats
    ]);
    
    $stmt->close();
}

function getStudentStats($conn, $student_id) {
    $stats = [
        'modules_completed' => 0,
        'activities_completed' => 0,
        'total_points' => 0,
        'game_points' => 0
    ];
    
    // Get modules completed (from student_module_access table)
    $modules_stmt = $conn->prepare("
        SELECT COUNT(*) as count 
        FROM student_module_access 
        WHERE student_id = ? AND completion_status = 'completed'
    ");
    $modules_stmt->bind_param("i", $student_id);
    $modules_stmt->execute();
    $modules_result = $modules_stmt->get_result();
    $modules_data = $modules_result->fetch_assoc();
    $stats['modules_completed'] = $modules_data['count'] ?? 0;
    $modules_stmt->close();
    
    // Get activities completed (from student_activity_submissions table)
    $activities_stmt = $conn->prepare("
        SELECT COUNT(*) as count 
        FROM student_activity_submissions 
        WHERE student_id = ? AND submitted_at IS NOT NULL
    ");
    $activities_stmt->bind_param("i", $student_id);
    $activities_stmt->execute();
    $activities_result = $activities_stmt->get_result();
    $activities_data = $activities_result->fetch_assoc();
    $stats['activities_completed'] = $activities_data['count'] ?? 0;
    $activities_stmt->close();
    
    // Get game points (from student_game_scores table)
    $game_stmt = $conn->prepare("
        SELECT COALESCE(SUM(score), 0) as total_points 
        FROM student_game_scores 
        WHERE student_id = ?
    ");
    $game_stmt->bind_param("i", $student_id);
    $game_stmt->execute();
    $game_result = $game_stmt->get_result();
    $game_data = $game_result->fetch_assoc();
    $stats['game_points'] = $game_data['total_points'] ?? 0;
    $stats['total_points'] = $stats['game_points']; // For now, use game points as total
    $game_stmt->close();
    
    return $stats;
}

function updateProfile($conn) {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'error' => 'Invalid request method']);
        return;
    }
    
    $input = json_decode(file_get_contents('php://input'), true);
    $student_id = $_SESSION['student_id'];
    
    // Validate input
    $allowedFields = ['full_name', 'gender'];
    $updateFields = [];
    $values = [];
    $types = '';
    
    foreach ($allowedFields as $field) {
        if (isset($input[$field]) && !empty($input[$field])) {
            $updateFields[] = "$field = ?";
            $values[] = $input[$field];
            $types .= 's'; // string type
        }
    }
    
    if (empty($updateFields)) {
        echo json_encode(['success' => false, 'error' => 'No valid fields to update']);
        return;
    }
    
    $values[] = $student_id;
    $types .= 'i'; // integer for student_id
    
    $sql = "UPDATE students SET " . implode(', ', $updateFields) . " WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to update profile']);
    }
    
    $stmt->close();
}

$conn->close();
?>