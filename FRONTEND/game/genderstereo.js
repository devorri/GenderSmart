// Game data - statements with their correct answers and intensity levels
const gameData = [
    // Easy scenarios (Level 1)
    { statement: "Enjoys spending weekends fixing things around the house and watching basketball games.", answer: "male", intensity: 1 },
    { statement: "Loves baking cupcakes and decorating them for friends' birthdays.", answer: "female", intensity: 1 },
    { statement: "Prefers staying home and reading fashion magazines during free time.", answer: "neutral", intensity: 1 },
    { statement: "Helps cook dinner for the family and experiments with new recipes.", answer: "neutral", intensity: 1 },
    { statement: "Likes playing online games and doing outdoor adventures.", answer: "neutral", intensity: 1 },
    { statement: "Spends time shopping for clothes and giving fashion advice to friends.", answer: "female", intensity: 1 },
    { statement: "Paints walls, repairs broken items, and enjoys DIY projects.", answer: "neutral", intensity: 1 },
    { statement: "Enjoys watching romantic movies and writing poems about love.", answer: "female", intensity: 1 },
    { statement: "Chooses blue as a favorite color and collects sports jerseys.", answer: "male", intensity: 1 },
    { statement: "Helps take care of pets and enjoys spending time with family.", answer: "neutral", intensity: 1 },

    // Medium scenarios (Level 2)
    { statement: "Prefers action movies with lots of explosions over romantic comedies.", answer: "male", intensity: 2 },
    { statement: "Enjoys chatting with friends about emotions and relationships.", answer: "female", intensity: 2 },
    { statement: "Always buys the newest tech gadgets and enjoys building PCs.", answer: "male", intensity: 2 },
    { statement: "Can manage multiple tasks while listening to music and chatting.", answer: "neutral", intensity: 2 },
    { statement: "Enjoys trying new challenges even when the outcome is uncertain.", answer: "male", intensity: 2 },
    { statement: "Takes time to review small details when completing school projects.", answer: "neutral", intensity: 2 },
    { statement: "Feels motivated in competitions and enjoys being the best.", answer: "male", intensity: 2 },
    { statement: "Avoids conflict and tries to maintain peace among peers.", answer: "neutral", intensity: 2 },
    { statement: "Often interrupts discussions to share opinions.", answer: "male", intensity: 2 },
    { statement: "Tends to apologize quickly, even when not at fault.", answer: "female", intensity: 2 },

    // Hard scenarios (Level 3)
    { statement: "Sometimes struggles to distinguish colors in detailed art projects.", answer: "male", intensity: 3 },
    { statement: "Can identify perfumes and scents more easily than others.", answer: "female", intensity: 3 },
    { statement: "Writes with the left hand and often bumps elbows with others.", answer: "male", intensity: 3 },
    { statement: "Family members say people in their family live long lives.", answer: "female", intensity: 3 },
    { statement: "Learns best with visual and structured routines.", answer: "neutral", intensity: 3 },
    { statement: "Experiences mood swings and seeks emotional support often.", answer: "female", intensity: 3 },
    { statement: "Solves puzzles quickly and enjoys 3D modeling.", answer: "male", intensity: 3 },
    { statement: "Writes stories fluently and expresses ideas creatively.", answer: "female", intensity: 3 },
    { statement: "Negotiates for better outcomes confidently.", answer: "male", intensity: 3 },
    { statement: "Uses words like 'maybe' or 'I think' during discussions.", answer: "neutral", intensity: 3 },

    // Very Hard scenarios (Level 4)
    { statement: "Often takes on projects without full preparation, trusting intuition.", answer: "male", intensity: 4 },
    { statement: "Doubts own performance even after positive results.", answer: "female", intensity: 4 },
    { statement: "Prefers working alone on research tasks to focus.", answer: "male", intensity: 4 },
    { statement: "Enjoys group work for idea sharing and teamwork.", answer: "female", intensity: 4 },
    { statement: "Volunteers to speak in front of the group even without prep.", answer: "male", intensity: 4 },
    { statement: "Asks for help when a topic isn't understood.", answer: "female", intensity: 4 },
    { statement: "Talks frequently in meetings to ensure points are heard.", answer: "male", intensity: 4 },
    { statement: "Listens carefully and summarizes everyone's ideas.", answer: "female", intensity: 4 },
    { statement: "Takes credit when projects succeed.", answer: "male", intensity: 4 },
    { statement: "Credits teamwork or luck for success.", answer: "female", intensity: 4 },

    // Controversial scenarios (Level 5)
    { statement: "Students debate whether one gender performs better in math contests.", answer: "neutral", intensity: 5 },
    { statement: "People argue about who makes better leaders — men or women.", answer: "neutral", intensity: 5 },
    { statement: "Classmates debate who has a stronger sex drive between genders.", answer: "neutral", intensity: 5 },
    { statement: "A survey asks which gender is more loyal in relationships.", answer: "neutral", intensity: 5 },
    { statement: "An influencer criticizes media pressures on appearance by gender.", answer: "neutral", intensity: 5 },
    { statement: "A study questions which gender faces more work pressure.", answer: "neutral", intensity: 5 },
    { statement: "Career data shows one gender has more freedom in job choices.", answer: "neutral", intensity: 5 },
    { statement: "Discussions arise on how society limits each gender differently.", answer: "neutral", intensity: 5 },
    { statement: "Students argue if one gender is naturally more competitive.", answer: "neutral", intensity: 5 },
    { statement: "Classroom debates whether one gender is naturally more cooperative.", answer: "neutral", intensity: 5 }
];

