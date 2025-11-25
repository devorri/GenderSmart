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
$module_number = 2; // This is Module 2
$module_title = "Sexual Orientation";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 2 (hardcoded)
    $correct_answers = [
        1 => 'b',
        2 => 'c', 
        3 => 'c',
        4 => 'c',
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
    
    // Save to database - using module_id = 2 for Module 2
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
    <link rel="stylesheet" href="module2.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 2 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#definitions" class="nav-link">What It Means</a></li>
            <li><a href="#components" class="nav-link">Core Components</a></li>
            <li><a href="#categories" class="nav-link">Categories & Nuances</a></li>
            <li><a href="#considerations" class="nav-link">Key Considerations</a></li>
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
                <p class="subtitle">Understanding sexual orientation as an important aspect of human identity and relationships</p>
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
            <p>Sexual orientation is an important concept in understanding human identity and relationships. It defines how individuals are emotionally, romantically, or sexually attracted to others.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>❤️</i>
                    <span>Understanding Attraction</span>
                </div>
                <div class="image-caption">Visual representation of diverse forms of human attraction</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define sexual orientation and its components</li>
                    <li>Differentiate between sexual orientation and gender identity</li>
                    <li>Understand the spectrum of sexual orientations</li>
                    <li>Recognize the importance of respect and inclusion</li>
                    <li>Apply this knowledge to create affirming environments</li>
                </ul>
            </div>
        </section>
        
        <!-- Definitions Section -->
        <section id="definitions" class="section">
            <h2>What Sexual Orientation Means</h2>
            <p>Sexual orientation refers to the enduring pattern of emotional, romantic, and/or sexual attraction a person feels toward others. It also encompasses how individuals identify themselves in relation to those attractions, and how they participate in relationships and communities that reflect those attractions.</p>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>💑</i>
                            <span>Attraction</span>
                        </div>
                        <div class="image-caption">Emotional, romantic, and sexual attraction</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌈</i>
                            <span>Identity</span>
                        </div>
                        <div class="image-caption">Personal and community identity</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Components Section -->
        <section id="components" class="section">
            <h2>Core Components</h2>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Attraction</h3>
                    <p>Who a person is drawn to emotionally, romantically, or sexually. This can include physical attraction, emotional connection, and romantic interest.</p>
                </div>
                
                <div class="definition">
                    <h3>Behavior</h3>
                    <p>The sexual or romantic actions a person engages in, which may or may not align with their attractions or identity. Behavior doesn't always define orientation.</p>
                </div>
                
                <div class="definition">
                    <h3>Identity</h3>
                    <p>How a person labels themselves (e.g., heterosexual, gay, lesbian, bisexual, pansexual, asexual, etc.) and how they see themselves within a community.</p>
                </div>
            </div>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔍</i>
                    <span>Three Components</span>
                </div>
                <div class="image-caption">The three core components of sexual orientation: attraction, behavior, and identity</div>
            </div>
        </section>
        
        <!-- Categories Section -->
        <section id="categories" class="section">
            <h2>Common Categories and Nuances</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔤</i>
                    <span>Spectrum of Orientations</span>
                </div>
                <div class="image-caption">Sexual orientation exists on a diverse spectrum</div>
            </div>
            
            <div class="key-points">
                <h3>Understanding the Diversity</h3>
                <ul>
                    <li><strong>Common categories</strong> include heterosexual, homosexual (gay/lesbian), bisexual, asexual, and various other identities such as pansexual or queer.</li>
                    <li><strong>Not all people fit neatly</strong> into one category, and labels can evolve over time or across cultures.</li>
                    <li><strong>Sexual orientation is distinct</strong> from gender identity or biological sex. A person's orientation does not determine their gender, and vice versa.</li>
                </ul>
            </div>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔄</i>
                            <span>Fluidity</span>
                        </div>
                        <div class="image-caption">Attractions and identities can change over time</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🌐</i>
                            <span>Cultural Context</span>
                        </div>
                        <div class="image-caption">Understanding varies across cultures and historical periods</div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Key Considerations Section -->
        <section id="considerations" class="section">
            <h2>Key Considerations</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>💡</i>
                    <span>Important Concepts</span>
                </div>
                <div class="image-caption">Key considerations in understanding sexual orientation</div>
            </div>
            
            <div class="key-points">
                <h3>Important Aspects to Consider</h3>
                <ul>
                    <li><strong>Fluidity:</strong> For many people, attractions and identities can change over time or vary in different contexts, which challenges binary assumptions.</li>
                    <li><strong>Measurement and terminology:</strong> Research and surveys often consider attraction, behavior, and identity separately to capture the full scope of orientation.</li>
                    <li><strong>Respect and inclusion:</strong> Using a person's preferred labels and pronouns, and creating affirming environments, supports well-being and inclusion.</li>
                </ul>
            </div>
            
            <p>Understanding these considerations helps create more accurate research and more inclusive environments for people of all sexual orientations.</p>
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
            
            <form id="quiz-form" method="POST" action="module2.php">
                <div class="question" id="question1">
                    <div class="question-text">Sexual orientation primarily refers to:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) A person's gender identity
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) A person's emotional, romantic, or sexual attraction to others
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) A person's biological sex
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) A person's sexual behavior
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">Which statement best distinguishes orientation from gender identity?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) Orientation is about who you are; gender identity is about who you are attracted to
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) Orientation is fixed at birth; gender identity changes daily
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) Orientation concerns attractions; gender identity concerns one's sense of self as male, female, both, neither, or something else
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) Orientation and gender identity are always the same
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which label is commonly used to describe someone who experiences little or no sexual attraction to others?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Heterosexual
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Bisexual
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Asexual
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Pansexual
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">The term "bisexual" typically refers to attraction to:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) Only the same gender
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) Only the opposite gender
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) Both the same and different genders
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) No attraction at all
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Which of the following best reflects the idea that sexual orientation can be diverse and not strictly binary?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) Everyone is either straight or gay with no in-between
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) People may identify as lesbian, gay, bisexual, asexual, pansexual, or other orientations, reflecting a spectrum
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) Orientation is solely determined by biological sex
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) Orientation is the same as gender expression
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
            <p>Congratulations on completing Module 2: Sexual Orientation.</p>
            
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
                    <li>Sexual orientation refers to emotional, romantic, and/or sexual attraction</li>
                    <li>It includes attraction, behavior, and identity components</li>
                    <li>Orientation is distinct from gender identity</li>
                    <li>Sexual orientation exists on a diverse spectrum</li>
                    <li>Respect and inclusion are essential for wellbeing</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module3.php'">Next Module</button>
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
            3: 'c',
            4: 'c',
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
                1: "b) A person's emotional, romantic, or sexual attraction to others",
                2: "c) Orientation concerns attractions; gender identity concerns one's sense of self as male, female, both, neither, or something else",
                3: "c) Asexual",
                4: "c) Both the same and different genders",
                5: "b) People may identify as lesbian, gay, bisexual, asexual, pansexual, or other orientations, reflecting a spectrum"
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