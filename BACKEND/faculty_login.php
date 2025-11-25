<?php
session_start();

// CLEAR ALL OUTPUT BUFFERS FIRST
while (ob_get_level()) {
    ob_end_clean();
}

// Set headers to prevent caching
header("Cache-Control: no-cache, no-store, must-revalidate");
header("Pragma: no-cache");
header("Expires: 0");

// DB credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gendersmart_db";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    $_SESSION['login_error'] = 'Database connection failed. Please try again later.';
    header("Location: ../FRONTEND/faculty_login.php");
    exit;
}

// Check if faculty_accounts table exists, if not create it WITH ALL COLUMNS
$table_check = $conn->query("SHOW TABLES LIKE 'faculty_accounts'");
if ($table_check->num_rows == 0) {
    // Create table with ALL required columns including last_login
    $create_table = "CREATE TABLE faculty_accounts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        faculty_id VARCHAR(20) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        full_name VARCHAR(100) NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        course VARCHAR(200) NOT NULL,
        year_level VARCHAR(50) NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_by INT NULL DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        last_login TIMESTAMP NULL
    )";

    if (!$conn->query($create_table)) {
        $_SESSION['login_error'] = 'System initialization failed. Please contact administrator.';
        header("Location: ../FRONTEND/faculty_login.php");
        exit;
    }
    
    // Insert a sample faculty account for testing
    $sample_password = password_hash('faculty123', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO faculty_accounts (faculty_id, password, full_name, email, course, year_level) VALUES 
        ('FAC001', '$sample_password', 'John Smith', 'john.smith@university.edu', 'Computer Science', '1st Year')");
} else {
    // Table exists, check if last_login column exists
    $column_check = $conn->query("SHOW COLUMNS FROM faculty_accounts LIKE 'last_login'");
    if ($column_check->num_rows == 0) {
        // Add the missing last_login column
        $conn->query("ALTER TABLE faculty_accounts ADD COLUMN last_login TIMESTAMP NULL AFTER updated_at");
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_id = trim($_POST['faculty_id'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($faculty_id) || empty($password)) {
        $_SESSION['login_error'] = 'Faculty ID and password are required.';
        header("Location: ../FRONTEND/faculty_login.php");
        exit;
    }
    
    // Check if faculty account exists and is active
    $stmt = $conn->prepare("SELECT id, faculty_id, password, full_name, email, course, year_level, is_active FROM faculty_accounts WHERE faculty_id = ?");
    if (!$stmt) {
        $_SESSION['login_error'] = 'Database error. Please try again.';
        header("Location: ../FRONTEND/faculty_login.php");
        exit;
    }
    
    $stmt->bind_param("s", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $faculty = $result->fetch_assoc();
        
        // Check if account is active
        if (!$faculty['is_active']) {
            $_SESSION['login_error'] = 'Your faculty account has been deactivated. Please contact the administrator.';
            header("Location: ../FRONTEND/faculty_login.php");
            exit;
        }
        
        // Verify password strictly against hash
        $isValid = password_verify($password, $faculty['password']);

        if ($isValid) {
            // Login successful - DESTROY OLD SESSION COMPLETELY
            session_regenerate_id(true);
            
            // Set session variables
            $_SESSION['faculty_id'] = $faculty['id'];
            $_SESSION['faculty_faculty_id'] = $faculty['faculty_id'];
            $_SESSION['faculty_name'] = $faculty['full_name'];
            $_SESSION['faculty_email'] = $faculty['email'];
            $_SESSION['faculty_course'] = $faculty['course'];
            $_SESSION['faculty_year_level'] = $faculty['year_level'];
            $_SESSION['faculty_logged_in'] = true;
            $_SESSION['last_activity'] = time();
            
            // Update last login - WITH ERROR HANDLING
            $update_sql = "UPDATE faculty_accounts SET last_login = NOW() WHERE id = ?";
            $update_stmt = $conn->prepare($update_sql);
            
            if ($update_stmt) {
                $update_stmt->bind_param("i", $faculty['id']);
                $update_stmt->execute();
                $update_stmt->close();
            }
            // If update fails, continue with login anyway
            
            // Force session write
            session_write_close();
            
            // REDIRECT TO DASHBOARD
            header("Location: ../FRONTEND/faculty_dashboard.php");
            exit;
        } else {
            $_SESSION['login_error'] = 'Incorrect password. Please check your password and try again.';
            header("Location: ../FRONTEND/faculty_login.php");
            exit;
        }
    } else {
        $_SESSION['login_error'] = 'No faculty account found with that Faculty ID. Please check your Faculty ID or contact the administrator.';
        header("Location: ../FRONTEND/faculty_login.php");
        exit;
    }
} else {
    $_SESSION['login_error'] = 'Invalid request method.';
    header("Location: ../FRONTEND/faculty_login.php");
    exit;
}

$conn->close();
?>