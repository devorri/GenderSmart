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
$module_number = 5; // This is Module 5
$module_title = "Gender Equality and Empowerment";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 5 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'b', 
        3 => 'a',
        4 => 'a',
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
    
    // Save to database - using module_id = 5 for Module 5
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
    <link rel="stylesheet" href="module5.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 5 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#key-ideas" class="nav-link">Key Ideas</a></li>
            <li><a href="#practical-implications" class="nav-link">Practical Implications</a></li>
            <li><a href="#examples" class="nav-link">Examples of Actions</a></li>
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
                <p class="subtitle">Ensuring equal opportunities and rights for all genders to foster social and national development</p>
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
            <p>Gender equality and empowerment aim to ensure that all individuals have equal opportunities and rights, regardless of gender. This topic explores why equality is vital for social and national development.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>⚖️</i>
                    <span>Equal Opportunities</span>
                </div>
                <div class="image-caption">Gender equality ensures fair treatment and opportunities for all</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Understand the concepts of gender equality and empowerment</li>
                    <li>Differentiate between equality and equity</li>
                    <li>Recognize the intersectional nature of gender equality</li>
                    <li>Identify practical implications across various sectors</li>
                    <li>Explore actionable steps toward gender equality</li>
                </ul>
            </div>
        </section>
        
        <!-- Key Ideas Section -->
        <section id="key-ideas" class="section">
            <h2>Key Ideas</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌍</i>
                            <span>Global Framework</span>
                        </div>
                        <div class="image-caption">Gender equality is a fundamental human right</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>💪</i>
                            <span>Empowerment</span>
                        </div>
                        <div class="image-caption">Empowerment increases agency and control over life decisions</div>
                    </div>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Definition and Scope</h3>
                    <p>Gender equality means equal rights, responsibilities, and access to opportunities, resources, and protections for all genders. It does not require everyone to be the same, but it does require fairness in how opportunities and benefits are distributed.</p>
                    <p class="source">[Key concepts from human rights and development frameworks]</p>
                </div>
                
                <div class="definition">
                    <h3>Empowerment</h3>
                    <p>Empowerment involves increasing individuals' agency—control over their lives—through education, economic opportunities, legal protections, and social support, enabling them to make choices that improve their well-being and status.</p>
                    <p class="source">[Human-rights and development perspectives]</p>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Equity vs. Equality</h3>
                    <p>Equality means giving everyone the same resources, while equity means tailoring resources to address different needs and barriers so that outcomes are more similar across groups. Equity is often essential to achieve substantive gender equality.</p>
                    <p class="source">[Global policy guidance]</p>
                </div>
                
                <div class="definition">
                    <h3>Intersections</h3>
                    <p>Gender equality intersects with race, class, disability, sexuality, age, and other identities. Addressing multiple forms of disadvantage requires inclusive policies and targeted interventions.</p>
                    <p class="source">[UN and NGO frameworks]</p>
                </div>
            </div>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔗</i>
                    <span>Intersectionality</span>
                </div>
                <div class="image-caption">Gender equality intersects with other social identities and forms of discrimination</div>
            </div>
        </section>
        
        <!-- Practical Implications Section -->
        <section id="practical-implications" class="section">
            <h2>Practical Implications</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🏛️</i>
                    <span>Policy & Institutions</span>
                </div>
                <div class="image-caption">Legal and institutional frameworks are essential for gender equality</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Education and Economic Opportunity</h3>
                    <p>Equal access to quality education and labor-market opportunities helps close gender gaps in earnings, leadership, and representation. Education empowers individuals with knowledge and skills, while economic opportunities provide financial independence.</p>
                    <p class="source">[Global development reports]</p>
                </div>
                
                <div class="definition">
                    <h3>Health and Safety</h3>
                    <p>Safeguarding sexual and reproductive health, addressing gender-based violence, and ensuring safe working and living environments are core components of empowerment. Health and safety are fundamental prerequisites for full participation in society.</p>
                    <p class="source">[Public health guidance]</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Policy and Institutions</h3>
                <ul>
                    <li><strong>Legal protections:</strong> Laws against discrimination in employment, education, and housing</li>
                    <li><strong>Parental leave:</strong> Policies that support caregiving responsibilities for all genders</li>
                    <li><strong>Flexible work arrangements:</strong> Accommodations that enable work-life balance</li>
                    <li><strong>Gender-responsive budgeting:</strong> Allocating resources to address gender-specific needs</li>
                    <li><strong>Institutional reforms:</strong> Changing organizational cultures and practices to promote equality</li>
                </ul>
                <p class="source">[Policy studies and international guidelines]</p>
            </div>
        </section>
        
        <!-- Examples Section -->
        <section id="examples" class="section">
            <h2>Examples of Actions</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>📜</i>
                            <span>Legal Reforms</span>
                        </div>
                        <div class="image-caption">Laws and policies that prohibit discrimination</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>👩‍💼</i>
                            <span>Leadership</span>
                        </div>
                        <div class="image-caption">Supporting diverse leadership and entrepreneurship</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Concrete Steps Toward Gender Equality</h3>
                <ul>
                    <li><strong>Legal frameworks:</strong> Enacting and enforcing laws that prohibit gender discrimination in employment, education, and housing</li>
                    <li><strong>Leadership development:</strong> Implementing programs that support women and gender-diverse groups in leadership roles and entrepreneurship</li>
                    <li><strong>Support services:</strong> Providing affordable, quality childcare and healthcare to reduce barriers to participation in the workforce</li>
                    <li><strong>Data collection:</strong> Ensuring accurate data collection and gender-disaggregated statistics to monitor progress and inform policy</li>
                    <li><strong>Inclusive education:</strong> Promoting inclusive education that challenges stereotypes and fosters respect for all genders from a young age</li>
                    <li><strong>Economic empowerment:</strong> Creating access to capital, markets, and business development resources for underrepresented genders</li>
                    <li><strong>Health access:</strong> Ensuring comprehensive sexual and reproductive health services and education</li>
                    <li><strong>Violence prevention:</strong> Implementing programs to prevent and respond to gender-based violence</li>
                </ul>
            </div>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📊</i>
                    <span>Data & Measurement</span>
                </div>
                <div class="image-caption">Gender-disaggregated data is essential for tracking progress</div>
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
            
            <form id="quiz-form" method="POST" action="module5.php">
                <div class="question" id="question1">
                    <div class="question-text">What is the primary goal of gender equality?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) To make men and women identical in abilities
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) To ensure equal rights, opportunities, and protections for all genders
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) To promote women over men in all domains
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) To eliminate all gender identities
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">Which concept focuses on tailoring resources to address different needs to achieve similar outcomes?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) Equality
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) Equity
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) Parity
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) Uniformity
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Gender empowerment primarily aims to:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Increase autonomy and decision-making power for individuals of all genders
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Limit participation of women in leadership
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Remove gender considerations from policy
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Promote a single global gender norm
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Which sector is commonly targeted to advance gender equality and empowerment?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Education and economic opportunities
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Military-only roles
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) Restriction of reproductive rights
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) Exclusive male leadership training
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Which statement best captures the relationship between gender equality and development outcomes?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) Gender equality has no measurable impact on health or poverty
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) Advancing gender equality can improve health, education, economic growth, and social stability
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) Development should wait until gender equality is perfect
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) Gender equality only affects women, not broader society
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
            <p>Congratulations on completing Module 5: Gender Equality and Empowerment.</p>
            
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
                    <li>Gender equality ensures equal rights, opportunities, and protections for all genders</li>
                    <li>Empowerment increases individuals' agency and control over their lives</li>
                    <li>Equity addresses different needs to achieve fair outcomes, while equality provides the same resources</li>
                    <li>Gender equality intersects with other social identities and forms of discrimination</li>
                    <li>Practical implementation requires action across education, economic, health, and policy sectors</li>
                    <li>Advancing gender equality benefits entire societies through improved development outcomes</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module6.php'">Next Module</button>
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
            3: 'a',
            4: 'a',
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
                1: "b) To ensure equal rights, opportunities, and protections for all genders",
                2: "b) Equity",
                3: "a) Increase autonomy and decision-making power for individuals of all genders",
                4: "a) Education and economic opportunities",
                5: "b) Advancing gender equality can improve health, education, economic growth, and social stability"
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