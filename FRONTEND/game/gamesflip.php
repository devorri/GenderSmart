<?php
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header('Location: /FRONTEND/login.php');
    exit;
}

// Get student info from session
$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'] ?? 'Student';
$student_number = $_SESSION['student_student_id'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gender Flip Cards</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="/FRONTEND/css/gamesflip.css">
</head>
<body>
    <!-- Add student info in a hidden field -->
    <div id="student-data" 
         data-student-id="<?php echo $student_id; ?>" 
         data-student-name="<?php echo htmlspecialchars($student_name); ?>" 
         data-student-number="<?php echo htmlspecialchars($student_number); ?>">
    </div>
    
    <div class="game-container">
        <!-- Welcome Screen -->
        <div id="welcome-screen" class="screen active">
            <div class="header">
                <div class="logo">
                    <i class="fas fa-transgender-alt"></i>
                </div>
                <div class="points-display">
                    <i class="fas fa-coins"></i>
                    <span id="total-points">100</span>
                </div>
            </div>
           <div class="welcome-content">
                <div class="logo-container">
                    <div class="main-logo">
                        <i class="fas fa-transgender-alt"></i>
                        <h1>Gender Flip Cards</h1>
                    </div>
                    <div class="tagline-image">
                        <img src="/image/1.jpg" alt="Gender Flip Cards Tagline" />
                    </div>
                </div>
                
                <div class="game-description">
                    <p>Challenge your perception and rethink gender norms <br>Flip each card to match gender-related terms with their definitions. Break stereotypes, uncover truths, and expand your understanding of gender concepts.</p>
                </div>
                
                <div class="buttons">
                    <button id="play-game-btn" class="btn btn-primary">
                        <i class="fas fa-play"></i> Play Game
                    </button>
                    <button id="concepts-btn" class="btn btn-info">
                        <i class="fas fa-book"></i> Game Concepts
                    </button>
                </div>
            </div>
        </div>

        <!-- Tutorial Modal -->
        <div id="tutorial-modal" class="modal">
            <div class="modal-content">
                <button class="modal-close" id="tutorial-modal-close">
                    <i class="fas fa-times"></i>
                </button>
              <h2><i class="fa-solid fa-chalkboard-user"></i> Game Tutorial</h2>

                <div class="tutorial-steps">
                    <div class="tutorial-step active" id="step-1">
                        <h3><i class="fa-solid fa-hand-wave"></i> Welcome to Gender Flip Cards!</h3>
                        <p>This game will help you learn about gender concepts while having fun. Let's go through the basics.</p>
                        <div class="game-description">
                            <p><strong><i class="fa-solid fa-bullseye"></i> Objective:</strong> Match gender-related terms with their correct definitions by flipping cards.</p>
                        </div>
                    </div>

                    <div class="tutorial-step" id="step-2">
                        <h3><i class="fa-solid fa-gamepad"></i> How to Play</h3>
                        <p><i class="fa-solid fa-mouse-pointer"></i> 1. Click on a card to flip it and reveal either a term or definition.</p>
                        <p><i class="fa-solid fa-repeat"></i> 2. Click on another card to find its matching pair.</p>
                        <p><i class="fa-solid fa-check-double"></i> 3. If the cards match (term and its correct definition), they will stay flipped.</p>
                        <p><i class="fa-solid fa-shuffle"></i> 4. If they don't match, they will flip back and the cards will shuffle.</p>
                    </div>

                    <div class="tutorial-step" id="step-3">
                        <h3><i class="fa-solid fa-star"></i> Game Features</h3>
                        <p><strong><i class="fa-solid fa-hourglass-half"></i> Timer:</strong> Complete matches before time runs out.</p>
                        <p><strong><i class="fa-solid fa-fire-flame-curved"></i> Combo System:</strong> Consecutive matches create combos for bonus points.</p>
                        <p><strong><i class="fa-solid fa-bolt"></i> Power-ups:</strong> Use special abilities to help you complete levels.</p>
                        <p><strong><i class="fa-solid fa-layer-group"></i> Levels:</strong> Progress through 20 levels with increasing difficulty.</p>
                    </div>

                    <div class="tutorial-step" id="step-4">
                        <h3><i class="fa-solid fa-wand-magic-sparkles"></i> Power-ups</h3>
                        <p><strong><i class="fa-solid fa-clock"></i> Time Freeze:</strong> Temporarily stops the timer (Cost: 5 points)</p>
                        <p><strong><i class="fa-solid fa-eye"></i> Reveal:</strong> Shows all cards briefly (Cost: 5 points)</p>
                        <p><strong><i class="fa-solid fa-lightbulb"></i> Hint:</strong> Briefly shows a matching pair (Cost: 1 point)</p>
                    </div>

                    <div class="tutorial-step" id="step-5">
                        <h3><i class="fa-solid fa-play-circle"></i> Ready to Play?</h3>
                        <p><i class="fa-solid fa-coins"></i> You'll start with 100 points. Each game costs 5 points to play.</p>
                        <p><i class="fa-solid fa-trophy"></i> Complete levels to earn more points and unlock achievements!</p>
                        <div class="game-description">
                            <p><i class="fa-solid fa-heart"></i> Remember: This game is about learning and understanding gender concepts in a fun way!</p>
                        </div>
                    </div>
                </div>

                <div class="step-indicator">
                    <div class="step-dot active" data-step="1"></div>
                    <div class="step-dot" data-step="2"></div>
                    <div class="step-dot" data-step="3"></div>
                    <div class="step-dot" data-step="4"></div>
                    <div class="step-dot" data-step="5"></div>
                </div>
                <div class="tutorial-controls">
                    <button id="prev-step" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Previous
                    </button>
                    <button id="next-step" class="btn btn-primary">
                        Next <i class="fas fa-arrow-right"></i>
                    </button>
                    <button id="skip-tutorial" class="btn btn-info">
                        Skip Tutorial
                    </button>
                </div>
            </div>
        </div>

        <!-- Concepts Modal -->
        <div id="concepts-modal" class="modal">
            <div class="modal-content">
                <button class="modal-close" id="concepts-modal-close">
                    <i class="fas fa-times"></i>
                </button>
                <h2>Understanding The Game Concepts</h2>
              <p>Purpose of Gender Flip Cards is to help students recognize and challenge common gender stereotypes in a fun and interactive way. Through flipping and matching cards that represent different gender roles, traits, and situations, students can develop a deeper understanding of gender equality and inclusivity. The game encourages critical thinking, empathy, and awareness about how gender perceptions influence behavior and opportunities in society.</p>
                
                <p>Playing this game will help you understand these and many more gender-related concepts!</p>
            </div>
        </div>

        <!-- Game Screen -->
        <div id="game-screen" class="screen">
            <div class="game-header">
                <div class="game-title">
                    <i class="fas fa-transgender-alt"></i>
                    <h1 id="level-title">Level 1: Basic Gender Concepts</h1>
                </div>
                <div class="timer-container" id="timer">
                    <i class="fas fa-clock"></i>
                    <span id="timer-value">60</span>
                </div>
            </div>
            
            <div class="game-info-container">
                <div class="info-card">
                    <div class="info-label">Level</div>
                    <div class="info-value" id="level-value">1</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Score</div>
                    <div class="info-value" id="score-value">0</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Matches</div>
                    <div class="info-value" id="matches-value">0/4</div>
                </div>
                <div class="info-card">
                    <div class="info-label">Points</div>
                    <div class="info-value" id="points-value">95</div>
                </div>
            </div>
            
            <div class="level-info">
                <h2 id="level-desc">Match these fundamental gender studies terms</h2>
                <p>Find the matching pairs of terms and definitions</p>
            </div>
            
            <div class="progress-container">
                <div class="progress-bar" id="progress-bar"></div>
            </div>
            
            <div class="game-content">
                <div class="powerups-container">
                    <div class="powerup" id="time-freeze-powerup">
                        <i class="fas fa-clock"></i> Time Freeze (5)
                    </div>
                    <div class="powerup" id="reveal-powerup">
                        <i class="fas fa-eye"></i> Reveal (5)
                    </div>
                </div>
                
                <div class="cards-container" id="cards-container">
                    <!-- Cards will be generated here -->
                </div>
                
                <div class="game-controls">
                    <button id="hint-btn" class="btn btn-secondary">
                        <i class="fas fa-lightbulb"></i> Hint (1)
                    </button>
                    <button id="shuffle-btn" class="btn btn-info">
                        <i class="fas fa-random"></i> Shuffle
                    </button>
                    <button id="quit-btn" class="btn btn-primary">
                        <i class="fas fa-door-open"></i> Quit
                    </button>
                </div>
            </div>
            
            <div class="combo-counter" id="combo-counter"></div>
        </div>

        <!-- Level Complete Screen -->
        <div id="level-complete-screen" class="screen">
            <div class="header">
                <div class="logo">
                    <i class="fas fa-trophy"></i>
                    <h1>Level Complete!</h1>
                </div>
            </div>
            <div class="welcome-content">
                <div class="level-feedback">
                    <h3 id="level-feedback-title">Excellent!</h3>
                    <p id="level-feedback-desc">You completed the level with plenty of time to spare!</p>
                    <h2 id="level-text">Level 1 Complete!</h2>
                    <div class="score-breakdown">
                        <div class="score-item">
                            <span>Level Score:</span>
                            <span id="level-score">+120</span>
                        </div>
                        <div class="score-item">
                            <span>Points Earned:</span>
                            <span id="points-earned">+12</span>
                        </div>
                        <div class="score-item">
                            <span>Combo Bonus:</span>
                            <span id="combo-bonus">+10</span>
                        </div>
                        <div class="score-item total">
                            <span>Total Score:</span>
                            <span id="final-score">120</span>
                        </div>
                    </div>
                </div>
                
                <div id="unlocked-content" class="unlocked-content"></div>
                
                <div class="buttons">
                    <button id="next-level-btn" class="btn btn-primary">
                        <i class="fas fa-arrow-right"></i> Next Level
                    </button>
                    <button id="menu-btn" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Main Menu
                    </button>
                </div>
            </div>
        </div>

        <!-- Game Over Screen -->
        <div id="game-over-screen" class="screen">
            <div class="header">
                <div class="logo">
                    <i class="fas fa-gamepad"></i>
                    <h1>Game Over</h1>
                </div>
            </div>
            <div class="welcome-content">
                <div class="level-feedback">
                    <h3 id="final-text">Time's Up!</h3>
                    <p id="performance-message">Great job! You have a solid understanding of gender studies.</p>
                    
                    <div class="score-breakdown">
                        <div class="score-item">
                            <span>Levels Completed:</span>
                            <span id="levels-completed">5</span>
                        </div>
                        <div class="score-item">
                            <span>Total Score:</span>
                            <span id="total-score">450</span>
                        </div>
                        <div class="score-item">
                            <span>Points Earned:</span>
                            <span id="points-earned-total">+35</span>
                        </div>
                    </div>
                    
                    <div class="feedback-stars">
                        <i class="fas fa-star star filled"></i>
                        <i class="fas fa-star star filled"></i>
                        <i class="fas fa-star star filled"></i>
                        <i class="fas fa-star star"></i>
                        <i class="fas fa-star star"></i>
                    </div>
                    
                    <div id="achievements-earned"></div>
                </div>
                
                <div class="buttons">
                    <button id="play-again-btn" class="btn btn-primary">
                        <i class="fas fa-redo"></i> Play Again
                    </button>
                    <button id="back-to-menu-btn" class="btn btn-secondary">
                        <i class="fas fa-home"></i> Main Menu
                    </button>
                </div>
            </div>
        </div>

        <!-- No Points Screen -->
        <div id="no-points-screen" class="screen">
            <div class="header">
                <div class="logo">
                    <i class="fas fa-exclamation-triangle"></i>
                    <h1>Not Enough Points</h1>
                </div>
            </div>
            <div class="welcome-content">
                <div class="level-feedback">
                    <h3>Oops! You need more points to play.</h3>
                    <p>You currently have <span id="current-points">95</span> points, but you need 100 to play the game.</p>
                    <p>Complete more levels to earn points, or try the tutorial to learn more about gender concepts.</p>
                </div>
                
                <div class="buttons">
                    <button id="back-to-menu-btn-2" class="btn btn-primary">
                        <i class="fas fa-home"></i> Main Menu
                    </button>
                </div>
            </div>
        </div>

        <!-- Achievement Notification -->
        <div class="achievement-notification" id="achievement-notification">
            <div class="achievement-icon" id="achievement-icon">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="achievement-text" id="achievement-text">
                Achievement Unlocked!
            </div>
        </div>
    </div>

    <!-- Include the JavaScript file -->
    <script src="/FRONTEND/game/gamesflip.js"></script>
</body>
</html>