// Game state
let gameState = {
    score: 0,
    timeLeft: 180, // 3 minutes
    currentStatement: null,
    answered: 0,
    correct: 0,
    currentIntensity: 1,
    timer: null,
    gameActive: false,
    currentStreak: 0,
    maxStreak: 0,
    autoAdvanceTimeout: null,
    usedStatements: new Set()
};

// Tutorial state
let tutorialState = {
    currentStep: 1,
    totalSteps: 5
};

// Feedback state
let feedbackState = {
    rating: 0,
    selectedTypes: []
};

// API Functions
async function checkSession() {
    try {
        const response = await fetch('/FRONTEND/check_session.php');
        const result = await response.json();
        
        if (!result.valid) {
            alert('Your session has expired. Please login again.');
            window.location.href = '/FRONTEND/login.php';
            return false;
        }
        return true;
    } catch (error) {
        console.error('Session check failed:', error);
        return true;
    }
}

async function saveGameScore(finalScore, questionsAnswered, accuracy, totalTimeSpent) {
    const sessionValid = await checkSession();
    if (!sessionValid) return;
    
    try {
        const formData = new FormData();
        formData.append('action', 'save_score');
        formData.append('game_type', 'gender_quiz');
        formData.append('score', finalScore);
        formData.append('level_reached', 1); // This game doesn't have levels
        formData.append('time_spent', totalTimeSpent);
        formData.append('hints_used', 0);

        console.log("🔄 Saving Gender Quiz score...", {
            score: finalScore,
            questions: questionsAnswered,
            accuracy: accuracy,
            time: totalTimeSpent
        });
        
        const response = await fetch('/BACKEND/student_game_api.php', {
            method: 'POST',
            body: formData
        });
        
        // Get the raw response text first
        const rawText = await response.text();
        console.log("📥 Raw server response:", rawText);
        
        // Check if response looks like HTML (error page)
        if (rawText.trim().startsWith('<!') || rawText.includes('<html') || rawText.includes('<br />')) {
            console.error("❌ Server returned HTML instead of JSON.");
            throw new Error('Server returned HTML error page');
        }
        
        // Try to parse as JSON
        let result;
        try {
            result = JSON.parse(rawText);
        } catch (parseError) {
            console.error("❌ Failed to parse JSON. First 500 chars:", rawText.substring(0, 500));
            throw new Error(`Invalid JSON response from server`);
        }
        
        console.log('📥 Gender Quiz save response:', result);
        
        if (result.success) {
            console.log('✅ Gender Quiz score saved successfully');
            showScoreConfirmation(finalScore);
        } else {
            console.error('❌ Failed to save Gender Quiz score:', result.error);
        }
    } catch (error) {
        console.error('❌ Error saving Gender Quiz score:', error.message);
        // Continue with the game even if save fails
    }
}

