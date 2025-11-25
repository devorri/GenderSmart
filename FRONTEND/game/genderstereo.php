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
    <title>Gender Stereotypes Challenge</title>
    <link rel="stylesheet" href="/FRONTEND/css/genderstereo.css">
</head>
<body>
    <!-- Add student info in a hidden field -->
    <div id="student-data" 
         data-student-id="<?php echo $student_id; ?>" 
         data-student-name="<?php echo htmlspecialchars($student_name); ?>" 
         data-student-number="<?php echo htmlspecialchars($student_number); ?>">
    </div>
    
    <div class="container">
        <div id="start-screen" class="game-screen">
            <img src="/image/12.png" alt="Gender Awareness" class="header-image">
            <h1>Gender Stereotypes Challenge</h1>
            <p class="subtitle">How well do you recognize common gender stereotypes? Test your knowledge!</p>
            
            <div class="welcome-intro">
                <h2>Welcome to the Challenge!</h2>
                <p>You'll be presented with various statements and stereotypes. Your task is to quickly identify which gender category they're most commonly associated with.</p>
                <div class="highlight-box">
                    <p><strong>Note:</strong> This game presents stereotypes for educational purposes and does not endorse them.</p>
                </div>
            </div>
            
            <div class="info-buttons">
                <button class="info-btn" id="why-matters-btn">
                    <div class="icon">🎯</div>
                    <div>Why This Matters</div>
                </button>
                <button class="info-btn" id="what-learn-btn">
                    <div class="icon">💡</div>
                    <div>What You'll Learn</div>
                </button>
                <button class="info-btn" id="purpose-btn">
                    <div class="icon">🎯</div>
                    <div>Purpose of the Game</div>
                </button>
                <button class="info-btn" id="mechanics-btn">
                    <div class="icon">🎮</div>
                    <div>Game Mechanics</div>
                </button>
            </div>
            
            <button id="start-btn" class="btn">Start Game</button>
        </div>
        
        <div id="game-screen" class="game-screen">
            <div class="game-header">
                <div class="score-container">
                    <div>Score</div>
                    <div class="score">0</div>
                </div>
                <div class="timer-container">
                    <div>Time Left</div>
                    <div class="timer">180</div>
                </div>
                <div class="intensity-container">
                    <div>Intensity</div>
                    <div class="intensity-level">Easy</div>
                    <div class="intensity-indicator">
                        <div class="intensity-dot active" data-level="1"></div>
                        <div class="intensity-dot" data-level="2"></div>
                        <div class="intensity-dot" data-level="3"></div>
                        <div class="intensity-dot" data-level="4"></div>
                        <div class="intensity-dot" data-level="5"></div>
                    </div>
                </div>
            </div>
            
            <div class="streak-container">
                <div>Current Streak</div>
                <div class="streak">0</div>
            </div>
            
            <div class="statement-container">
                <div id="statement">Loading statement...</div>
            </div>
            
            <div class="options-container">
                <div class="option" data-value="male">Male</div>
                <div class="option" data-value="female">Female</div>
                <div class="option" data-value="neutral">Neutral / Both</div>
            </div>
            
            <div class="feedback" id="feedback"></div>
            
            <div class="progress-bar">
                <div class="progress" id="progress"></div>
            </div>
            
            <div class="game-controls">
                <button id="end-btn" class="btn">End Game</button>
            </div>
        </div>
        
        <div id="game-over-screen" class="game-screen">
            <h2>Game Over!</h2>
            <p>Thanks for playing the Gender Stereotypes Challenge!</p>
            <div class="game-stats">
                <div class="stat">
                    <div class="stat-value" id="final-score">0</div>
                    <div class="stat-label">Final Score</div>
                </div>
                <div class="stat">
                    <div class="stat-value" id="questions-answered">0</div>
                    <div class="stat-label">Questions Answered</div>
                </div>
                <div class="stat">
                    <div class="stat-value" id="accuracy">0%</div>
                    <div class="stat-label">Accuracy</div>
                </div>
            </div>
            <button id="restart-btn" class="btn">Play Again</button>
        </div>
        
        <!-- New Thank You Screen -->
        <div id="thank-you-screen" class="game-screen">
            <div class="thank-you-content">
                <div class="thank-you-icon">🎉</div>
                <h1 class="thank-you-title">Thank You for Your Feedback!</h1>
                
                <div class="thank-you-message">
                    <p>Your feedback helps us improve the Gender Stereotypes Challenge and create better educational experiences for everyone.</p>
                    <p>Together, we're working towards a more aware and inclusive society.</p>
                </div>
                
                <div class="thank-you-stats">
                    <div class="thank-you-stat">
                        <div class="thank-you-stat-value" id="ty-final-score">0</div>
                        <div class="thank-you-stat-label">Final Score</div>
                    </div>
                    <div class="thank-you-stat">
                        <div class="thank-you-stat-value" id="ty-questions-answered">0</div>
                        <div class="thank-you-stat-label">Questions Answered</div>
                    </div>
                    <div class="thank-you-stat">
                        <div class="thank-you-stat-value" id="ty-accuracy">0%</div>
                        <div class="thank-you-stat-label">Accuracy</div>
                    </div>
                </div>
                
                <button id="ty-play-again" class="btn">Play Again</button>
                <button id="ty-main-menu" class="btn">Main Menu</button>
            </div>
        </div>
    </div>

    <!-- Info Modals -->
    <div id="why-matters-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Why This Matters</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Gender stereotypes are oversimplified ideas about how men and women should behave, think, and feel. These stereotypes can limit personal growth, career choices, and relationships.</p>
                
                <h3>The Impact of Gender Stereotypes</h3>
                <ul>
                    <li>Limit career choices and professional development</li>
                    <li>Affect mental health and self-esteem</li>
                    <li>Create barriers to authentic self-expression</li>
                    <li>Perpetuate inequality in relationships and society</li>
                    <li>Influence educational opportunities and outcomes</li>
                </ul>
                
                <h3>Why Awareness Matters</h3>
                <p>By becoming more aware of these stereotypes, we can challenge them and create a more inclusive society where everyone can express their authentic selves without judgment.</p>
                
                <p>This game helps you recognize these patterns in everyday situations, making you more conscious of how stereotypes influence our perceptions and decisions.</p>
            </div>
        </div>
    </div>

    <div id="what-learn-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">What You'll Learn</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Through this interactive experience, you'll discover how subtle and pervasive gender stereotypes can be in our language, expectations, and social interactions.</p>
                
                <h3>Key Learning Outcomes</h3>
                <ul>
                    <li>Recognize common gender stereotypes in everyday situations</li>
                    <li>Understand how stereotypes influence our perceptions and decisions</li>
                    <li>Develop critical thinking skills to challenge stereotypes</li>
                    <li>Gain awareness of your own biases and assumptions</li>
                    <li>Learn to identify stereotypes in media and popular culture</li>
                </ul>
                
                <h3>Areas of Focus</h3>
                <p>You'll gain insights into how these stereotypes affect different aspects of life including careers, relationships, hobbies, and emotional expression.</p>
                
                <p>The game is designed to be thought-provoking, encouraging reflection on your own beliefs and assumptions about gender roles in contemporary society.</p>
            </div>
        </div>
    </div>

    <div id="purpose-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Purpose of the Game</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>This game is designed to increase awareness of common gender stereotypes and encourage critical thinking about how we categorize behaviors by gender.</p>
                
                <h3>Primary Objectives</h3>
                <ul>
                    <li>Increase awareness of common gender stereotypes in our society</li>
                    <li>Encourage critical thinking about how we categorize behaviors by gender</li>
                    <li>Spark conversations about the impact of stereotypes on individuals</li>
                    <li>Help players recognize their own awareness of gender stereotypes</li>
                    <li>Promote reflection on how stereotypes influence our perceptions</li>
                </ul>
                
                <h3>Educational Value</h3>
                <p>By engaging with this game, players develop a deeper understanding of how gender stereotypes operate in everyday life and learn to identify them more effectively.</p>
                
                <p>The game provides a safe space to explore these concepts without judgment, allowing for personal growth and increased awareness.</p>
            </div>
        </div>
    </div>

    <div id="mechanics-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Game Mechanics</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <p>Understand how the game works to maximize your learning experience and score.</p>
                
                <h3>Game Rules</h3>
                <ul>
                    <li><strong>Time Limit:</strong> 3 minutes to answer as many statements as possible</li>
                    <li><strong>Scoring:</strong> 1 point for each correct answer</li>
                    <li><strong>Difficulty:</strong> Game gets harder as you progress (5 intensity levels)</li>
                    <li><strong>Categories:</strong> Choose between Male, Female, or Neutral/Both for each statement</li>
                    <li><strong>Streaks:</strong> Consecutive correct answers build your streak multiplier</li>
                    <li><strong>Automatic Progression:</strong> Game automatically advances after each answer</li>
                    <li><strong>No Repetition:</strong> Statements won't repeat until all have been shown</li>
                </ul>
                
                <h3>How to Play</h3>
                <p>Read each statement and select the gender category you think it's most commonly associated with. Answer quickly to maximize your score!</p>
                
                <div class="highlight-box">
                    <p><strong>Tip:</strong> The game becomes more challenging as you progress, with more subtle stereotypes and controversial statements.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tutorial Modal -->
    <div id="tutorial-modal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Game Tutorial</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <!-- Step 1: Welcome -->
                <div class="tutorial-step active" id="tutorial-step-1">
                    <div class="tutorial-icon">👋</div>
                    <div class="tutorial-content">
                        <h3>Welcome to the Gender Stereotypes Challenge!</h3>
                        <p>This tutorial will guide you through the game mechanics and help you understand how to play.</p>
                        <p>You'll learn how to identify common gender stereotypes and improve your awareness of how they influence our thinking.</p>
                    </div>
                </div>
                
                <!-- Step 2: Objective -->
                <div class="tutorial-step" id="tutorial-step-2">
                    <div class="tutorial-icon">🎯</div>
                    <div class="tutorial-content">
                        <h3>Game Objective</h3>
                        <p>Your goal is to identify which gender category (Male, Female, or Neutral/Both) each statement is most commonly associated with in our society.</p>
                        <div class="tutorial-example">
                            <p><strong>Example:</strong> "Enjoys fixing things around the house" is commonly associated with <strong>Male</strong>.</p>
                        </div>
                        <p>Remember, we're identifying stereotypes - not endorsing them!</p>
                    </div>
                </div>
                
                <!-- Step 3: Gameplay -->
                <div class="tutorial-step" id="tutorial-step-3">
                    <div class="tutorial-icon">🎮</div>
                    <div class="tutorial-content">
                        <h3>How to Play</h3>
                        <p>You'll have 3 minutes to answer as many statements as possible.</p>
                        <ul>
                            <li>Read each statement carefully</li>
                            <li>Select the category you think it's associated with</li>
                            <li>You'll get immediate feedback on your answer</li>
                            <li>The game automatically moves to the next question</li>
                        </ul>
                        <div class="tutorial-example">
                            <p><strong>Example:</strong> "Loves baking cupcakes" → Select <strong>Female</strong></p>
                        </div>
                    </div>
                </div>
                
                <!-- Step 4: Scoring -->
                <div class="tutorial-step" id="tutorial-step-4">
                    <div class="tutorial-icon">⭐</div>
                    <div class="tutorial-content">
                        <h3>Scoring System</h3>
                        <ul>
                            <li><strong>+1 point</strong> for each correct answer</li>
                            <li><strong>Streak bonus:</strong> Consecutive correct answers increase your streak</li>
                            <li><strong>Intensity levels:</strong> Game gets harder as you progress</li>
                        </ul>
                        <p>Your final score will determine your "stereotype awareness" level.</p>
                        <div class="highlight-box">
                            <p><strong>Tip:</strong> Answer quickly but accurately to maximize your score!</p>
                        </div>
                    </div>
                </div>
                
                <!-- Step 5: Ready to Play -->
                <div class="tutorial-step" id="tutorial-step-5">
                    <div class="tutorial-icon">🚀</div>
                    <div class="tutorial-content">
                        <h3>Ready to Play?</h3>
                        <p>You now know everything you need to start the Gender Stereotypes Challenge!</p>
                        <p>Remember, this game is about recognizing stereotypes - not endorsing them. The goal is to increase awareness and encourage critical thinking.</p>
                        <div class="highlight-box">
                            <p><strong>Important:</strong> This game presents stereotypes for educational purposes only.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Tutorial Navigation -->
                <div class="tutorial-dots">
                    <div class="tutorial-dot active" data-step="1"></div>
                    <div class="tutorial-dot" data-step="2"></div>
                    <div class="tutorial-dot" data-step="3"></div>
                    <div class="tutorial-dot" data-step="4"></div>
                    <div class="tutorial-dot" data-step="5"></div>
                </div>
                
                <div class="tutorial-navigation">
                    <button id="prev-tutorial" class="btn" disabled>Previous</button>
                    <button id="next-tutorial" class="btn">Next</button>
                    <button id="start-game-btn" class="btn" style="display: none;">Start Game</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Result Modal -->
    <div id="result-modal" class="modal">
        <div class="modal-content result-modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Your Results</h2>
                <button class="close-modal">&times;</button>
            </div>
            <div class="modal-body">
                <div class="result-icon" id="result-icon">🏆</div>
                <h2 class="result-title" id="result-title">Minimally Stereotypical</h2>
                <p class="result-description" id="result-description">You don't seem to adhere strongly to gender stereotypes.</p>
                
                <div class="game-stats">
                    <div class="stat">
                        <div class="stat-value" id="modal-final-score">0</div>
                        <div class="stat-label">Final Score</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value" id="modal-questions-answered">0</div>
                        <div class="stat-label">Questions Answered</div>
                    </div>
                    <div class="stat">
                        <div class="stat-value" id="modal-accuracy">0%</div>
                        <div class="stat-label">Accuracy</div>
                    </div>
                </div>
                
                <h3>Rate Your Experience</h3>
                <div class="star-rating">
                    <div class="star" data-rating="1">★</div>
                    <div class="star" data-rating="2">★</div>
                    <div class="star" data-rating="3">★</div>
                    <div class="star" data-rating="4">★</div>
                    <div class="star" data-rating="5">★</div>
                </div>
                
                <h3>What did you think of the game?</h3>
                <div class="feedback-types">
                    <button class="feedback-type" data-type="educational">Educational</button>
                    <button class="feedback-type" data-type="challenging">Challenging</button>
                    <button class="feedback-type" data-type="fun">Fun</button>
                    <button class="feedback-type" data-type="thought-provoking">Thought-Provoking</button>
                    <button class="feedback-type" data-type="eye-opening">Eye-Opening</button>
                </div>
                
                <button id="feedback-submit" class="feedback-submit">Submit Feedback</button>
            </div>
        </div>
    </div>

    <!-- Include the JavaScript file -->
    <script src="/FRONTEND/game/genderstereo.js"></script>
</body>
</html>