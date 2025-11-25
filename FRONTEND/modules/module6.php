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
$module_number = 6; // This is Module 6
$module_title = "Society and Its Meaning";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 6 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'b', 
        3 => 'b',
        4 => 'b',
        5 => 'b'
    ];
    
    // Calculate score
    $score = 0;
    foreach ($answers as $question_num => $user_answer) {
        if (isset($correct_answers[$question_num]) && $user_answer === $correct_answers[$question_num]) {
            $score++;
        }
    }
    
    $percentage_score = ($score / $total_questions) * 100;
    
    // Save to database - using module_id = 6 for Module 6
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
    <link rel="stylesheet" href="module6.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 6 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#overview" class="nav-link">Overview</a></li>
            <li><a href="#core-components" class="nav-link">Core Components</a></li>
            <li><a href="#key-ideas" class="nav-link">Key Ideas</a></li>
            <li><a href="#implications" class="nav-link">Daily Life Implications</a></li>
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
                <p class="subtitle">Understanding the structure and function of human societies</p>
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
            <p>Society is a group of individuals who interact and depend on each other for survival, development, and progress. This topic defines the concept and importance of society.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>👥</i>
                    <span>Human Interaction</span>
                </div>
                <div class="image-caption">Society is built on interactions and interdependence between individuals</div>
            </div>
            
            <p>The term "society" originates from the Latin word "societas," meaning companionship or fellowship. Society is made up of people who share common traditions, laws, and institutions. It provides a structure for cooperation, allowing individuals to meet their basic needs and achieve goals collectively.</p>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define society and its fundamental characteristics</li>
                    <li>Identify the core components that structure societies</li>
                    <li>Understand key sociological concepts about society</li>
                    <li>Recognize how society influences daily life</li>
                    <li>Appreciate the importance of society for human development</li>
                </ul>
            </div>
        </section>
        
        <!-- Overview Section -->
        <section id="overview" class="section">
            <h2>Overview</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌐</i>
                            <span>Structured Network</span>
                        </div>
                        <div class="image-caption">Society forms a structured network of relationships</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🏛️</i>
                            <span>Shared Institutions</span>
                        </div>
                        <div class="image-caption">Institutions provide framework for collective life</div>
                    </div>
                </div>
            </div>
            
            <p>Society refers to a structured network of individuals living together in a shared geographic or cultural space, bound by common institutions, norms, and practices. It provides the framework through which people interact, cooperate, and organize collective life.</p>
            
            <div class="key-points">
                <h3>Fundamental Characteristics</h3>
                <ul>
                    <li><strong>Shared territory:</strong> Members typically inhabit a common geographical area</li>
                    <li><strong>Interdependence:</strong> Individuals rely on each other for various needs</li>
                    <li><strong>Common culture:</strong> Shared beliefs, values, and practices</li>
                    <li><strong>Social structure:</strong> Organized patterns of relationships and roles</li>
                    <li><strong>Cooperation:</strong> Working together to achieve common goals</li>
                    <li><strong>Continuity:</strong> Societies persist beyond individual lifespans</li>
                </ul>
            </div>
        </section>
        
        <!-- Core Components Section -->
        <section id="core-components" class="section">
            <h2>Core Components</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🏗️</i>
                    <span>Building Blocks</span>
                </div>
                <div class="image-caption">Core components form the foundation of society</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Institutions</h3>
                    <p>Organized systems like family, education, religion, economy, government, and legal frameworks that shape behavior and expectations. Institutions provide stability and predictability in social life.</p>
                    <p><strong>Examples:</strong> Educational systems, family structures, economic markets, political systems</p>
                </div>
                
                <div class="definition">
                    <h3>Social Structure</h3>
                    <p>The enduring patterns of relationships and roles that organize society, including statuses, roles, groups, and organizations. These structures influence opportunities, constraints, and social interactions.</p>
                    <p><strong>Examples:</strong> Class systems, occupational hierarchies, family relationships</p>
                </div>
                
                <div class="definition">
                    <h3>Culture and Norms</h3>
                    <p>Shared beliefs, values, symbols, and practices that give meaning to actions and guide what is considered acceptable or deviant. Culture provides the "software" that runs society.</p>
                    <p><strong>Examples:</strong> Language, traditions, moral codes, artistic expressions</p>
                </div>
            </div>
        </section>
        
        <!-- Key Ideas Section -->
        <section id="key-ideas" class="section">
            <h2>Key Ideas</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔄</i>
                            <span>Interdependence</span>
                        </div>
                        <div class="image-caption">Society functions through interconnected relationships</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>📊</i>
                            <span>Social Stratification</span>
                        </div>
                        <div class="image-caption">Societies organize people into hierarchical layers</div>
                    </div>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Interdependence</h3>
                    <p>Individuals and institutions mutually shape one another; changes in one part of society ripple through the entire system. This interconnectedness means that social phenomena cannot be understood in isolation.</p>
                    <p><strong>Example:</strong> Economic changes affect family structures, which in turn influence educational outcomes</p>
                </div>
                
                <div class="definition">
                    <h3>Social Stratification</h3>
                    <p>Societies organize people into hierarchical layers (e.g., class, race, gender) that affect access to resources and life chances. Understanding these patterns helps explain inequality and mobility.</p>
                    <p><strong>Example:</strong> Income inequality, educational disparities, occupational segregation</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Change and Continuity</h3>
                <ul>
                    <li><strong>Evolution:</strong> Societies evolve over time due to technology, economic shifts, norms, and policy changes</li>
                    <li><strong>Persistence:</strong> Many structural features (like institutions) persist across generations</li>
                    <li><strong>Adaptation:</strong> Societies adapt to new challenges and opportunities</li>
                    <li><strong>Transformation:</strong> Major social changes can transform fundamental aspects of society</li>
                    <li><strong>Tradition:</strong> Cultural traditions provide continuity amidst change</li>
                </ul>
            </div>
        </section>
        
        <!-- Implications Section -->
        <section id="implications" class="section">
            <h2>Implications for Daily Life</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📝</i>
                    <span>Life Choices</span>
                </div>
                <div class="image-caption">Society shapes our choices and opportunities</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Social Influence</h3>
                    <p>Social roles and expectations influence education, career choices, family dynamics, and civic participation. Recognizing the social nature of these patterns can foster more inclusive and adaptable policies and practices.</p>
                    <p><strong>Examples:</strong> Gender roles in career choices, educational tracking, marriage patterns</p>
                </div>
                
                <div class="definition">
                    <h3>Research and Policy</h3>
                    <p>Data and research rely on analyzing social structures to identify trends, disparities, and pathways for improvement in health, justice, and opportunity. Understanding society helps create effective public policies.</p>
                    <p><strong>Examples:</strong> Poverty research, health disparities studies, educational policy analysis</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Practical Applications</h3>
                <ul>
                    <li><strong>Policy development:</strong> Understanding social patterns helps create effective public policies</li>
                    <li><strong>Social services:</strong> Recognizing societal influences improves service delivery</li>
                    <li><strong>Education:</strong> Understanding social context enhances educational approaches</li>
                    <li><strong>Business:</strong> Social awareness improves market understanding and organizational effectiveness</li>
                    <li><strong>Personal development:</strong> Social awareness enhances personal decision-making and relationships</li>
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
            
            <form id="quiz-form" method="POST" action="module6.php">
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
                    <div class="question-text">What is one primary function of social institutions (e.g., family, education, religion)?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) To entertain citizens
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) To organize and regulate behavior and provide social order
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) To eliminate cultural diversity
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) To maximize personal wealth only
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which concept describes the ongoing and dynamic patterns of relationships and roles in a community?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Individual psychology
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Social structure
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Genetic makeup
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Market economics
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Which factor most influences how societies change over time?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Random luck with no underlying causes
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Technology, economic shifts, policies, and cultural norms
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) The weather alone
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) Unchanging traditions
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Why is understanding society important for public policy?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) It is not relevant to policy
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) It helps identify social needs, inequalities, and opportunities for improvement
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) It only concerns historians
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) It ensures laws never change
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
            <p>Congratulations on completing Module 6: Society and Its Meaning.</p>
            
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
                    <li>Society is a structured network of individuals sharing territory and institutions</li>
                    <li>Core components include institutions, social structure, and culture</li>
                    <li>Societies are characterized by interdependence and social stratification</li>
                    <li>Societies evolve through technological, economic, and cultural changes</li>
                    <li>Understanding society is crucial for effective policy and personal awareness</li>
                    <li>Social structures profoundly influence individual opportunities and life outcomes</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module7.php'">Next Module</button>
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
            3: 'b',
            4: 'b',
            5: 'b'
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
                2: "b) To organize and regulate behavior and provide social order",
                3: "b) Social structure",
                4: "b) Technology, economic shifts, policies, and cultural norms",
                5: "b) It helps identify social needs, inequalities, and opportunities for improvement"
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