function showScoreConfirmation(score) {
    const confirmation = document.createElement('div');
    confirmation.className = 'score-saved-notification';
    confirmation.innerHTML = `
        <i class="fas fa-check-circle"></i>
        Score of ${score} saved successfully!
    `;
    document.body.appendChild(confirmation);
    
    setTimeout(() => {
        confirmation.remove();
    }, 3000);
}

async function loadUserStats() {
    try {
        const response = await fetch(`/BACKEND/student_game_api.php?action=get_game_stats&game_type=gender_quiz`);
        const result = await response.json();
        
        if (result.success && result.stats.length > 0) {
            const stats = result.stats[0];
            console.log('Gender Quiz user stats loaded:', stats);
        }
    } catch (error) {
        console.error('Failed to load Gender Quiz user stats:', error);
    }
}

// DOM elements
const startScreen = document.getElementById('start-screen');
const gameScreen = document.getElementById('game-screen');
const gameOverScreen = document.getElementById('game-over-screen');
const thankYouScreen = document.getElementById('thank-you-screen');
const startBtn = document.getElementById('start-btn');
const endBtn = document.getElementById('end-btn');
const playAgainBtn = document.getElementById('restart-btn');
const tyPlayAgainBtn = document.getElementById('ty-play-again');
const tyMainMenuBtn = document.getElementById('ty-main-menu');
const statementEl = document.getElementById('statement');
const scoreEl = document.querySelector('.score');
const timerEl = document.querySelector('.timer');
const intensityLevelEl = document.querySelector('.intensity-level');
const feedbackEl = document.getElementById('feedback');
const progressEl = document.getElementById('progress');
const finalScoreEl = document.getElementById('final-score');
const statementsAnsweredEl = document.getElementById('questions-answered');
const accuracyEl = document.getElementById('accuracy');
const streakEl = document.querySelector('.streak');
const options = document.querySelectorAll('.option');
const intensityDots = document.querySelectorAll('.intensity-dot');

// Thank you screen elements
const tyFinalScoreEl = document.getElementById('ty-final-score');
const tyQuestionsAnsweredEl = document.getElementById('ty-questions-answered');
const tyAccuracyEl = document.getElementById('ty-accuracy');

// Modal elements
const whyMattersBtn = document.getElementById('why-matters-btn');
const whatLearnBtn = document.getElementById('what-learn-btn');
const purposeBtn = document.getElementById('purpose-btn');
const mechanicsBtn = document.getElementById('mechanics-btn');

const whyMattersModal = document.getElementById('why-matters-modal');
const whatLearnModal = document.getElementById('what-learn-modal');
const purposeModal = document.getElementById('purpose-modal');
const mechanicsModal = document.getElementById('mechanics-modal');
const tutorialModal = document.getElementById('tutorial-modal');
const resultModal = document.getElementById('result-modal');

const closeModalButtons = document.querySelectorAll('.close-modal');

// Tutorial elements
const tutorialSteps = document.querySelectorAll('.tutorial-step');
const tutorialDots = document.querySelectorAll('.tutorial-dot');
const prevTutorialBtn = document.getElementById('prev-tutorial');
const nextTutorialBtn = document.getElementById('next-tutorial');
const startGameBtn = document.getElementById('start-game-btn');

