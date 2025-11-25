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
$module_number = 7; // This is Module 7
$module_title = "Seven Spheres of Society";
$total_questions = 5;

// Handle quiz submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_quiz'])) {
    if (!$student_id) {
        die("You must be logged in to submit the quiz.");
    }
    
    $answers = $_POST['answers'] ?? [];
    
    // Correct answers for Module 7 (hardcoded)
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
    
    // Save to database - using module_id = 7 for Module 7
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
    <link rel="stylesheet" href="module7.css">
    <style>
        /* Your provided CSS styles here */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary: #8e44ad;
            --secondary: #9b59b6;
            --light: #f5f7fa;
            --dark: #333;
            --success: #28a745;
            --danger: #dc3545;
            --warning: #ffc107;
            --info: #17a2b8;
            --sidebar-width: 280px;
        }

        body {
            background-color: var(--light);
            color: var(--dark);
            line-height: 1.6;
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        /* Previous Score */
        .previous-score {
            background: rgba(255, 255, 255, 0.2);
            padding: 10px 20px;
            border-radius: 8px;
            margin-top: 15px;
            font-size: 1rem;
            backdrop-filter: blur(10px);
        }

        /* Quiz Results */
        .quiz-results {
            background-color: #d4edda;
            padding: 30px;
            border-radius: 10px;
            margin-bottom: 30px;
            text-align: center;
            border-left: 5px solid var(--success);
        }

        .improvement {
            font-size: 1.3rem;
            margin: 15px 0;
            font-weight: bold;
            color: var(--success);
        }

        .quiz-actions {
            margin-top: 20px;
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .quiz-error {
            background-color: #f8d7da;
            color: #721c24;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            border-left: 5px solid var(--danger);
        }

        /* Rest of your CSS styles... */
        /* [Include all the CSS you provided above] */
    </style>
</head>
<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-title">Module 7 Navigation</div>
            <button class="close-sidebar" id="close-sidebar">×</button>
        </div>
        <ul class="nav-links">
            <li><a href="#introduction" class="nav-link">Introduction</a></li>
            <li><a href="#what-it-is" class="nav-link">What It Is</a></li>
            <li><a href="#interaction" class="nav-link">Sphere Interaction</a></li>
            <li><a href="#ideas-critiques" class="nav-link">Ideas & Critiques</a></li>
            <li><a href="#practical-implications" class="nav-link">Practical Implications</a></li>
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
                <p class="subtitle">Understanding the seven core domains that shape culture, values, and social change</p>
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
            <p>Each society operates through various interconnected sectors that influence human life. These are often referred to as the seven spheres of society - core domains through which culture, values, and social change propagate.</p>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🌐</i>
                    <span>Interconnected Spheres</span>
                </div>
                <div class="image-caption">The seven spheres form an interconnected network that shapes society</div>
            </div>
            
            <div class="summary">
                <h3>Key Learning Objectives</h3>
                <ul>
                    <li>Identify the seven core spheres of society</li>
                    <li>Understand how spheres interact and influence each other</li>
                    <li>Recognize the purpose and critiques of this framework</li>
                    <li>Apply sphere analysis to real-world social issues</li>
                    <li>Develop strategies for cross-sphere collaboration</li>
                </ul>
            </div>
        </section>
        
        <!-- What It Is Section -->
        <section id="what-it-is" class="section">
            <h2>What Are the Seven Spheres?</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🏛️</i>
                            <span>Core Domains</span>
                        </div>
                        <div class="image-caption">Each sphere represents a distinct arena of social influence</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>🔗</i>
                            <span>Interconnected</span>
                        </div>
                        <div class="image-caption">Spheres work together to shape society</div>
                    </div>
                </div>
            </div>
            
            <p>The Seven Spheres framework identifies seven core domains through which culture, values, and social change propagate. Each sphere is seen as a distinct arena where ideas, norms, and institutions influence behavior and outcomes.</p>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>1. Government/Politics</h3>
                    <p>Maintains justice, order, and peace through policy-making and governance. This sphere includes all levels of government, political institutions, and legal systems.</p>
                </div>
                
                <div class="definition">
                    <h3>2. Economics/Business</h3>
                    <p>Promotes innovation and productivity through economic activity, business, science, and technology. This sphere drives material prosperity and technological advancement.</p>
                </div>
                
                <div class="definition">
                    <h3>3. Faith/Spirituality</h3>
                    <p>Guides moral and ethical values through religious institutions, spiritual practices, and belief systems. This sphere addresses ultimate meaning and purpose.</p>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>4. Education</h3>
                    <p>Fosters knowledge and intellectual growth through formal and informal learning institutions. This sphere shapes future generations and transmits cultural knowledge.</p>
                </div>
                
                <div class="definition">
                    <h3>5. Family</h3>
                    <p>Provides emotional support and identity through kinship structures and domestic life. This sphere is the fundamental unit of social organization.</p>
                </div>
                
                <div class="definition">
                    <h3>6. Media/Communication</h3>
                    <p>Shapes opinions and communication through information creation and distribution. This sphere influences public discourse and cultural narratives.</p>
                </div>
                
                <div class="definition">
                    <h3>7. Arts & Entertainment</h3>
                    <p>Preserves culture and unity through celebration, arts, entertainment, and sports. This sphere expresses cultural identity and provides social cohesion.</p>
                </div>
            </div>
        </section>
        
        <!-- Interaction Section -->
        <section id="interaction" class="section">
            <h2>How the Spheres Interact</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🔄</i>
                    <span>Interdependence</span>
                </div>
                <div class="image-caption">Actions in one sphere ripple through all others</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Interdependence</h3>
                    <p>Actions in one sphere can affect others; for example, educational policy (Education) can shape economic opportunity (Economics) and political participation (Government). Conversely, changes in family structures or religious communities can alter education choices and media consumption.</p>
                    <p><strong>Example:</strong> Economic policies affect family stability, which influences educational outcomes and media consumption patterns.</p>
                </div>
                
                <div class="definition">
                    <h3>Cross-Sphere Collaboration</h3>
                    <p>Effective social reform often requires coordinated efforts across multiple spheres to address complex issues like health, inequality, or climate change. This holistic approach recognizes that culture and institutions are interconnected.</p>
                    <p><strong>Example:</strong> Addressing public health requires coordination between government, healthcare, education, and media spheres.</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Key Interaction Patterns</h3>
                <ul>
                    <li><strong>Policy influence:</strong> Government policies affect all other spheres</li>
                    <li><strong>Economic foundation:</strong> Economic conditions enable or constrain activities in other spheres</li>
                    <li><strong>Cultural transmission:</strong> Education and media spread ideas across spheres</li>
                    <li><strong>Value formation:</strong> Family and faith spheres shape values that influence other domains</li>
                    <li><strong>Innovation diffusion:</strong> New ideas often spread through multiple spheres simultaneously</li>
                </ul>
            </div>
        </section>
        
        <!-- Ideas & Critiques Section -->
        <section id="ideas-critiques" class="section">
            <h2>Common Ideas and Critiques</h2>
            
            <div class="image-row">
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>💡</i>
                            <span>Purpose</span>
                        </div>
                        <div class="image-caption">The framework helps organize strategies for social transformation</div>
                    </div>
                </div>
                <div class="image-col">
                    <div class="image-container">
                        <div class="image-placeholder">
                            <i>⚖️</i>
                            <span>Critiques</span>
                        </div>
                        <div class="image-caption">The model has both strengths and limitations</div>
                    </div>
                </div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Purpose and Influence</h3>
                    <p>Proponents argue the framework helps organize strategies for national transformation by focusing on leverage points in each sphere. The model provides a comprehensive map of social influence and change opportunities.</p>
                    <p><strong>Strength:</strong> Offers a holistic view of society's structure and functioning.</p>
                </div>
                
                <div class="definition">
                    <h3>Common Critiques</h3>
                    <p>Critics caution that such models can be overly prescriptive or culturally specific, and may risk imposing a particular worldview. The framework might oversimplify complex social realities.</p>
                    <p><strong>Limitation:</strong> May not account for all cultural variations and emerging social domains.</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Variations and Adaptations</h3>
                <ul>
                    <li><strong>Different groupings:</strong> Some sources combine media with education under "communication"</li>
                    <li><strong>Cultural specificity:</strong> The relevance of specific spheres may vary across cultures</li>
                    <li><strong>Emerging spheres:</strong> New domains like digital technology may require framework updates</li>
                    <li><strong>Overlap recognition:</strong> Many issues span multiple spheres simultaneously</li>
                    <li><strong>Power dynamics:</strong> The framework helps analyze how power operates across different domains</li>
                </ul>
            </div>
        </section>
        
        <!-- Practical Implications Section -->
        <section id="practical-implications" class="section">
            <h2>Practical Implications</h2>
            
            <div class="image-container">
                <div class="image-placeholder">
                    <i>🛠️</i>
                    <span>Application</span>
                </div>
                <div class="image-caption">The spheres framework has real-world applications</div>
            </div>
            
            <div class="definition-container">
                <div class="definition">
                    <h3>Policy and Planning</h3>
                    <p>When designing programs (e.g., public health, literacy campaigns, or economic development), practitioners can map interventions to the relevant spheres to ensure broad reach and sustainability. This approach helps identify all stakeholders and influence points.</p>
                    <p><strong>Application:</strong> Health programs should engage government, education, media, and family spheres for maximum impact.</p>
                </div>
                
                <div class="definition">
                    <h3>Cultural Change</h3>
                    <p>Influencing norms often requires engaging multiple spheres simultaneously—educational curricula, media representation, community leadership, and economic incentives—to create lasting impact. Comprehensive approaches address root causes across domains.</p>
                    <p><strong>Application:</strong> Environmental awareness requires education, media coverage, economic incentives, and policy support.</p>
                </div>
            </div>
            
            <div class="key-points">
                <h3>Strategic Applications</h3>
                <ul>
                    <li><strong>Comprehensive analysis:</strong> Assess how issues manifest across all seven spheres</li>
                    <li><strong>Stakeholder mapping:</strong> Identify key actors and institutions in each relevant sphere</li>
                    <li><strong>Intervention planning:</strong> Design coordinated actions across multiple spheres</li>
                    <li><strong>Impact assessment:</strong> Evaluate how changes in one sphere affect others</li>
                    <li><strong>Resource allocation:</strong> Distribute efforts strategically across spheres</li>
                    <li><strong>Partnership building:</strong> Create cross-sphere collaborations for complex challenges</li>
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
            
            <form id="quiz-form" method="POST" action="module7.php">
                <div class="question" id="question1">
                    <div class="question-text">Which sphere is traditionally included in the Seven Spheres framework?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[1]" value="a" onchange="selectOption(this, 1)">
                            a) Medicine
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="b" onchange="selectOption(this, 1)">
                            b) Education
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="c" onchange="selectOption(this, 1)">
                            c) Sports
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[1]" value="d" onchange="selectOption(this, 1)">
                            d) Agriculture
                        </label>
                    </div>
                    <div class="feedback" id="feedback1"></div>
                </div>
                
                <div class="question" id="question2" style="display: none;">
                    <div class="question-text">In the Seven Spheres model, which sphere covers policy-making and governance?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[2]" value="a" onchange="selectOption(this, 2)">
                            a) Religion
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="b" onchange="selectOption(this, 2)">
                            b) Government/Politics
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="c" onchange="selectOption(this, 2)">
                            c) Media
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[2]" value="d" onchange="selectOption(this, 2)">
                            d) Family
                        </label>
                    </div>
                    <div class="feedback" id="feedback2"></div>
                </div>
                
                <div class="question" id="question3" style="display: none;">
                    <div class="question-text">Which sphere focuses on the creation and distribution of information and ideas?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[3]" value="a" onchange="selectOption(this, 3)">
                            a) Education
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="b" onchange="selectOption(this, 3)">
                            b) Media/Communication
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="c" onchange="selectOption(this, 3)">
                            c) Economics
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[3]" value="d" onchange="selectOption(this, 3)">
                            d) Arts and Entertainment
                        </label>
                    </div>
                    <div class="feedback" id="feedback3"></div>
                </div>
                
                <div class="question" id="question4" style="display: none;">
                    <div class="question-text">Which statement best describes the purpose of the Seven Spheres approach?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[4]" value="a" onchange="selectOption(this, 4)">
                            a) To promote a single-dominant worldview in all spheres
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="b" onchange="selectOption(this, 4)">
                            b) To coordinate cross-sphere efforts for societal transformation
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="c" onchange="selectOption(this, 4)">
                            c) To limit involvement of families in public life
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[4]" value="d" onchange="selectOption(this, 4)">
                            d) To replace local communities with national programs
                        </label>
                    </div>
                    <div class="feedback" id="feedback4"></div>
                </div>
                
                <div class="question" id="question5" style="display: none;">
                    <div class="question-text">Which sphere is typically associated with economic activity and business?</div>
                    <div class="options">
                        <label class="option">
                            <input type="radio" name="answers[5]" value="a" onchange="selectOption(this, 5)">
                            a) Family
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="b" onchange="selectOption(this, 5)">
                            b) Economics/Business
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="c" onchange="selectOption(this, 5)">
                            c) Religion
                        </label>
                        <label class="option">
                            <input type="radio" name="answers[5]" value="d" onchange="selectOption(this, 5)">
                            d) Education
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
            <p>Congratulations on completing Module 7: Seven Spheres of Society.</p>
            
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
                    <li>The seven spheres framework identifies core domains that shape society: Government, Economics, Faith, Education, Family, Media, and Arts & Entertainment</li>
                    <li>Spheres are interdependent - actions in one domain affect all others</li>
                    <li>Cross-sphere collaboration is essential for effective social change</li>
                    <li>The framework helps analyze social issues comprehensively</li>
                    <li>Practical applications include policy planning, cultural change, and strategic intervention</li>
                    <li>Understanding sphere interactions enables more holistic approaches to complex problems</li>
                </ul>
            </div>
            
            <div style="margin-top: 40px;">
                <button onclick="restartModule()" class="secondary-btn">Restart Module</button>
                <button onclick="scrollToSection('quiz')">Review Quiz</button>
                <button onclick="window.location.href='module8.php'">Next Module</button>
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
                1: "b) Education",
                2: "b) Government/Politics",
                3: "b) Media/Communication",
                4: "b) To coordinate cross-sphere efforts for societal transformation",
                5: "b) Economics/Business"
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