// Student data from PHP
const studentData = document.getElementById('student-data');
const studentId = studentData ? studentData.dataset.studentId : null;
const studentName = studentData ? studentData.dataset.studentName : 'Student';
const studentNumber = studentData ? studentData.dataset.studentNumber : '';

// Game data with gender-related terms and definitions
const gameData = [
    // Level 1-3: Basic Gender Concepts
    { term: "Gender", definition: "Socially constructed roles, behaviors, and identities" },
    { term: "Sex", definition: "Biological characteristics including chromosomes and anatomy" },
    { term: "Feminism", definition: "Movement advocating for women's rights and equality" },
    { term: "Equality", definition: "State of being equal in status, rights, and opportunities" },
    { term: "Cisgender", definition: "Gender identity matches sex assigned at birth" },
    { term: "Transgender", definition: "Gender identity differs from sex assigned at birth" },
    { term: "Non-binary", definition: "Gender identity outside the male/female binary" },
    { term: "Gender Expression", definition: "How one presents gender through appearance and behavior" },
    
    // Level 4-6: Gender Identity
    { term: "Genderfluid", definition: "Gender identity that changes over time" },
    { term: "Agender", definition: "Person who does not identify with any gender" },
    { term: "Bigender", definition: "Person who identifies with two genders" },
    { term: "Genderqueer", definition: "Non-normative gender identity" },
    { term: "Two-Spirit", definition: "Indigenous North American gender-variant identity" },
    { term: "Gender Dysphoria", definition: "Distress from gender identity/sex mismatch" },
    { term: "Gender Euphoria", definition: "Comfort when gender expression aligns with identity" },
    { term: "Deadnaming", definition: "Using a trans person's birth name without consent" },
    
    // Level 7-9: Social Structures
    { term: "Intersectionality", definition: "How multiple identities create unique experiences" },
    { term: "Patriarchy", definition: "Social system where men hold primary power" },
    { term: "Heteronormativity", definition: "Assumption that heterosexuality is the default" },
    { term: "Queer Theory", definition: "Challenges categorical thinking about gender/sexuality" },
    { term: "Misogyny", definition: "Dislike of, contempt for, or prejudice against women" },
    { term: "Gender Spectrum", definition: "Concept that gender exists on a continuum" },
    { term: "Pronouns", definition: "Words used to refer to people in place of names" },
    { term: "Glass Ceiling", definition: "Unofficial barrier to advancement in a profession" },
    
    // Level 10-12: Advanced Concepts
    { term: "Male Gaze", definition: "Depiction of the world from a masculine perspective" },
    { term: "Toxic Masculinity", definition: "Cultural norms associated with harm to men and society" },
    { term: "Reproductive Justice", definition: "Right to have children, not have children, and parent" },
    { term: "Misgendering", definition: "Referring to someone with incorrect gender terms" },
    { term: "Performativity", definition: "Gender as constructed through repeated acts" },
    { term: "Heteropatriarchy", definition: "Social system privileging heterosexuality and men" },
    { term: "Cisnormativity", definition: "Assumption that cisgender identity is the norm" },
    { term: "Transphobia", definition: "Prejudice against transgender people" }
];

// Level configurations
const levelConfigs = [
    // Level 1-3: Basic (4 pairs, 60 seconds)
    { pairs: 4, time: 60, difficulty: "Basic" },
    { pairs: 4, time: 55, difficulty: "Basic" },
    { pairs: 4, time: 50, difficulty: "Basic" },
    
    // Level 4-6: Easy (6 pairs, 60 seconds)
    { pairs: 6, time: 60, difficulty: "Easy" },
    { pairs: 6, time: 55, difficulty: "Easy" },
    { pairs: 6, time: 50, difficulty: "Easy" },
    
    // Level 7-9: Medium (8 pairs, 70 seconds)
    { pairs: 8, time: 70, difficulty: "Medium" },
    { pairs: 8, time: 65, difficulty: "Medium" },
    { pairs: 8, time: 60, difficulty: "Medium" }
];

