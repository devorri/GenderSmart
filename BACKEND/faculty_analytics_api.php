<?php
session_start();

// Check if faculty is logged in
if (!isset($_SESSION['faculty_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

// Set content type to JSON
header('Content-Type: application/json');

// DB credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gendersmart_db";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'error' => 'Database connection failed']);
    exit;
}

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'get_analytics':
        getAnalytics($conn);
        break;
    case 'get_leaderboard':
        getLeaderboard($conn);
        break;
    case 'get_incomplete_activities':
        getIncompleteActivities($conn);
        break;
    case 'get_courses':
        getCourses($conn);
        break;
    case 'get_student_filter':
        getStudentFilter($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function getAnalytics($conn) {
    $faculty_id = $_SESSION['faculty_id'];
    $course_filter = $_GET['course'] ?? '';
    $year_filter = $_GET['year'] ?? '';
    $period_filter = $_GET['period'] ?? 'all';
    
    // Build course and year filters
    $where_conditions = ["s.faculty_id = ?", "s.status = 'accepted'"];
    $params = [$faculty_id];
    $param_types = "i";
    
    if (!empty($course_filter)) {
        $where_conditions[] = "s.course = ?";
        $params[] = $course_filter;
        $param_types .= "s";
    }
    
    if (!empty($year_filter)) {
        $where_conditions[] = "s.year_level = ?";
        $params[] = $year_filter;
        $param_types .= "s";
    }
    
    $where_clause = implode(" AND ", $where_conditions);
    
    // Get student performance metrics - USING ONLY TABLES WITH DATA
    $performance_query = "
        SELECT 
            COUNT(DISTINCT s.id) as total_students,
            COUNT(DISTINCT sma.student_id) as active_students,
            COUNT(sma.id) as total_module_views,
            COUNT(DISTINCT sma.module_id) as unique_modules_accessed,
            AVG(COALESCE(sma.quiz_score, 0)) as avg_quiz_score,
            SUM(CASE WHEN sma.completion_status = 'completed' THEN 1 ELSE 0 END) as completed_modules,
            SUM(sma.quiz_attempts) as total_quiz_attempts,
            COUNT(DISTINCT CASE WHEN sma.quiz_score IS NOT NULL THEN sma.student_id END) as students_with_quiz_scores,
            -- Calculate completion rate
            ROUND((COUNT(DISTINCT sma.student_id) * 100.0 / COUNT(DISTINCT s.id)), 2) as completion_rate
        FROM students s
        LEFT JOIN student_module_access sma ON s.id = sma.student_id
        WHERE $where_clause
    ";
    
    $stmt = $conn->prepare($performance_query);
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $performance = $result->fetch_assoc();
    $stmt->close();
    
    // Add avg_grade for compatibility with your frontend
    $performance['avg_grade'] = $performance['avg_quiz_score'];
    
    // Get module engagement
    $module_engagement = getModuleEngagement($conn, $faculty_id, $where_clause, $params, $param_types);
    
    // Get performance trends
    $performance_trends = getPerformanceTrends($conn, $faculty_id, $where_clause, $params, $param_types);
    
    // Get course engagement
    $course_engagement = getCourseEngagement($conn, $faculty_id);
    
    // For compatibility, add empty activity engagement
    $activity_engagement = [
        'total_submissions' => 0,
        'late_submissions' => 0,
        'avg_grade' => 0,
        'unique_students' => 0
    ];
    
    echo json_encode([
        'success' => true,
        'data' => [
            'performance' => $performance,
            'module_engagement' => $module_engagement,
            'activity_engagement' => $activity_engagement,
            'performance_trends' => $performance_trends,
            'course_engagement' => $course_engagement
        ]
    ]);
}

function getModuleEngagement($conn, $faculty_id, $where_clause, $params, $param_types) {
    $query = "
        SELECT 
            COUNT(sma.id) as total_views,
            COUNT(DISTINCT sma.student_id) as unique_students,
            AVG(sma.quiz_score) as avg_quiz_score,
            SUM(sma.quiz_attempts) as total_quiz_attempts,
            COUNT(CASE WHEN sma.completion_status = 'completed' THEN 1 END) as completed_modules,
            COUNT(CASE WHEN sma.completion_status = 'in_progress' THEN 1 END) as in_progress_modules
        FROM students s
        LEFT JOIN student_module_access sma ON s.id = sma.student_id
        LEFT JOIN modules m ON sma.module_id = m.id
        WHERE $where_clause AND m.faculty_id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $new_params = array_merge($params, [$faculty_id]);
    $new_types = $param_types . "i";
    $stmt->bind_param($new_types, ...$new_params);
    $stmt->execute();
    $result = $stmt->get_result();
    $engagement = $result->fetch_assoc();
    $stmt->close();
    
    return $engagement;
}

function getPerformanceTrends($conn, $faculty_id, $where_clause, $params, $param_types) {
    $query = "
        SELECT 
            DATE(sma.accessed_at) as date,
            AVG(sma.quiz_score) as avg_grade,
            COUNT(sma.id) as module_views,
            COUNT(DISTINCT sma.student_id) as active_students
        FROM students s
        LEFT JOIN student_module_access sma ON s.id = sma.student_id
        LEFT JOIN modules m ON sma.module_id = m.id
        WHERE $where_clause AND m.faculty_id = ? AND sma.accessed_at IS NOT NULL
        GROUP BY DATE(sma.accessed_at)
        ORDER BY date DESC
        LIMIT 30
    ";
    
    $stmt = $conn->prepare($query);
    $new_params = array_merge($params, [$faculty_id]);
    $new_types = $param_types . "i";
    $stmt->bind_param($new_types, ...$new_params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $trends = [];
    while ($row = $result->fetch_assoc()) {
        $trends[] = $row;
    }
    $stmt->close();
    
    return $trends;
}

function getCourseEngagement($conn, $faculty_id) {
    $query = "
        SELECT 
            s.course,
            COUNT(DISTINCT s.id) as total_students,
            COUNT(sma.id) as module_views,
            AVG(sma.quiz_score) as avg_quiz_score,
            COUNT(CASE WHEN sma.completion_status = 'completed' THEN 1 END) as completed_modules,
            COUNT(DISTINCT sma.student_id) as active_students
        FROM students s
        LEFT JOIN student_module_access sma ON s.id = sma.student_id
        WHERE s.faculty_id = ? AND s.status = 'accepted'
        GROUP BY s.course
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $engagement = [];
    while ($row = $result->fetch_assoc()) {
        $engagement[] = $row;
    }
    $stmt->close();
    
    return $engagement;
}

function getLeaderboard($conn) {
    $faculty_id = $_SESSION['faculty_id'];
    $ranking_type = $_GET['ranking_type'] ?? 'overall';
    $course_filter = $_GET['course'] ?? '';
    $year_filter = $_GET['year'] ?? '';
    
    // Build filters
    $where_conditions = ["s.faculty_id = ?", "s.status = 'accepted'"];
    $params = [$faculty_id];
    $param_types = "i";
    
    if (!empty($course_filter)) {
        $where_conditions[] = "s.course = ?";
        $params[] = $course_filter;
        $param_types .= "s";
    }
    
    if (!empty($year_filter)) {
        $where_conditions[] = "s.year_level = ?";
        $params[] = $year_filter;
        $param_types .= "s";
    }
    
    $where_clause = implode(" AND ", $where_conditions);
    
    // Build ranking query using ONLY student_module_access data
    $order_by = '';
    switch ($ranking_type) {
        case 'modules':
            $order_by = "modules_completed DESC";
            break;
        case 'quizzes':
            $order_by = "quiz_score DESC";
            break;
        default: // overall
            $order_by = "overall_score DESC";
            break;
    }
    
    $query = "
        SELECT 
            s.id,
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            COALESCE(AVG(sma.quiz_score), 0) as quiz_score,
            COUNT(DISTINCT sma.module_id) as modules_completed,
            COUNT(sma.id) as total_module_views,
            SUM(CASE WHEN sma.completion_status = 'completed' THEN 1 ELSE 0 END) as modules_finished,
            -- For compatibility, set activity_score to 0 since we don't have activity data
            0 as activity_score,
            0 as activities_completed,
            (COALESCE(AVG(sma.quiz_score), 0) * 0.6 + COUNT(DISTINCT sma.module_id) * 10 * 0.4) as overall_score
        FROM students s
        LEFT JOIN student_module_access sma ON s.id = sma.student_id
        WHERE $where_clause
        GROUP BY s.id, s.student_id, s.full_name, s.course, s.year_level
        ORDER BY $order_by
        LIMIT 50
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param($param_types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $leaderboard = [];
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
        $row['rank'] = $rank++;
        $leaderboard[] = $row;
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'leaderboard' => $leaderboard
    ]);
}

function getIncompleteActivities($conn) {
    $faculty_id = $_SESSION['faculty_id'];
    
    // Since we don't have activities, show incomplete modules instead
    $query = "
        SELECT 
            s.id,
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            m.id as module_id,
            m.title as activity_title,
            m.created_at as deadline,
            'Module' as type,
            CASE 
                WHEN sma.completion_status != 'completed' THEN 'Incomplete'
                ELSE 'Completed'
            END as status
        FROM students s
        CROSS JOIN modules m
        LEFT JOIN student_module_access sma ON s.id = sma.student_id AND m.id = sma.module_id
        WHERE s.faculty_id = ? 
        AND s.status = 'accepted'
        AND m.faculty_id = ?
        AND m.is_active = 1
        AND (sma.id IS NULL OR sma.completion_status != 'completed')
        ORDER BY m.created_at ASC, s.full_name ASC
        LIMIT 50
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $faculty_id, $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $incomplete = [];
    while ($row = $result->fetch_assoc()) {
        $incomplete[] = $row;
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'incomplete' => $incomplete
    ]);
}

function getCourses($conn) {
    $faculty_id = $_SESSION['faculty_id'];
    
    $query = "
        SELECT DISTINCT course 
        FROM students 
        WHERE faculty_id = ? AND status = 'accepted'
        ORDER BY course
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $courses = [];
    while ($row = $result->fetch_assoc()) {
        $courses[] = $row['course'];
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'courses' => $courses
    ]);
}

function getStudentFilter($conn) {
    $faculty_id = $_SESSION['faculty_id'];
    
    $query = "
        SELECT DISTINCT course, year_level
        FROM students 
        WHERE faculty_id = ? AND status = 'accepted'
        ORDER BY course, year_level
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $faculty_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $filters = [
        'courses' => [],
        'years' => []
    ];
    
    while ($row = $result->fetch_assoc()) {
        if (!in_array($row['course'], $filters['courses'])) {
            $filters['courses'][] = $row['course'];
        }
        if (!in_array($row['year_level'], $filters['years'])) {
            $filters['years'][] = $row['year_level'];
        }
    }
    $stmt->close();
    
    echo json_encode([
        'success' => true,
        'filters' => $filters
    ]);
}

$conn->close();
?>