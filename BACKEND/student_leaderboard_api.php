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
    case 'get_leaderboard':
        getLeaderboard($conn);
        break;
    default:
        echo json_encode(['success' => false, 'error' => 'Invalid action']);
        break;
}

function getLeaderboard($conn) {
    $student_id = $_SESSION['student_id'];
    
    // Leaderboard with modules, activities, and FIXED game points (from student_game_sessions)
    $query = "
        SELECT 
            s.id,
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            COALESCE(module_stats.modules_completed, 0) AS modules_completed,
            COALESCE(activity_stats.activities_completed, 0) AS activities_completed,
            COALESCE(game_stats.game_points, 0) AS game_points,
            COALESCE(module_stats.modules_completed, 0) * 50 + 
            COALESCE(activity_stats.activities_completed, 0) * 30 +
            COALESCE(game_stats.game_points, 0) AS overall_score
        FROM students s
        LEFT JOIN (
            SELECT 
                student_id,
                COUNT(*) AS modules_completed
            FROM student_module_access 
            WHERE completion_status = 'completed'
            GROUP BY student_id
        ) module_stats ON s.id = module_stats.student_id
        LEFT JOIN (
            SELECT 
                student_id,
                COUNT(*) AS activities_completed
            FROM student_activity_submissions 
            WHERE submitted_at IS NOT NULL
            GROUP BY student_id
        ) activity_stats ON s.id = activity_stats.student_id
        LEFT JOIN (
            SELECT 
                student_id,
                SUM(score) AS game_points
            FROM student_game_sessions
            GROUP BY student_id
        ) game_stats ON s.id = game_stats.student_id
        WHERE s.status = 'accepted'
        ORDER BY overall_score DESC
        LIMIT 20
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $leaderboard = [];
    $rank = 1;
    $my_rank = null;
    
    while ($row = $result->fetch_assoc()) {
        $row['rank'] = $rank;

        if ($row['id'] == $student_id) {
            $my_rank = $row;
        }

        $leaderboard[] = $row;
        $rank++;
    }
    $stmt->close();
    
    if (!$my_rank) {
        $my_rank = getMyRank($conn, $student_id);
    }
    
    echo json_encode([
        'success' => true,
        'leaderboard' => $leaderboard,
        'my_rank' => $my_rank
    ]);
}

function getMyRank($conn, $student_id) {

    $query = "
        SELECT 
            s.id,
            s.student_id,
            s.full_name,
            s.course,
            s.year_level,
            COALESCE(module_stats.modules_completed, 0) AS modules_completed,
            COALESCE(activity_stats.activities_completed, 0) AS activities_completed,
            COALESCE(game_stats.game_points, 0) AS game_points,
            COALESCE(module_stats.modules_completed, 0) * 50 + 
            COALESCE(activity_stats.activities_completed, 0) * 30 +
            COALESCE(game_stats.game_points, 0) AS overall_score,
            (
                SELECT COUNT(*) + 1 
                FROM (
                    SELECT 
                        COALESCE(m.modules_completed, 0) * 50 +
                        COALESCE(a.activities_completed, 0) * 30 +
                        COALESCE(g.game_points, 0) AS score
                    FROM students s2
                    LEFT JOIN (
                        SELECT student_id, COUNT(*) AS modules_completed
                        FROM student_module_access WHERE completion_status = 'completed'
                        GROUP BY student_id
                    ) m ON s2.id = m.student_id
                    LEFT JOIN (
                        SELECT student_id, COUNT(*) AS activities_completed
                        FROM student_activity_submissions WHERE submitted_at IS NOT NULL
                        GROUP BY student_id
                    ) a ON s2.id = a.student_id
                    LEFT JOIN (
                        SELECT student_id, SUM(score) AS game_points
                        FROM student_game_sessions GROUP BY student_id
                    ) g ON s2.id = g.student_id
                    WHERE s2.status = 'accepted'
                    HAVING score > (
                        SELECT 
                            COALESCE(m2.modules_completed, 0) * 50 +
                            COALESCE(a2.activities_completed, 0) * 30 +
                            COALESCE(g2.game_points, 0)
                        FROM students s3
                        LEFT JOIN (
                            SELECT student_id, COUNT(*) AS modules_completed
                            FROM student_module_access WHERE completion_status = 'completed'
                            GROUP BY student_id
                        ) m2 ON s3.id = m2.student_id
                        LEFT JOIN (
                            SELECT student_id, COUNT(*) AS activities_completed
                            FROM student_activity_submissions WHERE submitted_at IS NOT NULL
                            GROUP BY student_id
                        ) a2 ON s3.id = a2.student_id
                        LEFT JOIN (
                            SELECT student_id, SUM(score) AS game_points
                            FROM student_game_sessions GROUP BY student_id
                        ) g2 ON s3.id = g2.student_id
                        WHERE s3.id = $student_id
                    )
                ) AS ranked_students
            ) AS rank
        FROM students s
        LEFT JOIN (
            SELECT student_id, COUNT(*) AS modules_completed
            FROM student_module_access WHERE completion_status = 'completed'
            GROUP BY student_id
        ) module_stats ON s.id = module_stats.student_id
        LEFT JOIN (
            SELECT student_id, COUNT(*) AS activities_completed
            FROM student_activity_submissions WHERE submitted_at IS NOT NULL
            GROUP BY student_id
        ) activity_stats ON s.id = activity_stats.student_id
        LEFT JOIN (
            SELECT student_id, SUM(score) AS game_points
            FROM student_game_sessions GROUP BY student_id
        ) game_stats ON s.id = game_stats.student_id
        WHERE s.id = ?
    ";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $my_rank = $result->fetch_assoc();
    $stmt->close();

    return $my_rank;
}

$conn->close();
?>
