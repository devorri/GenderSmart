<?php
session_start();

// DB credentials
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gendersmart_db";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if student is logged in
$student_id = $_SESSION['student_id'] ?? null;
$student_name = $_SESSION['student_name'] ?? 'Student';

// Module configuration (hardcoded since modules don't change)
$module_number = 8; // This is Module 8
$module_title = "Nature and Types of Society";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 8 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'b', 
        3 => 'c',
        4 => 'b',
        5 => 'a'
    ];
    
    // Calculate score
    $score = 0;
    foreach ($answers as $question_num => $user_answer) {
        if (isset($correct_answers[$question_num]) && $user_answer === $correct_answers[$question_num]) {
            $score++;
        }
    }
    
    $percentage_score = ($score / $total_questions) * 100;
    
    // Save to database - using module_id = 8 for Module 8
    $stmt = $conn->prepare("INSERT INTO student_module_access (student_id, module_id, quiz_score, quiz_attempts, completion_status, last_accessed) 
                           VALUES (?, ?, ?, 1, 'completed', NOW()) 
                           ON DUPLICATE KEY UPDATE 
                           quiz_score = GREATEST(quiz_score, ?), 
                           quiz_attempts = quiz_attempts + 1,
                           completion_status = 'completed',
                           last_accessed = NOW()");
    $stmt->bind_param("iidd", $student_id, $module_number, $percentage_score, $percentage_score);
    
    if ($stmt->execute()) {
        $quiz_submitted = true;
        $final_score = $score;
        $final_percentage = $percentage_score;
    } else {
        $quiz_error = "Error saving quiz results: " . $conn->error;
    }
    $stmt->close();
}