// Result modal elements
const resultIconEl = document.getElementById('result-icon');
const resultTitleEl = document.getElementById('result-title');
const resultDescriptionEl = document.getElementById('result-description');
const modalFinalScoreEl = document.getElementById('modal-final-score');
const modalQuestionsAnsweredEl = document.getElementById('modal-questions-answered');
const modalAccuracyEl = document.getElementById('modal-accuracy');
const stars = document.querySelectorAll('.star');
const feedbackTypes = document.querySelectorAll('.feedback-type');
const feedbackSubmitBtn = document.getElementById('feedback-submit');

// Show specific screen
function showScreen(screenId) {
    // Hide all screens
    startScreen.style.display = 'none';
    gameScreen.style.display = 'none';
    gameOverScreen.style.display = 'none';
    thankYouScreen.style.display = 'none';
    
    // Show the requested screen
    document.getElementById(screenId).style.display = 'block';
}

// Initialize game
function initGame() {
    // Show the start screen initially
    showScreen('start-screen');
    
    // Add event listeners for buttons
    startBtn.addEventListener('click', startTutorial);
    endBtn.addEventListener('click', endGame);
    playAgainBtn.addEventListener('click', startGame);
    tyPlayAgainBtn.addEventListener('click', startGame);
    tyMainMenuBtn.addEventListener('click', showMainMenu);

    // Info modal buttons
    whyMattersBtn.addEventListener('click', () => showModal('why-matters-modal'));
    whatLearnBtn.addEventListener('click', () => showModal('what-learn-modal'));
    purposeBtn.addEventListener('click', () => showModal('purpose-modal'));
    mechanicsBtn.addEventListener('click', () => showModal('mechanics-modal'));

    // Close modal buttons
    closeModalButtons.forEach(button => {
        button.addEventListener('click', closeModal);
    });

    // Close modal when clicking outside
    document.querySelectorAll('.modal').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                closeModal();
            }
        });
    });

    // Option selection
    options.forEach(option => {
        option.addEventListener('click', selectOption);
    });

    // Tutorial event listeners
    prevTutorialBtn.addEventListener('click', prevTutorialStep);
    nextTutorialBtn.addEventListener('click', nextTutorialStep);
    startGameBtn.addEventListener('click', startGameAfterTutorial);

    // Tutorial dot navigation
    tutorialDots.forEach(dot => {
        dot.addEventListener('click', function() {
            const step = parseInt(this.dataset.step);
            goToTutorialStep(step);
        });
    });

    // Feedback event listeners
    stars.forEach(star => {
        star.addEventListener('click', setRating);
    });

    feedbackTypes.forEach(type => {
        type.addEventListener('click', toggleFeedbackType);
    });

    feedbackSubmitBtn.addEventListener('click', submitFeedback);

    // Load user stats
    loadUserStats();
}

// Show main menu
function showMainMenu() {
    showScreen('start-screen');
}

// Modal functions
function showModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.style.display = 'flex';
    }
}

function closeModal() {
    document.querySelectorAll('.modal').forEach(modal => {
        modal.style.display = 'none';
    });
}

// Tutorial functions
function startTutorial() {
    tutorialState.currentStep = 1;
    updateTutorialDisplay();
    showModal('tutorial-modal');
}

function updateTutorialDisplay() {
    // Update steps
    tutorialSteps.forEach(step => {
        step.classList.remove('active');
    });
    document.getElementById(`tutorial-step-${tutorialState.currentStep}`).classList.add('active');
    
    // Update dots
    tutorialDots.forEach(dot => {
        dot.classList.remove('active');
    });
    document.querySelector(`.tutorial-dot[data-step="${tutorialState.currentStep}"]`).classList.add('active');
    
    // Update buttons
    prevTutorialBtn.disabled = tutorialState.currentStep === 1;
    
    if (tutorialState.currentStep === tutorialState.totalSteps) {
        nextTutorialBtn.style.display = 'none';
        startGameBtn.style.display = 'inline-block';
    } else {
        nextTutorialBtn.style.display = 'inline-block';
        startGameBtn.style.display = 'none';
    }
}

