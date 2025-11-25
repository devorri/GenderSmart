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
    case 'get_modules':
        getModules($conn);
        break;
    case 'get_recent_modules':
        getRecentModules($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function getModules($conn) {
    $student_id = $_SESSION['student_id'];
    
    // All 9 modules hardcoded
    $modules = [
        [
            'id' => 1,
            'title' => 'Sex and Gender',
            'description' => 'Understanding the differences between sex and gender',
            'module_type' => 'lesson',
            'file_path' => 'modules/module1.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 2,
            'title' => 'Sexual Orientation',
            'description' => 'Understanding different sexual orientations',
            'module_type' => 'lesson',
            'file_path' => 'modules/module2.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 3,
            'title' => 'Gender Roles',
            'description' => 'Exploring traditional and modern gender roles',
            'module_type' => 'lesson',
            'file_path' => 'modules/module3.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 4,
            'title' => 'Gender Identity',
            'description' => 'Understanding gender identity and expression',
            'module_type' => 'lesson',
            'file_path' => 'modules/module4.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 5,
            'title' => 'Gender Equality and Empowerment',
            'description' => 'Promoting gender equality and empowerment',
            'module_type' => 'lesson',
            'file_path' => 'modules/module5.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 6,
            'title' => 'Society and Its Meaning',
            'description' => 'Understanding the concept of society',
            'module_type' => 'lesson',
            'file_path' => 'modules/module6.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 7,
            'title' => 'Seven Spheres of Society',
            'description' => 'Exploring the different spheres of society',
            'module_type' => 'lesson',
            'file_path' => 'modules/module7.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 8,
            'title' => 'Nature and Types of Society',
            'description' => 'Understanding different types of societies',
            'module_type' => 'lesson',
            'file_path' => 'modules/module8.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ],
        [
            'id' => 9,
            'title' => 'What is a Gender-Equal Society?',
            'description' => 'Defining and working towards gender equality',
            'module_type' => 'lesson',
            'file_path' => 'modules/module9.php',
            'file_type' => 'php',
            'total_questions' => 5,
            'points' => 50
        ]
    ];
    
    // Get progress for each module from database
    foreach ($modules as &$module) {
        $module_id = $module['id'];
        
        $stmt = $conn->prepare("
            SELECT quiz_score, quiz_attempts, completion_status, last_accessed 
            FROM student_module_access 
            WHERE student_id = ? AND module_id = ?
        ");
        $stmt->bind_param("ii", $student_id, $module_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $progress = $result->fetch_assoc();
            $module['quiz_score'] = $progress['quiz_score'];
            $module['quiz_attempts'] = $progress['quiz_attempts'];
            $module['completion_status'] = $progress['completion_status'];
            $module['completed_at'] = $progress['last_accessed'];
            $module['completed'] = true;
        } else {
            $module['quiz_score'] = null;
            $module['quiz_attempts'] = 0;
            $module['completion_status'] = 'not_started';
            $module['completed_at'] = null;
            $module['completed'] = false;
        }
        $stmt->close();
    }
    
    echo json_encode([
        'success' => true,
        'modules' => $modules
    ]);
}

function getRecentModules($conn) {
    $student_id = $_SESSION['student_id'];
    
    // Get recently accessed modules
    $stmt = $conn->prepare("
        SELECT module_id, quiz_score, completion_status, last_accessed
        FROM student_module_access 
        WHERE student_id = ? 
        ORDER BY last_accessed DESC 
        LIMIT 3
    ");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $recent_modules = [];
    
    // Module titles mapping
    $module_titles = [
        1 => 'Sex and Gender',
        2 => 'Sexual Orientation',
        3 => 'Gender Roles',
        4 => 'Gender Identity',
        5 => 'Gender Equality and Empowerment',
        6 => 'Society and Its Meaning',
        7 => 'Seven Spheres of Society',
        8 => 'Nature and Types of Society',
        9 => 'What is a Gender-Equal Society?'
    ];
    
    while ($row = $result->fetch_assoc()) {
        $module_id = $row['module_id'];
        $recent_modules[] = [
            'id' => $module_id,
            'title' => $module_titles[$module_id] ?? 'Module ' . $module_id,
            'quiz_score' => $row['quiz_score'],
            'completion_status' => $row['completion_status'],
            'last_accessed' => $row['last_accessed'],
            'completed' => $row['completion_status'] === 'completed'
        ];
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'modules' => $recent_modules
    ]);
}

$conn->close();
?>