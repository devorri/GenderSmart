<?php
session_start();

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "gendersmart_db";

$conn = new mysqli($servername, $username, $password, $dbname);

// Fetch all active faculties for the dropdown
$faculties = [];
if (!$conn->connect_error) {
    $faculty_result = $conn->query("SELECT id, faculty_id, full_name, course FROM faculty_accounts WHERE is_active = 1 ORDER BY full_name");
    if ($faculty_result) {
        while ($row = $faculty_result->fetch_assoc()) {
            $faculties[] = $row;
        }
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $student_id = trim($_POST['student_id'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $password_input = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $year_level = $_POST['year_level'] ?? '';
    $course = $_POST['course'] ?? '';
    $faculty_id = $_POST['faculty_id'] ?? '';

    // Validation
    $errors = [];

    // Check if student ID already exists
    $check_stmt = $conn->prepare("SELECT id FROM students WHERE student_id = ?");
    $check_stmt->bind_param("s", $student_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $errors[] = "Student ID already exists. Please use a different ID.";
    }
    $check_stmt->close();

    // Check password match
    if ($password_input !== $confirm_password) {
        $errors[] = "Passwords do not match.";
    }

    // Check password strength
    if (strlen($password_input) < 8) {
        $errors[] = "Password must be at least 8 characters long.";
    }

    // Check faculty selection
    if (empty($faculty_id)) {
        $errors[] = "Please select a faculty advisor.";
    }

    // If no errors, insert student
    if (empty($errors)) {
        // Hash password
        $hashed_password = password_hash($password_input, PASSWORD_DEFAULT);

        $insert_stmt = $conn->prepare("INSERT INTO students (student_id, full_name, password, gender, course, year_level, status, faculty_id) VALUES (?, ?, ?, ?, ?, ?, 'pending', ?)");
        $insert_stmt->bind_param("ssssssi", $student_id, $full_name, $hashed_password, $gender, $course, $year_level, $faculty_id);

        if ($insert_stmt->execute()) {
            $success = "Registration successful! Your account is pending faculty approval.";
        } else {
            $errors[] = "Registration failed: " . $conn->error;
        }
        $insert_stmt->close();
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration - Gender Smart</title>
    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="css/register_enhanced.css">
    <link rel="stylesheet" href="css/animations.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="js/register_enhanced.js" defer></script>
</head>
<body>
    <div class="transition-overlay"></div>
    <div class="register-container page-transition">
        <div class="form-panel slide-from-right">
            <div class="form-header">
                <h2>STUDENT REGISTRATION</h2>
                <p>Create your student account</p>
            </div>

            <!-- Display Messages -->
            <?php if (!empty($errors)): ?>
                <div class="error-message">
                    <?php foreach ($errors as $error): ?>
                        <p><i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="success-message">
                    <p><i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($success); ?></p>
                    <p><a href="login.php" class="login-link">Click here to login</a></p>
                </div>
            <?php endif; ?>

            <form id="register-form" class="register-form" method="POST" action="">
                <div class="form-group">
                    <label for="student_id">Student ID</label>
                    <input type="text" id="student_id" name="student_id" placeholder="Enter your student ID" required 
                           value="<?php echo isset($_POST['student_id']) ? htmlspecialchars($_POST['student_id']) : ''; ?>">
                    <i class="fas fa-id-card"></i>
                </div>

                <div class="form-group">
                    <label for="full_name">Full Name</label>
                    <input type="text" id="full_name" name="full_name" placeholder="Enter your full name" required
                           value="<?php echo isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : ''; ?>">
                    <i class="fas fa-user"></i>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Create a strong password" required>
                        <i class="fas fa-lock"></i>
                    </div>

                    <div class="form-group">
                        <label for="confirm_password">Confirm Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <div class="password-strength" id="passwordStrength">
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthFill"></div>
                    </div>
                    <span class="strength-text" id="strengthText">Password strength</span>
                </div>

                <div class="password-requirements" id="passwordRequirements" style="display: none;">
                    <div class="requirements-header">
                        <span>Password Requirements:</span>
                        <button type="button" class="toggle-requirements" onclick="togglePasswordRequirements()">
                            <i class="fas fa-chevron-up"></i>
                        </button>
                    </div>
                    <div class="requirements-list">
                        <div class="requirement-item" id="req-length">
                            <i class="fas fa-times"></i>
                            <span>At least 8 characters</span>
                        </div>
                        <div class="requirement-item" id="req-uppercase">
                            <i class="fas fa-times"></i>
                            <span>One uppercase letter</span>
                        </div>
                        <div class="requirement-item" id="req-lowercase">
                            <i class="fas fa-times"></i>
                            <span>One lowercase letter</span>
                        </div>
                        <div class="requirement-item" id="req-number">
                            <i class="fas fa-times"></i>
                            <span>One number</span>
                        </div>
                        <div class="requirement-item" id="req-special">
                            <i class="fas fa-times"></i>
                            <span>One special character</span>
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select your gender</option>
                            <option value="Male" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo (isset($_POST['gender']) && $_POST['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                        <i class="fas fa-venus-mars"></i>
                    </div>

                    <div class="form-group">
                        <label for="year_level">Year Level</label>
                        <select id="year_level" name="year_level" required>
                            <option value="">Select year level</option>
                            <option value="1st Year" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '1st Year') ? 'selected' : ''; ?>>1st Year</option>
                            <option value="2nd Year" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '2nd Year') ? 'selected' : ''; ?>>2nd Year</option>
                            <option value="3rd Year" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '3rd Year') ? 'selected' : ''; ?>>3rd Year</option>
                            <option value="4th Year" <?php echo (isset($_POST['year_level']) && $_POST['year_level'] == '4th Year') ? 'selected' : ''; ?>>4th Year</option>
                        </select>
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                </div>

                <div class="form-group">
                    <label for="course">Course</label>
                    <select id="course" name="course" required onchange="updateFacultyOptions()">
                      <option value="" disabled selected>Select your course</option>
                      <option value="Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)') ? 'selected' : ''; ?>>Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)</option>
                      <option value="Bachelor of Secondary Education (BSEd) - Major in English" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Secondary Education (BSEd) - Major in English') ? 'selected' : ''; ?>>Bachelor of Secondary Education (BSEd) - Major in English</option>
                      <option value="Bachelor of Secondary Education (BSEd) - Major in Biological Science" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Secondary Education (BSEd) - Major in Biological Science') ? 'selected' : ''; ?>>Bachelor of Secondary Education (BSEd) - Major in Biological Science</option>
                      <option value="Bachelor of Elementary Education (BEEd)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Elementary Education (BEEd)') ? 'selected' : ''; ?>>Bachelor of Elementary Education (BEEd)</option>
                      <option value="Bachelor of Science in Hospitality Management (BSHM)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Science in Hospitality Management (BSHM)') ? 'selected' : ''; ?>>Bachelor of Science in Hospitality Management (BSHM)</option>
                      <option value="Bachelor of Science in Business Administration (BSBA)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Science in Business Administration (BSBA)') ? 'selected' : ''; ?>>Bachelor of Science in Business Administration (BSBA)</option>
                      <option value="Bachelor of Science in Computer Science (BSCS)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Science in Computer Science (BSCS)') ? 'selected' : ''; ?>>Bachelor of Science in Computer Science (BSCS)</option>
                      <option value="Bachelor of Science in Information Technology (BSIT)" <?php echo (isset($_POST['course']) && $_POST['course'] == 'Bachelor of Science in Information Technology (BSIT)') ? 'selected' : ''; ?>>Bachelor of Science in Information Technology (BSIT)</option>
                    </select>
                    <i class="fas fa-book"></i>
                </div>

                <div class="form-group" id="faculty-selection" style="display: none;">
                    <label for="faculty_id">Select Faculty Advisor</label>
                    <select id="faculty_id" name="faculty_id" required>
                        <option value="">Select your faculty advisor</option>
                        <!-- Faculty options will be populated by JavaScript -->
                    </select>
                    <i class="fas fa-chalkboard-teacher"></i>
                </div>

                <button type="submit" class="submit-btn">Create Account</button>

                <div class="forgot-password">
                    <p>Already have an account? <a href="login.php">Sign in</a></p>
                </div>
            </form>
        </div>

        <div class="info-panel slide-from-left">
            <img src="image/logo.png" alt="Gender Smart Logo" class="logo">
            <h1>Gender Smart</h1>
            <h2>Student Registration</h2>
            <p>
                Create your student account to access our interactive educational platform designed to promote
                gender sensitivity and inclusive practices through engaging, gamified learning experiences.
            </p>
            <ul class="feature-list">
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-graduation-cap"></i>
                    </div>
                    <span class="feature-text">Interactive Learning Modules</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <span class="feature-text">Progress Tracking & Analytics</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <span class="feature-text">Personalized Learning Path</span>
                </li>
                <li class="feature-item">
                    <div class="feature-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="feature-text">Expert-Curated Content</span>
                </li>
            </ul>
            <small>
                Your account will be pending faculty approval before you can access the platform.
            </small>
        </div>
    </div>

    <style>
        .error-message {
            background: #fee;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .error-message p {
            margin: 5px 0;
        }

        .success-message {
            background: #efffee;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }

        .success-message p {
            margin: 5px 0;
        }

        .login-link {
            color: #155724;
            font-weight: bold;
            text-decoration: underline;
        }

        .login-link:hover {
            color: #0f4021;
        }

        #faculty-selection {
            transition: all 0.3s ease;
        }
    </style>

    <script>
        // Faculty data from PHP
        const allFaculties = <?php echo json_encode($faculties); ?>;

        // Course to faculty mapping
        const courseFacultyMap = {
            'Bachelor of Science in Fisheries and Aquatic Sciences (BSFAS)': ['Fisheries'],
            'Bachelor of Science in Computer Science (BSCS)': ['Computer Science', 'Information Technology'],
            'Bachelor of Science in Information Technology (BSIT)': ['Computer Science', 'Information Technology'],
            'Bachelor of Science in Business Administration (BSBA)': ['Business Administration'],
            'Bachelor of Secondary Education (BSEd) - Major in English': ['Education'],
            'Bachelor of Secondary Education (BSEd) - Major in Biological Science': ['Education'],
            'Bachelor of Elementary Education (BEEd)': ['Education'],
            'Bachelor of Science in Hospitality Management (BSHM)': ['Hospitality Management']
        };

        function updateFacultyOptions() {
            const courseSelect = document.getElementById('course');
            const facultySelect = document.getElementById('faculty_id');
            const facultySection = document.getElementById('faculty-selection');
            
            const selectedCourse = courseSelect.value;
            
            // Clear previous options
            facultySelect.innerHTML = '<option value="">Select your faculty advisor</option>';
            
            if (selectedCourse) {
                // Show faculty selection
                facultySection.style.display = 'block';
                
                // Get relevant faculties for this course
                const relevantFaculties = allFaculties.filter(faculty => {
                    const facultyCourse = faculty.course.toLowerCase();
                    const mappedCourses = courseFacultyMap[selectedCourse] || [];
                    return mappedCourses.some(course => facultyCourse.includes(course.toLowerCase()));
                });
                
                // Populate faculty options
                relevantFaculties.forEach(faculty => {
                    const option = document.createElement('option');
                    option.value = faculty.id;
                    option.textContent = `${faculty.full_name} (${faculty.faculty_id}) - ${faculty.course}`;
                    facultySelect.appendChild(option);
                });
                
                // If only one faculty, auto-select it
                if (relevantFaculties.length === 1) {
                    facultySelect.value = relevantFaculties[0].id;
                }
            } else {
                // Hide faculty selection if no course selected
                facultySection.style.display = 'none';
            }
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            updateFacultyOptions();
        });
    </script>

</body>
</html>