function prevTutorialStep() {
    if (tutorialState.currentStep > 1) {
        tutorialState.currentStep--;
        updateTutorialDisplay();
    }
}

function nextTutorialStep() {
    if (tutorialState.currentStep < tutorialState.totalSteps) {
        tutorialState.currentStep++;
        updateTutorialDisplay();
    }
}

function goToTutorialStep(step) {
    tutorialState.currentStep = step;
    updateTutorialDisplay();
}

function startGameAfterTutorial() {
    closeModal();
    startGame();
}

// Start the game
function startGame() {
    resetGameState();
    showScreen('game-screen');
    
    updateIntensityDisplay();
    nextStatement();
    startTimer();
}

// Reset game state
function resetGameState() {
    gameState.score = 0;
    gameState.timeLeft = 180;
    gameState.answered = 0;
    gameState.correct = 0;
    gameState.currentIntensity = 1;
    gameState.gameActive = true;
    gameState.currentStreak = 0;
    gameState.maxStreak = 0;
    gameState.usedStatements.clear();
    
    updateScore();
    updateTimer();
    updateStreak();
}

// Start the timer
function startTimer() {
    clearInterval(gameState.timer);
    gameState.timer = setInterval(() => {
        gameState.timeLeft--;
        updateTimer();
        
        if (gameState.timeLeft <= 0) {
            endGame();
        }
    }, 1000);
}

// Update timer display
function updateTimer() {
    timerEl.textContent = gameState.timeLeft;
    
    // Update progress bar
    const progressPercent = (180 - gameState.timeLeft) / 180 * 100;
    progressEl.style.width = `${progressPercent}%`;
    
    // Change color as time runs out
    if (gameState.timeLeft <= 30) {
        timerEl.style.color = '#ff5252';
    } else if (gameState.timeLeft <= 60) {
        timerEl.style.color = '#ffeb3b';
    } else {
        timerEl.style.color = 'white';
    }
}

// Update score display
function updateScore() {
    scoreEl.textContent = gameState.score;
}

// Update streak display
function updateStreak() {
    streakEl.textContent = gameState.currentStreak;
    
    // Add pulse animation for streaks of 3 or more
    if (gameState.currentStreak >= 3) {
        streakEl.classList.add('pulse');
    } else {
        streakEl.classList.remove('pulse');
    }
}

