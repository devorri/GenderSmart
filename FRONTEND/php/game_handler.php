<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized access']);
    exit;
}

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

// Create game scores table if it doesn't exist
createGameScoresTable($conn);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

switch ($action) {
    case 'get_game_stats':
        getGameStats($conn);
        break;
    case 'save_score':
        saveScore($conn);
        break;
    case 'get_leaderboard':
        getGameLeaderboard($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function createGameScoresTable($conn) {
    $query = "
        CREATE TABLE IF NOT EXISTS student_game_scores (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            game_type VARCHAR(50) DEFAULT '4_pics_1_word',
            score INT NOT NULL,
            max_score INT NOT NULL,
            percentage DECIMAL(5,2) NOT NULL,
            played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
            INDEX idx_student_game (student_id, game_type)
        )
    ";
    
    $conn->query($query);
}

function getGameStats($conn) {
    $student_id = $_SESSION['student_id'];
    
    $query = "
        SELECT 
            COALESCE(SUM(score), 0) as total_points,
            COUNT(*) as games_played,
            COALESCE(MAX(score), 0) as high_score,
            COALESCE(AVG(percentage), 0) as average_percentage
        FROM student_game_scores 
        WHERE student_id = ? AND game_type = '4_pics_1_word'
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $stats = $result->fetch_assoc();
    $stmt->close();
    
    echo json_encode(['success' => true, 'stats' => $stats]);
}

function saveScore($conn) {
    $student_id = $_SESSION['student_id'];
    $score = $_POST['score'] ?? 0;
    $max_score = $_POST['max_score'] ?? 30;
    
    if (empty($score)) {
        echo json_encode(['success' => false, 'error' => 'Score is required']);
        exit;
    }
    
    $percentage = ($score / $max_score) * 100;
    
    // Insert game score
    $insert_query = "INSERT INTO student_game_scores (student_id, game_type, score, max_score, percentage) VALUES (?, '4_pics_1_word', ?, ?, ?)";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("iiid", $student_id, $score, $max_score, $percentage);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Score saved successfully']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Failed to save score']);
    }
    $stmt->close();
}

function getGameLeaderboard($conn) {
    $query = "
        SELECT 
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            COALESCE(SUM(gs.score), 0) as total_points,
            COUNT(gs.id) as games_played,
            COALESCE(MAX(gs.score), 0) as high_score
        FROM students s
        LEFT JOIN student_game_scores gs ON s.id = gs.student_id AND gs.game_type = '4_pics_1_word'
        WHERE s.status = 'accepted'
        GROUP BY s.id
        ORDER BY total_points DESC, high_score DESC
        LIMIT 20
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $leaderboard = [];
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
        $row['rank'] = $rank++;
        $leaderboard[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'leaderboard' => $leaderboard]);
}

$conn->close();
?>