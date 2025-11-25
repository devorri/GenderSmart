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
$module_number = 3; // This is Module 3
$module_title = "Gender Roles";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 3 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'c', 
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
    
    // Save to database - using module_id = 3 for Module 3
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
    <link rel="stylesheet" href="module3.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 3 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#what-they-are" class="nav-link">What They Are</a></li>
            <li><a href="#development" class="nav-link">How They Develop</a></li>
            <li><a href="#common-features" class="nav-link">Common Features</a></li>
            <li><a href="#impacts" class="nav-link">Impacts & Critiques</a></li>
            <li><a href="#why-it-matters" class="nav-link">Why It Matters</a></li>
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
                <p class="subtitle">Understanding how society shapes expectations and behaviors for men and women</p>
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
            <p>Gender roles describe the set of expectations and behaviors that society considers appropriate for men and women. These roles shape how individuals interact within their families, workplaces, and communities.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>👥</i>
                    <span>Social Expectations</span>
                </div>
                <div class="image-caption">Visual representation of how gender roles shape social interactions</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define gender roles and their societal functions</li>
                    <li>Understand how gender roles develop through socialization</li>
                    <li>Identify common features of gender roles across cultures</li>
                    <li>Analyze the impacts of gender roles on opportunities</li>
                    <li>Explore critiques and evolving perspectives on gender roles</li>
                </ul>
            </div>
        </section>
        
        <!-- What They Are Section -->
        <section id="what-they-are" class="section">
            <h2>What Gender Roles Are</h2>
            <p>Gender roles are the social and cultural expectations about how people should think, feel, and behave based on their perceived or assigned gender. They go beyond biology and vary across societies and historical periods.</p>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌍</i>
                            <span>Cultural Variation</span>
                        </div>
                        <div class="image-caption">Gender roles differ across cultures and time periods</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>⚖️</i>
                            <span>Social Expectations</span>
                        </div>
                        <div class="image-caption">Societal norms shape behavior and identity</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Key Characteristics</h3>
                <ul>
                    <li><strong>Socially constructed:</strong> Not based on biological necessity but on cultural beliefs</li>
                    <li><strong>Culturally specific:</strong> Vary significantly across different societies</li>
                    <li><strong>Historically changing:</strong> Evolve over time as societies change</li>
                    <li><strong>Enforced through norms:</strong> Maintained through social approval and disapproval</li>
                </ul>
            </div>
        </section>
        
        <!-- Development Section -->
        <section id="development" class="section">
            <h2>How Gender Roles Develop</h2>
            <p>They arise through socialization processes involving family, peers, schools, media, religion, and workplaces. From early childhood, individuals receive cues about what is considered appropriate for their gender, shaping preferences, duties, and aspirations.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>👶</i>
                    <span>Socialization Process</span>
                </div>
                <div class="image-caption">Gender socialization begins in early childhood</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Family Influence</h3>
                    <p>Parents and caregivers often reinforce gender roles through toy selection, clothing choices, and expectations about behavior from a very young age.</p>
                </div>
                
                <div class="definition">
                    <h3>Media & Culture</h3>
                    <p>Television, movies, advertising, and social media consistently portray and reinforce specific gender stereotypes and expectations.</p>
                </div>
                
                <div class="definition">
                    <h3>Education & Peers</h3>
                    <p>Schools and peer groups create environments where certain behaviors are rewarded or discouraged based on gender norms.</p>
                </div>
            </div>
        </section>
        
        <!-- Common Features Section -->
        <section id="common-features" class="section">
            <h2>Common Features of Gender Roles</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📊</i>
                    <span>Patterns Across Societies</span>
                </div>
                <div class="image-caption">Common patterns in gender role expectations</div>
            </div>
            
            <div class="key-points">
                <h3>Typical Assignments</h3>
                <ul>
                    <li><strong>Occupational roles:</strong> Often assign specific tasks, occupations, and behaviors to men and women (e.g., caregiving vs. breadwinning)</li>
                    <li><strong>Emotional expression:</strong> Different expectations for emotional expressiveness (e.g., women encouraged to be nurturing, men to be stoic)</li>
                    <li><strong>Domestic responsibilities:</strong> Traditional division of household labor and childcare</li>
                    <li><strong>Leadership styles:</strong> Different expectations for assertiveness, communication, and decision-making</li>
                </ul>
            </div>
            
            <div class="key-points">
                <h3>Flexibility and Change</h3>
                <ul>
                    <li><strong>Not universal or fixed:</strong> They adapt as cultures, economies, and policies change</li>
                    <li><strong>Increasing diversity:</strong> More diverse representations of gender roles exist in some societies today</li>
                    <li><strong>Progress toward equality:</strong> Reflecting shifts toward equality and inclusion in many parts of the world</li>
                </ul>
            </div>
        </section>
        
        <!-- Impacts Section -->
        <section id="impacts" class="section">
            <h2>Impacts and Critiques</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🚧</i>
                            <span>Barriers to Equality</span>
                        </div>
                        <div class="image-caption">Traditional roles can create barriers</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔄</i>
                            <span>Flexibility & Change</span>
                        </div>
                        <div class="image-caption">Movements toward more flexible roles</div>
                    </div>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Influence on Opportunities</h3>
                    <p>Traditional gender roles can shape education choices, career paths, and work-life balance, sometimes creating barriers to equality. They can limit individual potential and reinforce systemic inequalities.</p>
                </div>
                
                <div class="definition">
                    <h3>Flexibility and Convergence</h3>
                    <p>Many scholars and policymakers advocate for more flexible, non-binary understandings of gender roles to accommodate diverse identities and reduce discrimination. This approach recognizes individual differences beyond gender stereotypes.</p>
                </div>
            </div>
        </section>
        
        <!-- Why It Matters Section -->
        <section id="why-it-matters" class="section">
            <h2>Why Understanding Gender Roles Matters</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>💡</i>
                    <span>Practical Importance</span>
                </div>
                <div class="image-caption">Understanding gender roles has real-world applications</div>
            </div>
            
            <div class="key-points">
                <h3>Practical Applications</h3>
                <ul>
                    <li><strong>Explains social patterns:</strong> Helps explain patterns in labor markets, family dynamics, and social expectations</li>
                    <li><strong>Informs policy:</strong> Essential for developing effective policies promoting gender equality</li>
                    <li><strong>Supports wellbeing:</strong> Critical for promoting health and well-being across communities</li>
                    <li><strong>Enhances relationships:</strong> Understanding gender roles can improve communication and relationships</li>
                    <li><strong>Fosters inclusion:</strong> Helps create more inclusive environments in workplaces and communities</li>
                </ul>
            </div>
            
            <p>By understanding how gender roles function in society, we can work toward creating more equitable systems that allow all individuals to reach their full potential regardless of gender.</p>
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
            
            <form id="quiz-form" method="POST" action="module3.php">
                <div class="question" id="question1">
                    <div class="question-text">Which of the following best defines a gender role?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) A biological difference between sexes
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) Social and cultural expectations about behavior and activities
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) A person's sexual orientation
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) A legal status
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">Gender roles are:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) Exactly the same across all cultures
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) Fixed and unchanging over time
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) Socially constructed and can vary by culture and era
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) Determined solely by genetics
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which statement reflects a shift in many societies regarding gender roles?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Women are excluded from leadership positions
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Men and women are increasingly encouraged to pursue a wider range of careers
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Gender roles must strictly follow traditional lines
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Education is less important for all genders
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Traditional gender roles often associate which pair with typical occupations?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Men with caregiving; women with leadership
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Men with breadwinning; women with caregiving
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) Women with STEM; men with nursing
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) Gender roles do not influence occupations
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">An effective approach to understanding gender roles emphasizes:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) Rigidly enforcing stereotypes
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) Recognizing diversity and supporting choices beyond traditional expectations
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) Ignoring cultural context
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) Assuming all individuals will conform to one role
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
            <p>Congratulations on completing Module 3: Gender Roles.</p>
            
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
                    <li>Gender roles are socially constructed expectations that vary across cultures</li>
                    <li>They develop through socialization processes from childhood</li>
                    <li>Traditional roles often assign specific occupations and behaviors</li>
                    <li>Gender roles impact opportunities and can create barriers to equality</li>
                    <li>Understanding gender roles is essential for promoting equality and inclusion</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module4.php'">Next Module</button>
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
            2: 'c',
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
                1: "b) Social and cultural expectations about behavior and activities",
                2: "c) Socially constructed and can vary by culture and era",
                3: "b) Men and women are increasingly encouraged to pursue a wider range of careers",
                4: "b) Men with breadwinning; women with caregiving",
                5: "b) Recognizing diversity and supporting choices beyond traditional expectations"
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