// Update intensity display
function updateIntensityDisplay() {
    const intensityLabels = ['Easy', 'Medium', 'Hard', 'Very Hard', 'Controversial'];
    intensityLevelEl.textContent = intensityLabels[gameState.currentIntensity - 1];
    
    // Update intensity dots
    intensityDots.forEach(dot => {
        if (parseInt(dot.dataset.level) <= gameState.currentIntensity) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
}

// Get a random statement based on current intensity
function getRandomStatement() {
    // If we've used all statements, reset the used set
    if (gameState.usedStatements.size >= gameData.length) {
        gameState.usedStatements.clear();
    }
    
    // Filter available statements by current intensity
    let availableStatements = gameData.filter(item => 
        item.intensity === gameState.currentIntensity && 
        !gameState.usedStatements.has(item.statement)
    );
    
    // If no statements available at current intensity, use any unused statement
    if (availableStatements.length === 0) {
        availableStatements = gameData.filter(item => 
            !gameState.usedStatements.has(item.statement)
        );
    }
    
    // If still no statements available, reset the used set
    if (availableStatements.length === 0) {
        gameState.usedStatements.clear();
        availableStatements = gameData.filter(item => 
            item.intensity === gameState.currentIntensity
        );
    }
    
    const randomIndex = Math.floor(Math.random() * availableStatements.length);
    const selectedStatement = availableStatements[randomIndex];
    gameState.usedStatements.add(selectedStatement.statement);
    
    return selectedStatement;
}

// Display next statement
function nextStatement() {
    // Clear any existing auto-advance timeout
    if (gameState.autoAdvanceTimeout) {
        clearTimeout(gameState.autoAdvanceTimeout);
    }
    
    // Reset UI state
    options.forEach(option => {
        option.classList.remove('selected', 'correct', 'incorrect');
    });
    feedbackEl.textContent = '';
    
    // Get and display new statement
    gameState.currentStatement = getRandomStatement();
    statementEl.textContent = gameState.currentStatement.statement;
    
    // Increase intensity every 5 correct answers
    if (gameState.correct > 0 && gameState.correct % 5 === 0 && gameState.currentIntensity < 5) {
        gameState.currentIntensity++;
        updateIntensityDisplay();
    }
}

// Handle option selection
function selectOption(e) {
    if (!gameState.gameActive) return;
    
    const selectedOption = e.currentTarget;
    const selectedValue = selectedOption.dataset.value;
    
    // Mark selected option
    options.forEach(option => {
        option.classList.remove('selected');
    });
    selectedOption.classList.add('selected');
    
    // Check if correct
    const isCorrect = selectedValue === gameState.currentStatement.answer;
    
    if (isCorrect) {
        selectedOption.classList.add('correct');
        gameState.score += 1; // 1 point per correct answer
        gameState.correct++;
        gameState.currentStreak++;
        
        // Update max streak if needed
        if (gameState.currentStreak > gameState.maxStreak) {
            gameState.maxStreak = gameState.currentStreak;
        }
        
        feedbackEl.textContent = "Correct! +1 point";
        feedbackEl.style.color = "#4caf50";
    } else {
        selectedOption.classList.add('incorrect');
        gameState.currentStreak = 0;
        
        // Highlight correct option
        options.forEach(option => {
            if (option.dataset.value === gameState.currentStatement.answer) {
                option.classList.add('correct');
            }
        });
        
        feedbackEl.textContent = "Incorrect!";
        feedbackEl.style.color = "#f44336";
    }
    
    gameState.answered++;
    updateScore();
    updateStreak();
    
    // Auto-advance to next statement after a brief delay
    gameState.autoAdvanceTimeout = setTimeout(() => {
        nextStatement();
    }, 1500);
}

// Determine stereotype level based on score
function getStereotypeLevel(score) {
    if (score >= 25) return {
        level: "Highly Stereotypical",
        message: "You have a strong awareness of common gender stereotypes!",
        color: "#ff5252",
        icon: "🎯"
    };
    if (score >= 20) return {
        level: "Very Stereotypical", 
        message: "You're quite familiar with gender stereotypes in our society.",
        color: "#ff9800",
        icon: "🧠"
    };
    if (score >= 15) return {
        level: "Moderately Stereotypical",
        message: "You recognize many common gender stereotypes.",
        color: "#ffeb3b",
        icon: "🌟"
    };
    if (score >= 10) return {
        level: "Somewhat Stereotypical",
        message: "You're aware of some gender stereotypes but not all.",
        color: "#8bc34a",
        icon: "📚"
    };
    return {
        level: "Minimally Stereotypical",
        message: "You don't seem to adhere strongly to gender stereotypes.",
        color: "#4caf50",
        icon: "🌱"
    };
}

// End the game
function endGame() {
    gameState.gameActive = false;
    clearInterval(gameState.timer);
    
    // Clear any pending auto-advance
    if (gameState.autoAdvanceTimeout) {
        clearTimeout(gameState.autoAdvanceTimeout);
    }
    
    // Calculate accuracy and time spent
    const accuracy = gameState.answered > 0 ? Math.round((gameState.correct / gameState.answered) * 100) : 0;
    const totalTimeSpent = 180 - gameState.timeLeft; // 3 minutes minus time left
    
    // Save score to database
    saveGameScore(gameState.score, gameState.answered, accuracy, totalTimeSpent);
    
    // Update final stats
    finalScoreEl.textContent = gameState.score;
    statementsAnsweredEl.textContent = gameState.answered;
    accuracyEl.textContent = `${accuracy}%`;
    
    // Show game over screen
    showScreen('game-over-screen');
    
    // Show result modal after a brief delay
    setTimeout(showResultModal, 1000);
}

// Show result modal with stereotype level
function showResultModal() {
    // Calculate accuracy
    const accuracy = gameState.answered > 0 ? Math.round((gameState.correct / gameState.answered) * 100) : 0;
    
    // Update modal stats
    modalFinalScoreEl.textContent = gameState.score;
    modalQuestionsAnsweredEl.textContent = gameState.answered;
    modalAccuracyEl.textContent = `${accuracy}%`;
    
    // Determine stereotype level
    const stereotypeResult = getStereotypeLevel(gameState.score);
    resultTitleEl.textContent = stereotypeResult.level;
    resultDescriptionEl.textContent = stereotypeResult.message;
    resultIconEl.textContent = stereotypeResult.icon;
    
    // Reset feedback state
    feedbackState.rating = 0;
    feedbackState.selectedTypes = [];
    
    // Reset UI
    stars.forEach(star => {
        star.classList.remove('active');
    });
    
    feedbackTypes.forEach(type => {
        type.classList.remove('selected');
    });
    
    // Show modal
    showModal('result-modal');
}

// Set star rating
function setRating(e) {
    const rating = parseInt(e.target.dataset.rating);
    feedbackState.rating = rating;
    
    // Update star display
    stars.forEach(star => {
        const starRating = parseInt(star.dataset.rating);
        if (starRating <= rating) {
            star.classList.add('active');
        } else {
            star.classList.remove('active');
        }
    });
}

// Toggle feedback type
function toggleFeedbackType(e) {
    const type = e.target.dataset.type;
    const index = feedbackState.selectedTypes.indexOf(type);
    
    if (index === -1) {
        feedbackState.selectedTypes.push(type);
        e.target.classList.add('selected');
    } else {
        feedbackState.selectedTypes.splice(index, 1);
        e.target.classList.remove('selected');
    }
}

// Submit feedback
function submitFeedback() {
    // Calculate accuracy
    const accuracy = gameState.answered > 0 ? Math.round((gameState.correct / gameState.answered) * 100) : 0;
    
    // Log feedback data (in a real app, send to server)
    console.log('Feedback submitted:', {
        rating: feedbackState.rating,
        types: feedbackState.selectedTypes,
        score: gameState.score,
        answered: gameState.answered,
        accuracy: accuracy,
        maxStreak: gameState.maxStreak,
        finalIntensity: gameState.currentIntensity
    });
    
    // Close modal
    closeModal();
    
    // Show thank you screen
    showThankYouScreen();
}

// Show thank you screen
function showThankYouScreen() {
    // Calculate accuracy
    const accuracy = gameState.answered > 0 ? Math.round((gameState.correct / gameState.answered) * 100) : 0;
    
    // Update thank you screen stats
    tyFinalScoreEl.textContent = gameState.score;
    tyQuestionsAnsweredEl.textContent = gameState.answered;
    tyAccuracyEl.textContent = `${accuracy}%`;
    
    // Show thank you screen
    showScreen('thank-you-screen');
    
    // Create confetti effect
    createConfetti();
}

// Create confetti effect
function createConfetti() {
    const colors = ['#ffeb3b', '#ff6b6b', '#4caf50', '#2196f3', '#9c27b0'];
    const confettiCount = 50;
    
    for (let i = 0; i < confettiCount; i++) {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        confetti.style.left = Math.random() * 100 + 'vw';
        confetti.style.background = colors[Math.floor(Math.random() * colors.length)];
        confetti.style.animationDelay = Math.random() * 2 + 's';
        document.body.appendChild(confetti);
        
        // Remove confetti after animation
        setTimeout(() => {
            confetti.remove();
        }, 3000);
    }
}

// Initialize the game when page loads
document.addEventListener('DOMContentLoaded', initGame);