// Game state
let currentLevel = 1;
let cards = [];
let flippedCards = [];
let matchedPairs = 0;
let totalPairs = 0;
let score = 0;
let timeLeft = 60;
let timerInterval;
let canFlip = true;
let gameActive = false;
let totalPoints = 100;
let gameCost = 5;
let combo = 0;
let comboMultiplier = 1;
let achievements = [];
let powerups = {
    timeFreeze: { available: true, active: false, cost: 5 },
    reveal: { available: true, active: false, cost: 5 }
};

// Tutorial state
let currentStep = 1;
const totalSteps = 5;

// DOM elements
const welcomeScreen = document.getElementById('welcome-screen');
const gameScreen = document.getElementById('game-screen');
const levelCompleteScreen = document.getElementById('level-complete-screen');
const gameOverScreen = document.getElementById('game-over-screen');
const noPointsScreen = document.getElementById('no-points-screen');

// Modals
const tutorialModal = document.getElementById('tutorial-modal');
const conceptsModal = document.getElementById('concepts-modal');

const totalPointsDisplay = document.getElementById('total-points');
const playGameBtn = document.getElementById('play-game-btn');
const conceptsBtn = document.getElementById('concepts-btn');
const hintBtn = document.getElementById('hint-btn');
const shuffleBtn = document.getElementById('shuffle-btn');
const quitBtn = document.getElementById('quit-btn');
const nextLevelBtn = document.getElementById('next-level-btn');
const playAgainBtn = document.getElementById('play-again-btn');
const menuBtn = document.getElementById('menu-btn');
const backToMenuBtn = document.getElementById('back-to-menu-btn');
const backToMenuBtn2 = document.getElementById('back-to-menu-btn-2');

// Tutorial controls
const tutorialModalClose = document.getElementById('tutorial-modal-close');
const conceptsModalClose = document.getElementById('concepts-modal-close');
const prevStepBtn = document.getElementById('prev-step');
const nextStepBtn = document.getElementById('next-step');
const skipTutorialBtn = document.getElementById('skip-tutorial');

const scoreValue = document.getElementById('score-value');
const levelValue = document.getElementById('level-value');
const matchesValue = document.getElementById('matches-value');
const pointsValue = document.getElementById('points-value');
const levelTitle = document.getElementById('level-title');
const levelDesc = document.getElementById('level-desc');
const progressBar = document.getElementById('progress-bar');
const timerDisplay = document.getElementById('timer-value');
const timerContainer = document.getElementById('timer');
const cardsContainer = document.getElementById('cards-container');
const levelScore = document.getElementById('level-score');
const levelText = document.getElementById('level-text');
const levelFeedbackTitle = document.getElementById('level-feedback-title');
const levelFeedbackDesc = document.getElementById('level-feedback-desc');
const pointsEarned = document.getElementById('points-earned');
const comboBonus = document.getElementById('combo-bonus');
const finalScore = document.getElementById('final-score');
const finalText = document.getElementById('final-text');
const levelsCompleted = document.getElementById('levels-completed');
const totalScoreDisplay = document.getElementById('total-score');
const pointsEarnedTotal = document.getElementById('points-earned-total');
const performanceMessage = document.getElementById('performance-message');
const currentPoints = document.getElementById('current-points');
const comboCounter = document.getElementById('combo-counter');
const timeFreezePowerup = document.getElementById('time-freeze-powerup');
const revealPowerup = document.getElementById('reveal-powerup');
const achievementNotification = document.getElementById('achievement-notification');
const achievementIcon = document.getElementById('achievement-icon');
const achievementText = document.getElementById('achievement-text');
const unlockedContent = document.getElementById('unlocked-content');
const achievementsEarned = document.getElementById('achievements-earned');

