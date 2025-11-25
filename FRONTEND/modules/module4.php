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
$module_number = 4; // This is Module 4
$module_title = "Gender Identity";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 4 (hardcoded)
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
    
    // Save to database - using module_id = 4 for Module 4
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
    <link rel="stylesheet" href="module4.css">
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 4 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#core-idea" class="nav-link">Core Idea</a></li>
            <li><a href="#key-terms" class="nav-link">Key Terms</a></li>
            <li><a href="#why-it-matters" class="nav-link">Why It Matters</a></li>
            <li><a href="#misconceptions" class="nav-link">Misconceptions</a></li>
            <li><a href="#conversations" class="nav-link">Approaching Conversations</a></li>
            <li><a href="#further-learning" class="nav-link">Further Learning</a></li>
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
                <p class="subtitle">Understanding personal identity and the internal sense of self beyond biological sex</p>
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
            <p>Gender identity is a deeply personal concept that reflects an individual's internal understanding of their own gender. It is distinct from biological sex or outward appearance.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🧠</i>
                    <span>Internal Understanding</span>
                </div>
                <div class="image-caption">Gender identity is an internal sense of self, separate from physical characteristics</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Define gender identity and distinguish it from biological sex</li>
                    <li>Understand key terms related to gender identity</li>
                    <li>Recognize the importance of respecting gender identity</li>
                    <li>Learn how to approach conversations about gender identity</li>
                    <li>Create inclusive environments for all gender identities</li>
                </ul>
            </div>
        </section>
        
        <!-- Core Idea Section -->
        <section id="core-idea" class="section">
            <h2>Core Idea</h2>
            <p>Gender identity is a person's deeply felt sense of being male, female, a blend of both, neither, or another gender altogether. It is an internal experience and may or may not align with the sex assigned at birth. This distinction is central to understanding how individuals identify themselves and communicate that identity to others.</p>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>💭</i>
                            <span>Internal Experience</span>
                        </div>
                        <div class="image-caption">Gender identity is an internal, personal experience</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔄</i>
                            <span>Alignment Variation</span>
                        </div>
                        <div class="image-caption">Gender identity may or may not align with sex assigned at birth</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Key Distinctions</h3>
                <ul>
                    <li><strong>Internal vs. External:</strong> Gender identity is internal, while gender expression is external</li>
                    <li><strong>Identity vs. Biology:</strong> Gender identity is separate from biological sex characteristics</li>
                    <li><strong>Personal vs. Societal:</strong> Personal identity may differ from societal expectations</li>
                    <li><strong>Fluid vs. Fixed:</strong> Gender identity can be stable or change over time for different individuals</li>
                </ul>
            </div>
        </section>
        
        <!-- Key Terms Section -->
        <section id="key-terms" class="section">
            <h2>Key Terms to Know</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📚</i>
                    <span>Important Vocabulary</span>
                </div>
                <div class="image-caption">Understanding key terms is essential for respectful communication</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Gender Identity</h3>
                    <p>One's internal sense of their own gender. This is how individuals perceive themselves and what they call themselves.</p>
                </div>
                
                <div class="definition">
                    <h3>Gender Expression</h3>
                    <p>External presentation of gender through clothing, hairstyle, voice, behavior, and other outward signs.</p>
                </div>
                
                <div class="definition">
                    <h3>Cisgender</h3>
                    <p>A person whose gender identity matches the sex they were assigned at birth.</p>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Transgender</h3>
                    <p>A person whose gender identity differs from the sex they were assigned at birth.</p>
                </div>
                
                <div class="definition">
                    <h3>Nonbinary</h3>
                    <p>An identity that does not fit strictly within the male/female binary. Nonbinary people may identify as both, neither, or a combination of genders.</p>
                </div>
                
                <div class="definition">
                    <h3>Pronouns</h3>
                    <p>Words used to refer to a person (e.g., he/him, she/her, they/them). Respecting chosen pronouns supports safety and belonging.</p>
                </div>
            </div>
        </section>
        
        <!-- Why It Matters Section -->
        <section id="why-it-matters" class="section">
            <h2>Why It Matters</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>💖</i>
                    <span>Dignity & Respect</span>
                </div>
                <div class="image-caption">Respecting gender identity is about human dignity</div>
            </div>
            
            <div class="key-points">
                <h3>The Importance of Recognition</h3>
                <ul>
                    <li><strong>Core aspect of self:</strong> Gender identity is a core aspect of a person's self-understanding and dignity</li>
                    <li><strong>Safety and inclusion:</strong> Using someone's correct pronouns and name contributes to their safety, inclusion, and well-being</li>
                    <li><strong>Universal application:</strong> This applies in schools, workplaces, healthcare, and public life</li>
                    <li><strong>Mental health:</strong> Recognition and respect for gender identity significantly impact mental health outcomes</li>
                    <li><strong>Basic human right:</strong> The right to self-identification is recognized as a basic human right</li>
                </ul>
            </div>
            
            <p>When we respect someone's gender identity, we acknowledge their fundamental humanity and right to self-determination. This simple act of recognition can have profound effects on an individual's well-being and sense of belonging.</p>
        </section>
        
        <!-- Misconceptions Section -->
        <section id="misconceptions" class="section">
            <h2>Common Misconceptions</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>❌</i>
                            <span>Common Myths</span>
                        </div>
                        <div class="image-caption">Addressing common misunderstandings about gender identity</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔄</i>
                            <span>Fluidity & Change</span>
                        </div>
                        <div class="image-caption">Gender identity can be stable or change over time</div>
                    </div>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Clarifying Common Confusions</h3>
                <ul>
                    <li><strong>Not about orientation:</strong> Gender identity is not simply about sexual orientation. A person's gender identity is about who they are, not whom they are attracted to</li>
                    <li><strong>Varied experiences:</strong> Gender identity can be stable, fluid, or change over time for different individuals. Respect for each person's self-identification is key</li>
                    <li><strong>Not a choice:</strong> Gender identity is not a choice or preference but an inherent aspect of self</li>
                    <li><strong>Beyond appearance:</strong> You cannot determine someone's gender identity by their appearance</li>
                    <li><strong>Universal experience:</strong> Everyone has a gender identity, not just transgender or nonbinary people</li>
                </ul>
            </div>
        </section>
        
        <!-- Conversations Section -->
        <section id="conversations" class="section">
            <h2>How to Approach Conversations</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🗣️</i>
                    <span>Respectful Communication</span>
                </div>
                <div class="image-caption">Creating safe spaces for conversations about gender identity</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Listen First</h3>
                    <p>Allow people to share their own identity and pronouns without assumption. Create space for individuals to self-identify on their own terms.</p>
                </div>
                
                <div class="definition">
                    <h3>Use Preferred Names and Pronouns</h3>
                    <p>If unsure, ask politely and use the person's current pronouns until corrected. Practice using pronouns even when the person isn't present.</p>
                </div>
                
                <div class="definition">
                    <h3>Create Inclusive Environments</h3>
                    <p>Use gender-inclusive language, offer options beyond binary choices where applicable, and normalize discussions about identity.</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Practical Tips</h3>
                <ul>
                    <li>Introduce yourself with your pronouns to create a welcoming environment</li>
                    <li>Use gender-neutral language when referring to people in general</li>
                    <li>Apologize and correct yourself if you make a mistake with pronouns</li>
                    <li>Advocate for inclusive policies in your workplace or school</li>
                    <li>Educate yourself continuously about gender diversity</li>
                </ul>
            </div>
        </section>
        
        <!-- Further Learning Section -->
        <section id="further-learning" class="section">
            <h2>Further Learning</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>📖</i>
                    <span>Continuing Education</span>
                </div>
                <div class="image-caption">Ongoing learning is essential for understanding gender diversity</div>
            </div>
            
            <div class="key-points">
                <h3>Recommended Approaches</h3>
                <ul>
                    <li><strong>Explore terms and definitions:</strong> Continue learning from reputable sources to build a robust vocabulary about gender identity</li>
                    <li><strong>Review laws and policies:</strong> Understand local laws and organizational policies on gender identity and nondiscrimination to understand rights and protections</li>
                    <li><strong>Seek diverse perspectives:</strong> Listen to and learn from people with diverse gender identities</li>
                    <li><strong>Stay updated:</strong> Language and understanding of gender identity continue to evolve</li>
                    <li><strong>Practice allyship:</strong> Learn how to be an effective ally to transgender and nonbinary people</li>
                </ul>
            </div>
            
            <p>Understanding gender identity is an ongoing process that requires humility, openness to learning, and a commitment to respecting the dignity of all people.</p>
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
            
            <form id="quiz-form" method="POST" action="module4.php">
                <div class="question" id="question1">
                    <div class="question-text">Which statement best distinguishes sex from gender?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            A) Sex is a social construct; gender is biological.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            B) Sex is biological; gender is the personal sense of one's identity.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            C) Sex and gender are identical concepts.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            D) Sex is determined by culture; gender is determined by chromosomes.
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">Gender identity refers to:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            A) The physical sex assigned at birth.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            B) The clothing one chooses to wear.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            C) One's deeply held sense of being male, female, both, neither, or something else.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            D) The legal documents that list one's gender.
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which term describes a person whose gender identity matches the sex they were assigned at birth?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            A) Transgender
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            B) Cisgender
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            C) Nonbinary
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            D) Genderfluid
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Pronouns are:</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            A) The biological characteristics of a person.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            B) The words a person uses to refer to themselves and others.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            C) The legal status of a person's gender.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            D) A fixed trait that never changes.
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Why is using someone's preferred pronouns important?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            A) It has no impact on the person.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            B) It shows respect and supports a sense of safety and belonging.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            C) It is only important in formal settings.
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            D) It should be avoided to prevent mistakes.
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
            <p>Congratulations on completing Module 4: Gender Identity.</p>
            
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
                    <li>Gender identity is an internal sense of self, separate from biological sex</li>
                    <li>Key terms include gender identity, expression, cisgender, transgender, and nonbinary</li>
                    <li>Respecting pronouns and names is essential for dignity and inclusion</li>
                    <li>Gender identity is not the same as sexual orientation</li>
                    <li>Creating inclusive environments requires ongoing learning and practice</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module5.php'">Next Module</button>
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
                1: "B) Sex is biological; gender is the personal sense of one's identity.",
                2: "C) One's deeply held sense of being male, female, both, neither, or something else.",
                3: "B) Cisgender",
                4: "B) The words a person uses to refer to themselves and others.",
                5: "B) It shows respect and supports a sense of safety and belonging."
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