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

// Module configuration
$module_number = 9; // This is Module 9
$module_title = "What is a Gender-Equal Society?";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 9 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'b', 
        3 => 'a',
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
    
    // Save to database - using module_id = 9 for Module 9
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
    <link rel="stylesheet" href="module9.css">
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
            <li><a href="#meaning" class="nav-link">What It Means</a></li>
            <li><a href="#features" class="nav-link">Key Features</a></li>
            <li><a href="#intersections" class="nav-link">Intersections & Nuance</a></li>
            <li><a href="#practical-steps" class="nav-link">Practical Steps</a></li>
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
                <p class="subtitle">Understanding how equal rights, opportunities, and protections benefit everyone</p>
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
            <p>A gender-equal society ensures that men and women have the same rights, opportunities, and access to resources. In a gender-equal society, discrimination based on gender is eliminated.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>⚖️</i>
                    <span>Gender Equality</span>
                </div>
                <div class="image-caption">Visual representation of gender equality in society</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define gender equality and understand its importance</li>
                    <li>Identify key features of a gender-equal society</li>
                    <li>Understand the concept of intersectionality in gender equality</li>
                    <li>Differentiate between equality and equity</li>
                    <li>Learn practical steps to promote gender equality</li>
                </ul>
            </div>
            
            <p>Men and women share equal participation in all sectors, including politics, education, and the workplace. Gender equality fosters harmony, productivity, and balanced social progress.</p>
        </section>
        
        <!-- What It Means Section -->
        <section id="meaning" class="section">
            <h2>What It Means</h2>
            <p>A gender-equal society is one in which people of all genders have equal rights, opportunities, and protections, and where gender does not determine one's access to education, employment, political participation, or personal safety.</p>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔓</i>
                            <span>Equal Access</span>
                        </div>
                        <div class="image-caption">Equal opportunities in education, work, and leadership</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🛡️</i>
                            <span>Protection & Safety</span>
                        </div>
                        <div class="image-caption">Freedom from discrimination and violence</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Core Principles</h3>
                <ul>
                    <li><strong>Non-discrimination:</strong> Gender should not limit opportunities or outcomes</li>
                    <li><strong>Equal participation:</strong> All genders should be equally represented in decision-making</li>
                    <li><strong>Personal autonomy:</strong> Individuals should have freedom to make life choices regardless of gender</li>
                    <li><strong>Shared responsibility:</strong> Equal distribution of domestic, caregiving, and professional work</li>
                </ul>
            </div>
            
            <p>The aim is to minimize discrimination and ensure that gender does not limit a person's choices or outcomes.</p>
        </section>
        
        <!-- Key Features Section -->
        <section id="features" class="section">
            <h2>Key Features of a Gender-Equal Society</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🏗️</i>
                    <span>Building Blocks of Equality</span>
                </div>
                <div class="image-caption">Essential components for achieving gender equality</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Equal Rights and Access</h3>
                    <p>Laws and policies that guarantee non-discrimination in work, education, housing, and public life; equal pay for equal work; and protection from gender-based violence.</p>
                    <p>This includes removing legal barriers and ensuring equal treatment under the law for all genders.</p>
                </div>
                
                <div class="definition">
                    <h3>Representation and Participation</h3>
                    <p>Fair opportunities for leadership, decision-making, and public life across all genders, including women, men, and gender-diverse people.</p>
                    <p>This means proportional representation in politics, corporate leadership, and community decision-making bodies.</p>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Economic Inclusion</h3>
                    <p>Access to decent work, financial independence, and entrepreneurship for all genders, addressing barriers that disproportionately affect certain groups.</p>
                    <p>This involves closing gender pay gaps and ensuring equal access to economic opportunities.</p>
                </div>
                
                <div class="definition">
                    <h3>Health and Safety</h3>
                    <p>Safe, inclusive environments and access to healthcare, reproductive rights, and protections from gender-based violence and harassment.</p>
                    <p>This includes comprehensive healthcare services and safe public and private spaces for all.</p>
                </div>
            </div>
        </section>
        
        <!-- Intersections Section -->
        <section id="intersections" class="section">
            <h2>Intersections and Nuance</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔗</i>
                    <span>Intersectional Approach</span>
                </div>
                <div class="image-caption">Understanding how multiple identities shape experiences</div>
            </div>
            
            <div class="key-points">
                <h3>Intersectionality Matters</h3>
                <p>Gender equality intersects with race, class, disability, sexuality, age, and other identities; progress requires addressing multiple forms of inequality simultaneously.</p>
                <ul>
                    <li><strong>Multiple identities:</strong> People experience gender differently based on their other social identities</li>
                    <li><strong>Compounded discrimination:</strong> Some groups face multiple, intersecting forms of discrimination</li>
                    <li><strong>Inclusive solutions:</strong> Effective gender equality approaches consider these intersecting factors</li>
                </ul>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Equality vs. Equity</h3>
                    <p><strong>Equality</strong> means giving everyone the same resources and opportunities.</p>
                    <p><strong>Equity</strong> recognizes that people have different circumstances and allocates resources needed to reach equal outcomes.</p>
                    <p>Achieving substantive outcomes often requires equity-focused approaches (tailoring resources to needs) in addition to formal equality (same rules for everyone).</p>
                </div>
                
                <div class="definition">
                    <h3>Visualizing the Difference</h3>
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>📊</i>
                            <span>Equality vs Equity</span>
                        </div>
                    </div>
                    <p>Equality gives everyone the same box to see over the fence. Equity gives each person the right size box based on their height.</p>
                </div>
            </div>
        </section>
        
        <!-- Practical Steps Section -->
        <section id="practical-steps" class="section">
            <h2>Practical Steps and Examples</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🛠️</i>
                    <span>Taking Action</span>
                </div>
                <div class="image-caption">Concrete steps to promote gender equality</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Legal Reforms</h3>
                    <p>Enact and enforce anti-discrimination laws, gender-responsive budgeting, parental leave, flexible work arrangements, and protections against violence.</p>
                    <ul>
                        <li>Equal pay legislation</li>
                        <li>Paid parental leave for all parents</li>
                        <li>Stronger laws against gender-based violence</li>
                    </ul>
                </div>
                
                <div class="definition">
                    <h3>Education and Culture</h3>
                    <p>Promote inclusive curricula, challenge stereotypes, and encourage diverse role models in media and leadership positions.</p>
                    <ul>
                        <li>Gender-sensitive education materials</li>
                        <li>Media literacy programs</li>
                        <li>Diverse representation in leadership</li>
                    </ul>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Economic Opportunities</h3>
                    <p>Support training, access to credit, and entrepreneurship programs for underrepresented genders; address occupational segregation.</p>
                    <ul>
                        <li>Career development programs</li>
                        <li>Entrepreneurship support</li>
                        <li>Workplace flexibility policies</li>
                    </ul>
                </div>
                
                <div class="definition">
                    <h3>Data and Accountability</h3>
                    <p>Collect gender-disaggregated data to monitor progress and adjust policies accordingly.</p>
                    <ul>
                        <li>Regular gender equality audits</li>
                        <li>Transparent reporting</li>
                        <li>Evidence-based policy adjustments</li>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Video Section -->
        <section id="video" class="section">
            <h2>Video Lesson</h2>
            <p>Watch this comprehensive video explanation to deepen your understanding of gender equality:</p>
            
            <div class="video-container">
                <iframe 
                    width="100%" 
                    height="400" 
                    src="https://www.youtube.com/embed/3cIbwOJvaxM?si=y2UVaTX5cIqJaA7Z" 
                    title="YouTube video player" 
                    frameborder="0" 
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" 
                    referrerpolicy="strict-origin-when-cross-origin" 
                    allowfullscreen>
                </iframe>
                <div class="image-caption">
                    Understanding the principles and practices of gender equality
                </div>
            </div>
            
            <div class="key-points">
                <h3>Video Key Takeaways</h3>
                <ul>
                    <li>The difference between gender equality and equity</li>
                    <li>How gender equality benefits everyone in society</li>
                    <li>Real-world examples of gender equality initiatives</li>
                    <li>Strategies for promoting gender equality in different contexts</li>
                    <li>The importance of intersectional approaches</li>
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
            
            <form id="quiz-form" method="POST" action="module9.php">
                <div class="question" id="question1">
                    <div class="question-text">What is the primary goal of gender equality?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) To make all genders identical in abilities
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) To ensure equal rights, opportunities, and protections for all genders
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) To promote one gender over others in all domains
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) To eliminate gender differences entirely
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">Which concept emphasizes adjusting resources and opportunities to account for different starting points and barriers?</div>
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
                    <div class="question-text">Which of the following best describes gender empowerment?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Increasing autonomy and decision-making power for people of all genders
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Restricting leadership roles to a single gender
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Removing gender considerations from policy
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Promoting traditional gender roles exclusively
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Which policy approach is most associated with advancing gender equality in public life?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Gender-blind budgeting
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Gender-responsive budgeting
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) Reducing educational access for girls
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) Limiting parental leave
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Why is data disaggregation by gender important for equality work?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) It makes data harder to interpret
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) It helps identify gaps, tailor interventions, and monitor progress
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) It is only useful for academic purposes
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) It delays policy implementation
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
            <p>Congratulations on completing Module 9: What is a Gender-Equal Society?</p>
            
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
                    <li>Gender equality means equal rights, opportunities, and protections for all genders</li>
                    <li>Key features include equal access, representation, economic inclusion, and safety</li>
                    <li>Intersectionality recognizes that gender equality intersects with other identities</li>
                    <li>Equity focuses on achieving equal outcomes by addressing different needs</li>
                    <li>Practical steps include legal reforms, education, economic opportunities, and data collection</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module10.php'">Next Module</button>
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
                1: "b) To ensure equal rights, opportunities, and protections for all genders",
                2: "b) Equity",
                3: "a) Increasing autonomy and decision-making power for people of all genders",
                4: "b) Gender-responsive budgeting",
                5: "b) It helps identify gaps, tailor interventions, and monitor progress"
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