// API Functions
async function checkSession() {
    try {
        // This stays in FRONTEND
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

async function saveGameScore(finalScore, levelsCompleted, totalTimeSpent) {
    const sessionValid = await checkSession();
    if (!sessionValid) return;
    
    try {
        const formData = new FormData();
        formData.append('action', 'save_score');
        formData.append('game_type', 'memory_match');
        formData.append('score', finalScore);
        formData.append('level_reached', levelsCompleted);
        formData.append('time_spent', totalTimeSpent);
        formData.append('hints_used', 0);

        console.log("🔄 Saving Memory Match score...", {
            score: finalScore,
            levels: levelsCompleted,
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
            console.error("❌ Server returned HTML instead of JSON. This might be a PHP error or 404.");
            throw new Error('Server returned HTML error page');
        }
        
        // Try to parse as JSON
        let result;
        try {
            result = JSON.parse(rawText);
        } catch (parseError) {
            console.error("❌ Failed to parse JSON. First 500 chars of response:", rawText.substring(0, 500));
            throw new Error(`Invalid JSON response from server`);
        }
        
        console.log('📥 Parsed server response:', result);
        
        if (result.success) {
            console.log('✅ Memory Match score saved successfully');
            showScoreConfirmation(finalScore);
        } else {
            console.error('❌ Server returned error:', result.error);
        }
    } catch (error) {
        console.error('❌ Error saving Memory Match score:', error.message);
        // Don't show the confirmation if save failed
        // showScoreConfirmation(finalScore);
    }
}

async function loadUserStats() {
    try {
        // FIXED: Changed to BACKEND folder
        const response = await fetch(`/BACKEND/student_game_api.php?action=get_game_stats&game_type=memory_match`);
        const result = await response.json();
        
        if (result.success && result.stats.length > 0) {
            const stats = result.stats[0];
            console.log('Memory Match user stats loaded:', stats);
        }
    } catch (error) {
        console.error('Failed to load Memory Match user stats:', error);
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



// Event listeners
function initializeEventListeners() {
    playGameBtn.addEventListener('click', showTutorialModal);
    conceptsBtn.addEventListener('click', showConceptsModal);
    hintBtn.addEventListener('click', showHint);
    shuffleBtn.addEventListener('click', shuffleCards);
    quitBtn.addEventListener('click', endGame);
    nextLevelBtn.addEventListener('click', nextLevel);
    playAgainBtn.addEventListener('click', startGame);
    menuBtn.addEventListener('click', () => {
        showScreen(welcomeScreen);
        updatePointsDisplay();
    });
    backToMenuBtn.addEventListener('click', () => {
        showScreen(welcomeScreen);
        updatePointsDisplay();
    });
    backToMenuBtn2.addEventListener('click', () => {
        showScreen(welcomeScreen);
        updatePointsDisplay();
    });
    timeFreezePowerup.addEventListener('click', activateTimeFreeze);
    revealPowerup.addEventListener('click', activateReveal);
    
    // Tutorial modal event listeners
    tutorialModalClose.addEventListener('click', () => {
        tutorialModal.classList.remove('active');
    });
    
    conceptsModalClose.addEventListener('click', () => {
        conceptsModal.classList.remove('active');
    });
    
    prevStepBtn.addEventListener('click', prevStep);
    nextStepBtn.addEventListener('click', nextStep);
    skipTutorialBtn.addEventListener('click', skipTutorial);
}

// Tutorial functions
function showTutorialModal() {
    currentStep = 1;
    updateTutorialStep();
    tutorialModal.classList.add('active');
}

function showConceptsModal() {
    conceptsModal.classList.add('active');
}

function updateTutorialStep() {
    // Hide all steps
    document.querySelectorAll('.tutorial-step').forEach(step => {
        step.classList.remove('active');
    });
    
    // Show current step
    document.getElementById(`step-${currentStep}`).classList.add('active');
    
    // Update step indicators
    document.querySelectorAll('.step-dot').forEach((dot, index) => {
        if (index + 1 === currentStep) {
            dot.classList.add('active');
        } else {
            dot.classList.remove('active');
        }
    });
    
    // Update button states
    prevStepBtn.disabled = currentStep === 1;
    nextStepBtn.textContent = currentStep === totalSteps ? 'Start Game' : 'Next';
}

function prevStep() {
    if (currentStep > 1) {
        currentStep--;
        updateTutorialStep();
    }
}

function nextStep() {
    if (currentStep < totalSteps) {
        currentStep++;
        updateTutorialStep();
    } else {
        // Start the game
        tutorialModal.classList.remove('active');
        startGame();
    }
}

function skipTutorial() {
    tutorialModal.classList.remove('active');
    startGame();
}

// Game functions
function startGame() {
    // Check if player has enough points
    if (totalPoints < gameCost) {
        currentPoints.textContent = totalPoints;
        showScreen(noPointsScreen);
        return;
    }
    
    // Deduct game cost
    totalPoints -= gameCost;
    updatePointsDisplay();
    
    // Reset game state
    currentLevel = 1;
    score = 0;
    gameActive = true;
    combo = 0;
    comboMultiplier = 1;
    
    // Reset power-ups
    resetPowerups();
    
    // Load first level
    loadLevel();
    
    // Show game screen
    showScreen(gameScreen);
}

function loadLevel() {
    // Reset level state
    cards = [];
    flippedCards = [];
    matchedPairs = 0;
    canFlip = true;
    
    // Get level configuration
    const levelConfig = levelConfigs[currentLevel - 1] || levelConfigs[levelConfigs.length - 1];
    totalPairs = levelConfig.pairs;
    timeLeft = levelConfig.time;
    
    // Calculate which cards to use for this level
    const startIndex = (currentLevel - 1) * 4;
    const levelData = gameData.slice(startIndex, startIndex + totalPairs);
    
    // If we don't have enough cards, use random ones
    if (levelData.length < totalPairs) {
        const shuffledGameData = [...gameData].sort(() => 0.5 - Math.random());
        levelData.push(...shuffledGameData.slice(0, totalPairs - levelData.length));
    }
    
    // Create card pairs
    levelData.forEach(item => {
        cards.push({
            type: 'term',
            content: item.term,
            id: item.term,
            matched: false
        });
        cards.push({
            type: 'definition',
            content: item.definition,
            id: item.term,
            matched: false
        });
    });
    
    // Shuffle cards
    shuffleCardsArray();
    
    // Update UI
    levelTitle.textContent = `Level ${currentLevel}: ${getLevelTitle(currentLevel)}`;
    levelDesc.textContent = getLevelDescription(currentLevel);
    levelValue.textContent = currentLevel;
    scoreValue.textContent = score;
    matchesValue.textContent = `0/${totalPairs}`;
    pointsValue.textContent = totalPoints;
    progressBar.style.width = '0%';
    timerDisplay.textContent = timeLeft;
    timerContainer.classList.remove('warning');
    comboCounter.textContent = '';
    comboCounter.classList.remove('combo-active');
    
    // Update grid layout based on number of cards
    updateGridLayout(totalPairs * 2);
    
    // Update power-up buttons
    updatePowerupButtons();
    
    // Render cards
    renderCards();
    
    // Start/resume timer
    startTimer();
    
    // Check for achievements
    checkAchievements();
}

function getLevelTitle(level) {
    if (level <= 3) return "Basic Gender Concepts";
    if (level <= 6) return "Gender Identity";
    if (level <= 9) return "Social Structures";
    return "Advanced Concepts";
}

function getLevelDescription(level) {
    if (level <= 3) return "Match these fundamental gender studies terms";
    if (level <= 6) return "Concepts related to how people experience their gender";
    if (level <= 9) return "Terms about how gender operates in society";
    return "More complex gender studies terminology";
}

function updateGridLayout(totalCards) {
    // Calculate optimal grid layout based on number of cards
    let columns;
    if (totalCards <= 8) columns = 4;
    else if (totalCards <= 12) columns = 4;
    else if (totalCards <= 16) columns = 4;
    else if (totalCards <= 20) columns = 5;
    else columns = 5;
    
    cardsContainer.style.gridTemplateColumns = `repeat(${columns}, 1fr)`;
    
    // Adjust card size based on number of cards
    const cardHeight = totalCards > 20 ? '120px' : '130px';
    document.querySelectorAll('.card').forEach(card => {
        card.style.height = cardHeight;
    });
}

function shuffleCardsArray() {
    for (let i = cards.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [cards[i], cards[j]] = [cards[j], cards[i]];
    }
}

function renderCards() {
    cardsContainer.innerHTML = '';
    
    cards.forEach((card, index) => {
        const cardElement = document.createElement('div');
        cardElement.classList.add('card');
        cardElement.dataset.index = index;
        
        if (card.matched) {
            cardElement.classList.add('matched');
            cardElement.classList.add('flipped');
        }
        
        cardElement.innerHTML = `
            <div class="card-inner">
                <div class="card-front">
                    <i class="fas fa-question-circle"></i>
                </div>
                <div class="card-back">
                    <div class="card-term">${card.type === 'term' ? card.content : ''}</div>
                    <div class="card-definition">${card.type === 'definition' ? card.content : ''}</div>
                    <div class="card-logo">
                        Gender Flip Cards
                    </div>
                </div>
            </div>
        `;
        
        cardElement.addEventListener('click', () => flipCard(cardElement, index));
        cardsContainer.appendChild(cardElement);
    });
}

function flipCard(cardElement, index) {
    // Check if we can flip this card
    if (!canFlip || !gameActive || cardElement.classList.contains('flipped') || cards[index].matched) {
        return;
    }
    
    // Flip the card
    cardElement.classList.add('flipped');
    flippedCards.push(index);
    
    // Check if we have two cards flipped
    if (flippedCards.length === 2) {
        canFlip = false;
        
        // Check for match
        const firstIndex = flippedCards[0];
        const secondIndex = flippedCards[1];
        const firstCard = cards[firstIndex];
        const secondCard = cards[secondIndex];
        
        if (firstCard.id === secondCard.id && firstCard.type !== secondCard.type) {
            // Match found
            cards[firstIndex].matched = true;
            cards[secondIndex].matched = true;
            matchedPairs++;
            
            // Update combo
            combo++;
            if (combo >= 3) {
                comboMultiplier = Math.min(5, Math.floor(combo / 2));
                comboCounter.textContent = `COMBO x${comboMultiplier}!`;
                comboCounter.classList.add('combo-active');
            }
            
            // Calculate points with combo multiplier
            const basePoints = 10;
            const points = basePoints * comboMultiplier;
            
            // Update score and add time
            score += points;
            timeLeft += 5; // Add 5 seconds for each match
            if (timeLeft > 99) timeLeft = 99; // Cap at 99 seconds
            
            // Update UI
            scoreValue.textContent = score;
            matchesValue.textContent = `${matchedPairs}/${totalPairs}`;
            progressBar.style.width = `${(matchedPairs / totalPairs) * 100}%`;
            
            // Mark cards as matched and keep them flipped
            document.querySelector(`.card[data-index="${firstIndex}"]`).classList.add('matched');
            document.querySelector(`.card[data-index="${secondIndex}"]`).classList.add('matched');
            
            // Reset flipped cards
            flippedCards = [];
            canFlip = true;
            
            // Check if level is complete
            if (matchedPairs === totalPairs) {
                completeLevel();
            }
        } else {
            // No match - reset combo
            combo = 0;
            comboMultiplier = 1;
            comboCounter.textContent = '';
            comboCounter.classList.remove('combo-active');
            
            // No match - flip cards back and shuffle after a delay
            setTimeout(() => {
                document.querySelector(`.card[data-index="${firstIndex}"]`).classList.remove('flipped');
                document.querySelector(`.card[data-index="${secondIndex}"]`).classList.remove('flipped');
                flippedCards = [];
                
                // Shuffle unmatched cards
                shuffleUnmatchedCards();
                
                canFlip = true;
            }, 1000);
        }
    }
}

function shuffleUnmatchedCards() {
    // Get indices of unmatched cards
    const unmatchedIndices = [];
    const unmatchedCards = [];
    
    cards.forEach((card, index) => {
        if (!card.matched) {
            unmatchedIndices.push(index);
            unmatchedCards.push(card);
        }
    });
    
    // Shuffle the unmatched cards
    for (let i = unmatchedCards.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [unmatchedCards[i], unmatchedCards[j]] = [unmatchedCards[j], unmatchedCards[i]];
    }
    
    // Update the main cards array with shuffled unmatched cards
    unmatchedIndices.forEach((index, i) => {
        cards[index] = unmatchedCards[i];
    });
    
    // Re-render the cards with shuffle animation
    renderCards();
}

function startTimer() {
    clearInterval(timerInterval);
    
    timerInterval = setInterval(() => {
        if (!gameActive || powerups.timeFreeze.active) return;
        
        timeLeft--;
        timerDisplay.textContent = timeLeft;
        
        // Add warning style when time is low
        if (timeLeft <= 10) {
            timerContainer.classList.add('warning');
        } else {
            timerContainer.classList.remove('warning');
        }
        
        // Check if time has run out
        if (timeLeft <= 0) {
            endGame();
        }
    }, 1000);
}

function showHint() {
    if (!gameActive || totalPoints < 1) return;
    
    // Deduct points for hint
    totalPoints -= 1;
    pointsValue.textContent = totalPoints;
    
    // Find two unmatched cards that would form a pair
    let termIndex = -1;
    let definitionIndex = -1;
    
    for (let i = 0; i < cards.length; i++) {
        if (!cards[i].matched && cards[i].type === 'term') {
            termIndex = i;
            // Find matching definition
            for (let j = 0; j < cards.length; j++) {
                if (!cards[j].matched && cards[j].type === 'definition' && cards[j].id === cards[i].id) {
                    definitionIndex = j;
                    break;
                }
            }
            if (definitionIndex !== -1) break;
        }
    }
    
    // Briefly show both cards
    if (termIndex !== -1 && definitionIndex !== -1) {
        const termCard = document.querySelector(`.card[data-index="${termIndex}"]`);
        const definitionCard = document.querySelector(`.card[data-index="${definitionIndex}"]`);
        
        termCard.classList.add('flipped');
        definitionCard.classList.add('flipped');
        
        setTimeout(() => {
            termCard.classList.remove('flipped');
            definitionCard.classList.remove('flipped');
        }, 1500);
    }
}

function shuffleCards() {
    if (!gameActive) return;
    
    // Flip all unmatched cards back
    const unmatchedCards = Array.from(cardsContainer.children).filter(card => 
        !card.classList.contains('matched')
    );
    
    unmatchedCards.forEach(card => {
        card.classList.remove('flipped');
    });
    
    // Clear any flipped cards
    flippedCards = [];
    
    // Shuffle the cards
    shuffleCardsArray();
    
    // Re-render cards
    renderCards();
}

function completeLevel() {
    gameActive = false;
    clearInterval(timerInterval);
    
    // Calculate level score and points earned
    const levelBonus = currentLevel * 20;
    const timeBonus = Math.floor(timeLeft / 5);
    const comboBonusValue = combo * 2;
    const levelScoreValue = 50 + levelBonus + timeBonus + comboBonusValue;
    const pointsEarnedValue = 10 + Math.floor(levelScoreValue / 10);
    
    score += levelScoreValue;
    totalPoints += pointsEarnedValue;
    
    // Update level complete screen
    levelScore.textContent = `+${levelScoreValue}`;
    levelText.textContent = `Level ${currentLevel} Complete!`;
    pointsEarned.textContent = pointsEarnedValue;
    comboBonus.textContent = comboBonusValue;
    finalScore.textContent = score;
    
    // Show unlocked content
    showUnlockedContent();
    
    // Provide feedback based on performance
    if (timeLeft > timeLeft / 2) {
        levelFeedbackTitle.textContent = "Excellent!";
        levelFeedbackDesc.textContent = "You completed the level with plenty of time to spare!";
    } else if (timeLeft > timeLeft / 4) {
        levelFeedbackTitle.textContent = "Great Job!";
        levelFeedbackDesc.textContent = "You finished with a good amount of time remaining.";
    } else {
        levelFeedbackTitle.textContent = "Close Call!";
        levelFeedbackDesc.textContent = "You finished just in time! The next level will be more challenging.";
    }
    
    // Show level complete screen after a short delay
    setTimeout(() => {
        showScreen(levelCompleteScreen);
    }, 1000);
}

function nextLevel() {
    currentLevel++;
    gameActive = true;
    
    // Replenish some resources every few levels
    if (currentLevel % 3 === 0) {
        resetPowerups();
    }
    
    loadLevel();
    showScreen(gameScreen);
}

function endGame() {
    gameActive = false;
    clearInterval(timerInterval);
    
    // Calculate total time spent (approximate)
    const totalTimeSpent = (currentLevel * 60) - timeLeft;
    
    // Save score to database
    saveGameScore(score, currentLevel - 1, totalTimeSpent);
    
    // Calculate points earned in this game
    const pointsEarnedThisGame = totalPoints - (100 - gameCost); // Calculate how many points were earned
    
    // Update game over screen
    finalText.textContent = "Time's Up!";
    levelsCompleted.textContent = currentLevel - 1;
    totalScoreDisplay.textContent = score;
    pointsEarnedTotal.textContent = pointsEarnedThisGame > 0 ? pointsEarnedThisGame : 0;
    
    // Show achievements earned
    showAchievementsEarned();
    
    // Performance message
    if (currentLevel >= 10) {
        performanceMessage.textContent = "Outstanding! You have extensive knowledge of gender studies concepts.";
    } else if (currentLevel >= 5) {
        performanceMessage.textContent = "Great job! You have a solid understanding of gender studies.";
    } else if (currentLevel >= 2) {
        performanceMessage.textContent = "Good effort! Keep learning to improve your knowledge.";
    } else {
        performanceMessage.textContent = "Getting started! Practice more to improve your score.";
    }
    
    // Update points display
    updatePointsDisplay();
    
    showScreen(gameOverScreen);
}

function updatePointsDisplay() {
    totalPointsDisplay.textContent = totalPoints;
}

function showScreen(screen) {
    // Hide all screens
    welcomeScreen.classList.remove('active');
    gameScreen.classList.remove('active');
    levelCompleteScreen.classList.remove('active');
    gameOverScreen.classList.remove('active');
    noPointsScreen.classList.remove('active');
    
    // Show the requested screen
    screen.classList.add('active');
}

// Power-up functions
function activateTimeFreeze() {
    if (!powerups.timeFreeze.available || !gameActive || totalPoints < powerups.timeFreeze.cost) return;
    
    // Deduct points
    totalPoints -= powerups.timeFreeze.cost;
    pointsValue.textContent = totalPoints;
    
    powerups.timeFreeze.active = true;
    powerups.timeFreeze.available = false;
    updatePowerupButtons();
    
    // Visual feedback
    timeFreezePowerup.style.background = 'rgba(100, 200, 255, 0.5)';
    
    setTimeout(() => {
        powerups.timeFreeze.active = false;
        timeFreezePowerup.style.background = '';
    }, 5000);
}

function activateReveal() {
    if (!powerups.reveal.available || !gameActive || totalPoints < powerups.reveal.cost) return;
    
    // Deduct points
    totalPoints -= powerups.reveal.cost;
    pointsValue.textContent = totalPoints;
    
    powerups.reveal.active = true;
    powerups.reveal.available = false;
    updatePowerupButtons();
    
    // Visual feedback
    revealPowerup.style.background = 'rgba(255, 255, 100, 0.5)';
    
    // Flip all cards temporarily
    const allCards = Array.from(cardsContainer.children);
    allCards.forEach(card => {
        if (!card.classList.contains('matched')) {
            card.classList.add('flipped');
        }
    });
    
    setTimeout(() => {
        // Flip unmatched cards back
        allCards.forEach(card => {
            if (!card.classList.contains('matched')) {
                card.classList.remove('flipped');
            }
        });
        
        powerups.reveal.active = false;
        revealPowerup.style.background = '';
    }, 3000);
}

function updatePowerupButtons() {
    timeFreezePowerup.classList.toggle('disabled', !powerups.timeFreeze.available);
    revealPowerup.classList.toggle('disabled', !powerups.reveal.available);
}

function resetPowerups() {
    powerups.timeFreeze.available = true;
    powerups.reveal.available = true;
    updatePowerupButtons();
}

// Achievement system
function checkAchievements() {
    const newAchievements = [];
    
    // Level-based achievements
    if (currentLevel >= 5 && !achievements.includes('level5')) {
        newAchievements.push({ icon: '<i class="fas fa-star"></i>', text: 'Reached Level 5!' });
        achievements.push('level5');
    }
    if (currentLevel >= 10 && !achievements.includes('level10')) {
        newAchievements.push({ icon: '<i class="fas fa-trophy"></i>', text: 'Reached Level 10!' });
        achievements.push('level10');
    }
    
    // Score-based achievements
    if (score >= 500 && !achievements.includes('score500')) {
        newAchievements.push({ icon: '<i class="fas fa-coins"></i>', text: 'Scored 500 Points!' });
        achievements.push('score500');
    }
    if (score >= 1000 && !achievements.includes('score1000')) {
        newAchievements.push({ icon: '<i class="fas fa-gem"></i>', text: 'Scored 1000 Points!' });
        achievements.push('score1000');
    }
    
    // Combo achievements
    if (comboMultiplier >= 3 && !achievements.includes('combo3')) {
        newAchievements.push({ icon: '<i class="fas fa-fire"></i>', text: '3x Combo!' });
        achievements.push('combo3');
    }
    if (comboMultiplier >= 5 && !achievements.includes('combo5')) {
        newAchievements.push({ icon: '<i class="fas fa-bolt"></i>', text: '5x Combo!' });
        achievements.push('combo5');
    }
    
    // Show new achievements
    newAchievements.forEach((achievement, index) => {
        setTimeout(() => {
            showAchievement(achievement.icon, achievement.text);
        }, index * 1500);
    });
}

function showAchievement(icon, text) {
    achievementIcon.innerHTML = icon;
    achievementText.textContent = text;
    achievementNotification.classList.add('show');
    
    setTimeout(() => {
        achievementNotification.classList.remove('show');
    }, 3000);
}

function showUnlockedContent() {
    unlockedContent.innerHTML = '';
    
    if (currentLevel === 5) {
        unlockedContent.innerHTML = '<p><i class="fas fa-tada"></i> Unlocked Medium Difficulty!</p>';
    } else if (currentLevel === 10) {
        unlockedContent.innerHTML = '<p><i class="fas fa-tada"></i> Unlocked Hard Difficulty!</p>';
    } else if (currentLevel % 3 === 0) {
        unlockedContent.innerHTML = '<p><i class="fas fa-sparkles"></i> All Power-ups Replenished!</p>';
    }
}

function showAchievementsEarned() {
    achievementsEarned.innerHTML = '';
    
    if (achievements.length > 0) {
        let html = '<h3>Achievements Earned:</h3><ul>';
        achievements.forEach(achievement => {
            // This is a simplified version - in a real game, you'd have a mapping
            // between achievement IDs and their display names
            html += `<li>${achievement}</li>`;
        });
        html += '</ul>';
        achievementsEarned.innerHTML = html;
    }
}

// Initialize the game when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    initializeEventListeners();
    loadUserStats();
    
    // Check session every 5 minutes
    setInterval(checkSession, 5 * 60 * 1000);
});