<?php
session_start();

// Add error suppression
error_reporting(0);
ini_set('display_errors', 0);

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

// Check if game tables exist and add missing columns if needed
checkGameTables($conn);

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
    case 'get_recent_games':
        getRecentGames($conn);
        break;
    case 'get_game_leaderboard':
        getSpecificGameLeaderboard($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function checkGameTables($conn) {
    // Check if student_game_sessions table has hints_used column
    $check_hints = $conn->query("SHOW COLUMNS FROM student_game_sessions LIKE 'hints_used'");
    if ($check_hints->num_rows == 0) {
        $conn->query("ALTER TABLE student_game_sessions ADD COLUMN hints_used INT DEFAULT 0");
    }
    
    // Check if student_game_stats table has all required columns
    $check_stats = $conn->query("SHOW COLUMNS FROM student_game_stats LIKE 'average_score'");
    if ($check_stats->num_rows == 0) {
        $conn->query("ALTER TABLE student_game_stats ADD COLUMN average_score DECIMAL(5,2) DEFAULT 0.00");
    }
    
    $check_time = $conn->query("SHOW COLUMNS FROM student_game_stats LIKE 'total_time_played'");
    if ($check_time->num_rows == 0) {
        $conn->query("ALTER TABLE student_game_stats ADD COLUMN total_time_played INT DEFAULT 0");
    }
    
    $check_last_played = $conn->query("SHOW COLUMNS FROM student_game_stats LIKE 'last_played'");
    if ($check_last_played->num_rows == 0) {
        $conn->query("ALTER TABLE student_game_stats ADD COLUMN last_played TIMESTAMP NULL");
    }
}

function getGameStats($conn) {
    $student_id = $_SESSION['student_id'];
    $game_type = $_GET['game_type'] ?? 'all';
    
    if ($game_type === 'all') {
        // Get overall stats across all games
        $query = "
            SELECT 
                game_type,
                COALESCE(SUM(total_points), 0) as total_points,
                COALESCE(SUM(games_played), 0) as games_played,
                COALESCE(MAX(high_score), 0) as high_score,
                COALESCE(AVG(average_score), 0) as average_percentage,
                COALESCE(SUM(total_time_played), 0) as total_time_played
            FROM student_game_stats 
            WHERE student_id = ?
            GROUP BY game_type
        ";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $student_id);
    } else {
        // Get stats for specific game
        $query = "
            SELECT 
                game_type,
                COALESCE(total_points, 0) as total_points,
                COALESCE(games_played, 0) as games_played,
                COALESCE(high_score, 0) as high_score,
                COALESCE(average_score, 0) as average_percentage,
                COALESCE(total_time_played, 0) as total_time_played
            FROM student_game_stats 
            WHERE student_id = ? AND game_type = ?
        ";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("is", $student_id, $game_type);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $stats = [];
    while ($row = $result->fetch_assoc()) {
        $stats[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'stats' => $stats]);
}

function saveScore($conn) {
    $student_id = $_SESSION['student_id'];
    $game_type = $_POST['game_type'] ?? '4_pics_gender';
    $score = intval($_POST['score'] ?? 0);
    $level_reached = intval($_POST['level_reached'] ?? 1);
    $time_spent = intval($_POST['time_spent'] ?? 0);
    $hints_used = intval($_POST['hints_used'] ?? 0);
    
    error_log("Saving score - Student: $student_id, Game: $game_type, Score: $score, Level: $level_reached, Time: $time_spent, Hints: $hints_used");
    
    if (empty($score)) {
        echo json_encode(['success' => false, 'error' => 'Score is required']);
        exit;
    }
    
    // Validate game type
    $valid_games = ['4_pics_gender', 'gender_quiz', 'memory_match'];
    if (!in_array($game_type, $valid_games)) {
        echo json_encode(['success' => false, 'error' => 'Invalid game type']);
        exit;
    }
    
    // Insert game session
    $insert_query = "
        INSERT INTO student_game_sessions 
        (student_id, game_type, score, level_reached, time_spent, hints_used) 
        VALUES (?, ?, ?, ?, ?, ?)
    ";
    $stmt = $conn->prepare($insert_query);
    $stmt->bind_param("isiiii", $student_id, $game_type, $score, $level_reached, $time_spent, $hints_used);
    
    if ($stmt->execute()) {
        error_log("Game session inserted successfully");
        // Update game statistics
        updateStudentGameStats($conn, $student_id, $game_type, $score, $time_spent);
        echo json_encode(['success' => true, 'message' => 'Score saved successfully']);
    } else {
        $error = $stmt->error;
        error_log("Failed to insert game session: " . $error);
        echo json_encode(['success' => false, 'error' => 'Failed to save score: ' . $error]);
    }
    $stmt->close();
}

function updateStudentGameStats($conn, $student_id, $game_type, $score, $time_spent) {
    // Calculate new statistics
    $stats_query = "
        INSERT INTO student_game_stats 
        (student_id, game_type, total_points, games_played, high_score, average_score, total_time_played, last_played)
        SELECT 
            ?,
            ?,
            COALESCE(SUM(score), 0),
            COUNT(*),
            COALESCE(MAX(score), 0),
            COALESCE(AVG(score), 0),
            COALESCE(SUM(time_spent), 0),
            NOW()
        FROM student_game_sessions 
        WHERE student_id = ? AND game_type = ?
        ON DUPLICATE KEY UPDATE
        total_points = VALUES(total_points),
        games_played = VALUES(games_played),
        high_score = VALUES(high_score),
        average_score = VALUES(average_score),
        total_time_played = VALUES(total_time_played),
        last_played = VALUES(last_played),
        updated_at = NOW()
    ";
    
    $stmt = $conn->prepare($stats_query);
    // FIXED: Changed from "isisi" to "isis" (4 parameters instead of 5)
    $stmt->bind_param("isis", $student_id, $game_type, $student_id, $game_type);
    
    if ($stmt->execute()) {
        error_log("Game stats updated successfully");
    } else {
        error_log("Failed to update game stats: " . $stmt->error);
    }
    $stmt->close();
}

function getGameLeaderboard($conn) {
    $game_type = $_GET['game_type'] ?? 'all';
    $limit = min(20, intval($_GET['limit'] ?? 20));
    
    if ($game_type === 'all') {
        // Overall leaderboard across all games
        $query = "
            SELECT 
                s.student_id,
                s.full_name,
                s.course,
                s.year_level,
                COALESCE(SUM(gs.total_points), 0) as total_points,
                COALESCE(SUM(gs.games_played), 0) as games_played,
                COALESCE(MAX(gs.high_score), 0) as high_score
            FROM students s
            LEFT JOIN student_game_stats gs ON s.id = gs.student_id
            WHERE s.status = 'accepted'
            GROUP BY s.id, s.student_id, s.full_name, s.course, s.year_level
            ORDER BY total_points DESC
            LIMIT ?
        ";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("i", $limit);
    } else {
        // Game-specific leaderboard
        $query = "
            SELECT 
                s.student_id,
                s.full_name,
                s.course,
                s.year_level,
                COALESCE(gs.total_points, 0) as total_points,
                COALESCE(gs.games_played, 0) as games_played,
                COALESCE(gs.high_score, 0) as high_score
            FROM students s
            LEFT JOIN student_game_stats gs ON s.id = gs.student_id AND gs.game_type = ?
            WHERE s.status = 'accepted'
            ORDER BY gs.total_points DESC
            LIMIT ?
        ";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("si", $game_type, $limit);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $leaderboard = [];
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
        $row['rank'] = $rank++;
        $leaderboard[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'leaderboard' => $leaderboard, 'game_type' => $game_type]);
}

function getRecentGames($conn) {
    $student_id = $_SESSION['student_id'];
    $limit = min(10, intval($_GET['limit'] ?? 10));
    
    $query = "
        SELECT 
            game_type,
            score,
            level_reached,
            time_spent,
            hints_used,
            completed_at
        FROM student_game_sessions 
        WHERE student_id = ?
        ORDER BY completed_at DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $student_id, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $recent_games = [];
    while ($row = $result->fetch_assoc()) {
        $recent_games[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'recent_games' => $recent_games]);
}

function getSpecificGameLeaderboard($conn) {
    $game_type = $_GET['game_type'] ?? '4_pics_gender';
    $limit = min(20, intval($_GET['limit'] ?? 20));
    
    $query = "
        SELECT 
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            COALESCE(gs.total_points, 0) as total_points,
            COALESCE(gs.games_played, 0) as games_played,
            COALESCE(gs.high_score, 0) as high_score,
            COALESCE(gs.average_score, 0) as average_score
        FROM students s
        LEFT JOIN student_game_stats gs ON s.id = gs.student_id AND gs.game_type = ?
        WHERE s.status = 'accepted'
        ORDER BY gs.total_points DESC, gs.high_score DESC
        LIMIT ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("si", $game_type, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $leaderboard = [];
    $rank = 1;
    while ($row = $result->fetch_assoc()) {
        $row['rank'] = $rank++;
        $leaderboard[] = $row;
    }
    $stmt->close();
    
    echo json_encode(['success' => true, 'leaderboard' => $leaderboard, 'game_type' => $game_type]);
}

$conn->close();
?>