// Get student's previous score for this module
$previous_score = null;
$quiz_attempts = 0;
if ($student_id) {
    $stmt = $conn->prepare("SELECT quiz_score, quiz_attempts FROM student_module_access WHERE student_id = ? AND module_id = ?");
    $stmt->bind_param("ii", $student_id, $module_number);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $previous_data = $result->fetch_assoc();
        $previous_score = $previous_data['quiz_score'];
        $quiz_attempts = $previous_data['quiz_attempts'];
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Module <?php echo $module_number; ?>: <?php echo $module_title; ?></title>
    <link rel="stylesheet" href="module8.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#society-meaning" class="nav-link">What Society Means</a></li>
            <li><a href="#categorization" class="nav-link">Categorizing Societies</a></li>
            <li><a href="#lenski-framework" class="nav-link">Lenski's Framework</a></li>
            <li><a href="#dimensions" class="nav-link">Other Dimensions</a></li>
            <li><a href="#importance" class="nav-link">Why It Matters</a></li>
            <li><a href="#video" class="nav-link">Video Lesson</a></li>
            <li><a href="#quiz" class="nav-link">Knowledge Check</a></li>
            <li><a href="#completion" class="nav-link">Completion</a></li>
        </ul>
    </nav>

    <!-- Overlay -->
    <div class="overlay" id="overlay"></div>

    <!-- Hamburger Menu -->
    <button class="hamburger-menu" id="hamburger-menu">
        <div class="hamburger-line"></div>
        <div class="hamburger-line"></div>
        <div class="hamburger-line"></div>
    </button>

    <!-- Main Content -->
    <div class="container" id="container">
        <header>
            <div class="header-bg"></div>
            <div class="header-content">
                <h1>Module <?php echo $module_number; ?>: <?php echo $module_title; ?></h1>
                <p class="subtitle">Understanding the basic characteristics of societies and their development through history</p>
                <?php if ($student_id && $previous_score): ?>
                    <div class="previous-score">
                        Your best score: <?php echo number_format($previous_score, 1); ?>% 
                        (Attempts: <?php echo $quiz_attempts; ?>)
                    </div>
                <?php endif; ?>
            </div>
        </header>
        
        <!-- Introduction Section -->
        <section id="introduction" class="section">
            <h2>Introduction</h2>
            <p>This module explores the fundamental nature of societies and how they have evolved throughout human history. Understanding different types of societies helps us comprehend the diverse ways humans organize themselves and interact with their environment.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🏛️</i>
                    <span>Social Organization</span>
                </div>
                <div class="image-caption">Visual representation of how societies organize collective life</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define society and understand its basic characteristics</li>
                    <li>Identify and differentiate between major types of societies</li>
                    <li>Understand Lenski's framework for categorizing societies</li>
                    <li>Recognize how social institutions shape society</li>
                    <li>Analyze how societies change over time</li>
                </ul>
            </div>
        </section>
        
        <!-- What Society Means Section -->
        <section id="society-meaning" class="section">
            <h2>What "Society" Means</h2>
            <p>Society is a structured community of people who share a common culture, institutions, and practices, and who interact within a defined geographic or social space. It provides the framework for organizing daily life, relationships, and collective activities.</p>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>👥</i>
                            <span>Structured Relationships</span>
                        </div>
                        <div class="image-caption">Organized relationships and interactions</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌍</i>
                            <span>Shared Culture</span>
                        </div>
                        <div class="image-caption">Common values, norms, and practices</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Core Characteristics of Society</h3>
                <ul>
                    <li><strong>Shared territory:</strong> Members typically inhabit a common geographical area</li>
                    <li><strong>Social structure:</strong> Organized patterns of relationships and social institutions</li>
                    <li><strong>Culture:</strong> Shared beliefs, values, norms, and symbols</li>
                    <li><strong>Cooperation:</strong> Collective action to meet common needs and goals</li>
                    <li><strong>Continuity:</strong> Society persists beyond individual lifespans</li>
                </ul>
            </div>
        </section>
        
        <!-- Categorizing Societies Section -->
        <section id="categorization" class="section">
            <h2>Major Ways to Categorize Societies</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📊</i>
                    <span>Classification Frameworks</span>
                </div>
                <div class="image-caption">Different frameworks for understanding societal types</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Preindustrial Societies</h3>
                    <p>Rely on agriculture, hunting, gathering, pastoralism, or horticulture; economies are typically localized with limited technology.</p>
                    <p>These societies are characterized by small-scale production, close-knit communities, and traditional social structures.</p>
                </div>
                
                <div class="definition">
                    <h3>Industrial Societies</h3>
                    <p>Characterized by mechanization, mass production, urbanization, and complex institutions; economies rely on large-scale industry and formal organizations.</p>
                    <p>These societies emerged with the Industrial Revolution and feature specialized division of labor and bureaucratic organization.</p>
                </div>
                
                <div class="definition">
                    <h3>Post-industrial Societies</h3>
                    <p>Emphasize services, information, and knowledge work; digital technologies play a central role in economy and culture.</p>
                    <p>These societies prioritize information processing over material goods production and feature a highly educated workforce.</p>
                </div>
            </div>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌾</i>
                            <span>Agriculture-based</span>
                        </div>
                        <div class="image-caption">Agriculture-based, small-scale production</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🏭</i>
                            <span>Mechanization</span>
                        </div>
                        <div class="image-caption">Mechanization and mass production</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>💻</i>
                            <span>Information-based</span>
                        </div>
                        <div class="image-caption">Information and service-based</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Lenski's Framework Section -->
        <section id="lenski-framework" class="section">
            <h2>Lenski's Framework</h2>
            <p>Sociologist Gerhard Lenski developed a framework that categorizes societies based on their technological sophistication and how they harness energy from the environment.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔧</i>
                    <span>Technological Development</span>
                </div>
                <div class="image-caption">How tools and production methods shape societies</div>
            </div>
            
            <div class="key-points">
                <h3>Key Principles of Lenski's Framework</h3>
                <ul>
                    <li><strong>Technological level as a key differentiator:</strong> Tools and production methods shape economic systems and social organization.</li>
                    <li><strong>Economic structure matters:</strong> The way goods and services are produced and distributed deeply influences social roles, class structure, and everyday life.</li>
                    <li><strong>Information and technology:</strong> Postindustrial societies are characterized by their reliance on information technologies and knowledge-based work.</li>
                    <li><strong>Social complexity:</strong> As technology advances, societies become more complex with greater specialization and differentiation.</li>
                </ul>
            </div>
        </section>
        
        <!-- Other Dimensions Section -->
        <section id="dimensions" class="section">
            <h2>Other Notable Dimensions</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📐</i>
                    <span>Multiple Dimensions</span>
                </div>
                <div class="image-caption">Multiple dimensions for understanding societal organization</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Social Institutions</h3>
                    <p>Family, education, religion, government, economy, and media organize behavior and life chances within a society.</p>
                    <p>These institutions provide the structural framework that guides individual behavior and maintains social order.</p>
                </div>
                
                <div class="definition">
                    <h3>Culture and Norms</h3>
                    <p>Shared beliefs, values, symbols, and practices guide behavior and create social cohesion as well as potential tensions.</p>
                    <p>Culture provides the symbolic framework through which members interpret their world and their place within it.</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Change Over Time</h3>
                <p>Societies evolve due to technology, economic shifts, political reforms, and cultural transformations; some features persist while others change.</p>
                <ul>
                    <li><strong>Technological innovation:</strong> New tools and methods transform production and social organization</li>
                    <li><strong>Cultural diffusion:</strong> Contact between societies leads to exchange of ideas and practices</li>
                    <li><strong>Social movements:</strong> Collective action can drive significant societal change</li>
                    <li><strong>Environmental factors:</strong> Resource availability and environmental conditions shape societal development</li>
                </ul>
            </div>
        </section>
        
        <!-- Importance Section -->
        <section id="importance" class="section">
            <h2>Why It Matters</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔍</i>
                    <span>Societal Analysis</span>
                </div>
                <div class="image-caption">Understanding societies helps explain social phenomena</div>
            </div>
            
            <div class="key-points">
                <h3>Practical Applications</h3>
                <ul>
                    <li><strong>Understanding differences:</strong> Analyzing societal types helps explain variations in wealth, health, education, political participation, and everyday behavior across places and times.</li>
                    <li><strong>Informing policy:</strong> Knowledge of societal structures and dynamics informs effective policy design and implementation.</li>
                    <li><strong>Social movements:</strong> Understanding how societies function and change helps social movements develop strategies to improve well-being and justice.</li>
                    <li><strong>Global perspective:</strong> Recognizing different societal types fosters cross-cultural understanding in an increasingly interconnected world.</li>
                </ul>
            </div>
            
            <div class="summary">
                <h3>Summary</h3>
                <p>Societies are dynamic, organized groups of people with shared goals and mutual interaction. The main types of societies include:</p>
                <ul>
                    <li><strong>Pre-Industrial Societies</strong> – rely on agriculture, hunting, and herding</li>
                    <li><strong>Industrial Societies</strong> – use machinery and mass production</li>
                    <li><strong>Post-Industrial Societies</strong> – focus on information, technology, and services</li>
                </ul>
                <p>Each type of society reflects the level of advancement and the relationship between people and their environment.</p>
            </div>
        </section>

        <!-- Video Section -->
        <section id="video" class="section">
            <h2>Video Lesson</h2>
            <p>Watch this comprehensive video explanation to deepen your understanding of different types of societies:</p>
            
            <div class="video-container">
                <div class="video-placeholder">
                    <i>🎥</i>
                    <span>Types of Societies Video</span>
                    <div style="margin-top: 15px; font-size: 0.9rem; opacity: 0.8;">
                        Video placeholder - Replace with actual video embed
                    </div>
                </div>
                <div class="image-caption">
                    Understanding the evolution and classification of human societies
                </div>
            </div>
            
            <div class="key-points">
                <h3>Video Key Takeaways</h3>
                <ul>
                    <li>Historical development of societies from hunter-gatherer to post-industrial</li>
                    <li>Key characteristics that differentiate societal types</li>
                    <li>How technology shapes social organization and culture</li>
                    <li>Contemporary examples of different societal types</li>
                    <li>Future trends in societal development</li>
                </ul>
            </div>
        </section>
        
        <!-- Quiz Section -->
        <section id="quiz" class="quiz-container">
            <div class="quiz-header">
                <h2>Knowledge Check</h2>
                <div>Question <span id="current-question">1</span> of <?php echo $total_questions; ?></div>
            </div>
            
            <?php if (isset($quiz_submitted) && $quiz_submitted): ?>
                <div class="quiz-results">
                    <h3>Quiz Submitted Successfully!</h3>
                    <div class="score-display">
                        Your Score: <?php echo $final_score; ?>/<?php echo $total_questions; ?> (<?php echo number_format($final_percentage, 1); ?>%)
                    </div>
                    <?php if ($previous_score && $final_percentage > $previous_score): ?>
                        <div class="improvement">🎉 New high score! 🎉</div>
                    <?php endif; ?>
                    <div class="quiz-actions">
                        <button onclick="restartQuiz()" class="secondary-btn">Retake Quiz</button>
                        <button onclick="scrollToSection('completion')">Continue to Completion</button>
                    </div>
                </div>
            <?php elseif (isset($quiz_error)): ?>
                <div class="quiz-error">
                    <?php echo $quiz_error; ?>
                </div>
            <?php endif; ?>
            
            <form id="quiz-form" method="POST" action="module8.php">
                <div class="question" id="question1">
                    <div class="question-text">Which statement best defines a society?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) A single family living in isolation
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) A structured group of people sharing a territory and institutions
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) A collection of random individuals with no shared norms
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) A government department
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">In sociology, which term describes the organized pattern of relationships and roles within a group?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) Culture
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) Social structure
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) Individual deviance
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) Personal identity
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which type of society is typically characterized by agriculture, small-scale family production, and limited technology?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Industrial society
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Post-industrial society
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Preindustrial society
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Information society
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Which sphere commonly covers laws, governance, and public policy?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Family
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Government/Politics
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) Religion
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) Education
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">What is a key difference between equality and equity in social policy?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) Equality means giving identical resources to everyone; equity means tailoring resources to needs to achieve similar outcomes
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) Equality and equity are the same
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) Equity requires ignoring historical disadvantages
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) Equality always produces perfect fairness
                        </label>
                    </div>
                    <div class="feedback" id="feedback5"></div>
                </div>
                
                <div class="quiz-navigation">
                    <button type="button" id="prev-btn" onclick="prevQuestion()" disabled>Previous Question</button>
                    <button type="button" id="next-btn" onclick="nextQuestion()">Next Question</button>
                    <button type="submit" name="submit_quiz" id="submit-btn" style="display: none;">Submit Quiz</button>
                </div>
            </form>
        </section>
        
        <!-- Completion Section -->
        <section id="completion" class="completion">
            <h2>Module Complete!</h2>
            <p>Congratulations on completing Module 8: Nature and Types of Society.</p>
            
            <?php if (isset($quiz_submitted) && $quiz_submitted): ?>
                <div class="score-display">
                    Your Final Score: <?php echo $final_score; ?>/<?php echo $total_questions; ?> (<?php echo number_format($final_percentage, 1); ?>%)
                </div>
                <?php if ($previous_score && $final_percentage > $previous_score): ?>
                    <div class="improvement">🎉 New high score! 🎉</div>
                <?php endif; ?>
            <?php endif; ?>
            
            <div class="image-container" style="max-width: 400px; margin: 30px auto;">
                <div class="image-placeholder">
                    <i>🎓</i>
                    <span>Module Complete!</span>
                </div>
            </div>
            
            <div class="summary">
                <h3>Key Takeaways</h3>
                <ul>
                    <li>Society is a structured community sharing culture, institutions, and territory</li>
                    <li>Societies can be categorized as preindustrial, industrial, or post-industrial</li>
                    <li>Lenski's framework emphasizes technology as a key differentiator between societies</li>
                    <li>Social institutions and culture shape how societies function</li>
                    <li>Understanding societal types helps explain differences in wealth, health, and opportunities</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module9.php'">Next Module</button>
            </div>
        </section>
    </div>

    <script>
        // DOM Elements
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');
        const hamburgerMenu = document.getElementById('hamburger-menu');
        const closeSidebar = document.getElementById('close-sidebar');
        const container = document.getElementById('container');
        const navLinks = document.querySelectorAll('.nav-link');

        // Quiz state
        let currentQuestion = 1;
        const totalQuestions = <?php echo $total_questions; ?>;
        const correctAnswers = {
            1: 'b',
            2: 'b',
            3: 'c',
            4: 'b',
            5: 'a'
        };

        // Toggle sidebar
        function toggleSidebar() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            container.classList.toggle('sidebar-open');
        }

        // Close sidebar
        function closeSidebarFunc() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            container.classList.remove('sidebar-open');
        }

        // Smooth scroll to section
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                closeSidebarFunc();
                window.scrollTo({
                    top: section.offsetTop - 20,
                    behavior: 'smooth'
                });
                
                navLinks.forEach(link => {
                    link.classList.remove('active');
                    if (link.getAttribute('href') === `#${sectionId}`) {
                        link.classList.add('active');
                    }
                });
            }
        }

        // Quiz functions
        function showQuestion(questionNumber) {
            document.querySelectorAll('.question').forEach(question => {
                question.style.display = 'none';
            });
            
            document.getElementById(`question${questionNumber}`).style.display = 'block';
            document.getElementById('current-question').textContent = questionNumber;
            
            // Update button states
            document.getElementById('prev-btn').disabled = (questionNumber === 1);
            
            if (questionNumber === totalQuestions) {
                document.getElementById('next-btn').style.display = 'none';
                document.getElementById('submit-btn').style.display = 'inline-block';
            } else {
                document.getElementById('next-btn').style.display = 'inline-block';
                document.getElementById('submit-btn').style.display = 'none';
            }
            
            currentQuestion = questionNumber;
        }

        function selectOption(optionElement, questionNum) {
            // Clear previous selections for this question
            const options = optionElement.parentElement.parentElement.querySelectorAll('.option');
            options.forEach(opt => {
                opt.classList.remove('selected', 'correct', 'incorrect');
            });
            
            // Mark selected option
            optionElement.parentElement.classList.add('selected');
            
            // Check if answer is correct
            const isCorrect = (optionElement.value === correctAnswers[questionNum]);
            
            // Show feedback
            const feedbackElement = document.getElementById(`feedback${questionNum}`);
            feedbackElement.textContent = isCorrect ? 
                "✓ Correct! Well done." : 
                "✗ Incorrect. The right answer is: " + getCorrectAnswerText(questionNum);
            feedbackElement.className = isCorrect ? 'feedback correct' : 'feedback incorrect';
            
            // Mark correct and incorrect options
            options.forEach(opt => {
                const input = opt.querySelector('input');
                if (input.value === correctAnswers[questionNum]) {
                    opt.classList.add('correct');
                } else if (input === optionElement && !isCorrect) {
                    opt.classList.add('incorrect');
                }
            });
        }

        function getCorrectAnswerText(questionNumber) {
            const questions = {
                1: "b) A structured group of people sharing a territory and institutions",
                2: "b) Social structure",
                3: "c) Preindustrial society",
                4: "b) Government/Politics",
                5: "a) Equality means giving identical resources to everyone; equity means tailoring resources to needs to achieve similar outcomes"
            };
            return questions[questionNumber];
        }

        function nextQuestion() {
            if (currentQuestion < totalQuestions) {
                showQuestion(currentQuestion + 1);
            }
        }

        function prevQuestion() {
            if (currentQuestion > 1) {
                showQuestion(currentQuestion - 1);
            }
        }

        function restartQuiz() {
            // Reset form and show first question
            document.getElementById('quiz-form').reset();
            showQuestion(1);
            
            // Clear feedback
            for (let i = 1; i <= totalQuestions; i++) {
                document.getElementById(`feedback${i}`).className = 'feedback';
                document.getElementById(`feedback${i}`).textContent = '';
                
                const options = document.getElementById(`question${i}`).querySelectorAll('.option');
                options.forEach(opt => {
                    opt.classList.remove('selected', 'correct', 'incorrect');
                });
            }
            
            // Hide results and show form
            document.querySelector('.quiz-results').style.display = 'none';
            document.getElementById('quiz-form').style.display = 'block';
        }

        function restartModule() {
            restartQuiz();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Event Listeners
        hamburgerMenu.addEventListener('click', toggleSidebar);
        closeSidebar.addEventListener('click', closeSidebarFunc);
        overlay.addEventListener('click', closeSidebarFunc);

        // Add click events to nav links
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const sectionId = link.getAttribute('href').substring(1);
                scrollToSection(sectionId);
            });
        });

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            showQuestion(1);
            
            // Add visible class to header after a short delay
            setTimeout(() => {
                document.querySelector('header').classList.add('visible');
            }, 300);

            // Intersection Observer for section animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                        
                        // Update active nav link
                        const id = entry.target.getAttribute('id');
                        navLinks.forEach(link => {
                            link.classList.remove('active');
                            if (link.getAttribute('href') === `#${id}`) {
                                link.classList.add('active');
                            }
                        });
                    }
                });
            }, observerOptions);

            // Observe sections
            document.querySelectorAll('.section, .quiz-container, .completion').forEach(section => {
                observer.observe(section);
            });
        });
    </script>
</body>
</html>