// Game data - 30 puzzles with gender-related concepts
const puzzles = [
    // Level 1: GENDER
    {
        word: "GENDER",
        hint: "Socially constructed roles, behaviors, and identities",
        explanation: "Gender refers to the characteristics of women, men, girls and boys that are socially constructed. This includes norms, behaviors and roles associated with being a woman, man, girl or boy, as well as relationships with each other.",
        images: [
            "/FRONTEND/images/game4pic/GENDER/GENDER1.jpg",
            "/FRONTEND/images/game4pic/GENDER/GENDER2.webp",
            "/FRONTEND/images/game4pic/GENDER/GENDER3.png",  
            "/FRONTEND/images/game4pic/GENDER/GENDER4.avif",  
        ]
    },
    // Level 2: EQUITY
    {
        word: "EQUITY",
        hint: "Fairness and justice in treatment",
        explanation: "Gender equity means fairness of treatment for women and men, according to their respective needs. This may include equal treatment or treatment that is different but considered equivalent in terms of rights, benefits, obligations and opportunities.",
        images: [
            "/FRONTEND/images/game4pic/EQUITY/EQUITY1.webp",
            "/FRONTEND/images/game4pic/EQUITY/EQUITY2.jpg",
            "/FRONTEND/images/game4pic/EQUITY/EQUITY3.png",  
            "/FRONTEND/images/game4pic/EQUITY/EQUITY4.webp",  
        ]
    },
    // Level 3: EQUALITY
    {
        word: "EQUALITY",
        hint: "State of being equal in status, rights, and opportunities",
        explanation: "Gender equality means that women and men, and girls and boys, enjoy the same rights, resources, opportunities and protections. It does not require that girls and boys, or women and men, be the same, or that they be treated exactly alike.",
        images: [
            "/FRONTEND/images/game4pic/EQUALITY/EQUALITY1.jpg",
            "/FRONTEND/images/game4pic/EQUALITY/EQUALITY2.jpg",
            "/FRONTEND/images/game4pic/EQUALITY/EQUALITY3.jpg",
            "/FRONTEND/images/game4pic/EQUALITY/EQUALITY4.jpg"
        ]
    },
    // Level 4: STEREOTYPE
    {
        word: "STEREOTYPE",
        hint: "Oversimplified idea about a particular group of people",
        explanation: "Gender stereotypes are preconceived ideas whereby females and males are arbitrarily assigned characteristics and roles determined and limited by their gender.",
        images: [
            "/FRONTEND/images/game4pic/STEREOTYPE/STEREOTYPE1.jpg",
            "/FRONTEND/images/game4pic/STEREOTYPE/STEREOTYPE2.jpg",
            "/FRONTEND/images/game4pic/STEREOTYPE/STEREOTYPE3.jpg",
            "/FRONTEND/images/game4pic/STEREOTYPE/STEREOTYPE4.jpg"
        ]
    },
    // Level 5: IDENTITY
    {
        word: "IDENTITY",
        hint: "Who you are and how you see yourself",
        explanation: "Gender identity is each person's internal and individual experience of gender. It is their sense of being a woman, a man, both, neither, or anywhere along the gender spectrum.",
        images: [
            "/FRONTEND/images/game4pic/IDENTITY/IDENTITY1.jpg",
            "/FRONTEND/images/game4pic/IDENTITY/IDENTITY2.jpg",
            "/FRONTEND/images/game4pic/IDENTITY/IDENTITY3.jpg",
            "/FRONTEND/images/game4pic/IDENTITY/IDENTITY4.jpg"
        ]
    },
    // Level 6: INCLUSION
    {
        word: "INCLUSION",
        hint: "Practice of including people who might otherwise be excluded",
        explanation: "Gender inclusion means creating environments where people of all genders feel valued, respected, and have equal access to opportunities and resources.",
        images: [
            "/FRONTEND/images/game4pic/INCLUSION/INCLUSION1.jpg",
            "/FRONTEND/images/game4pic/INCLUSION/INCLUSION2.jpg",
            "/FRONTEND/images/game4pic/INCLUSION/INCLUSION3.jpg",
            "/FRONTEND/images/game4pic/INCLUSION/INCLUSION4.jpg"
        ]
    },
    // Level 7: DIVERSITY
    {
        word: "DIVERSITY",
        hint: "Variety of different identities and experiences",
        explanation: "Gender diversity refers to the inclusion of people of different gender identities and expressions, acknowledging that gender exists on a spectrum beyond just male and female.",
        images: [
            "/FRONTEND/images/game4pic/DIVERSITY/DIVERSITY1.jpg",
            "/FRONTEND/images/game4pic/DIVERSITY/DIVERSITY2.jpg",
            "/FRONTEND/images/game4pic/DIVERSITY/DIVERSITY3.jpg",
            "/FRONTEND/images/game4pic/DIVERSITY/DIVERSITY4.jpg"
        ]
    },
    // Level 8: EMPOWERMENT
    {
        word: "EMPOWERMENT",
        hint: "Process of becoming stronger and more confident",
        explanation: "Women's empowerment is the process of empowering women to take control of their lives, make their own choices, and have equal participation in society.",
        images: [
            "/FRONTEND/images/game4pic/EMPOWERMENT/EMPOWERMENT1.jpg",
            "/FRONTEND/images/game4pic/EMPOWERMENT/EMPOWERMENT2.jpg",
            "/FRONTEND/images/game4pic/EMPOWERMENT/EMPOWERMENT3.jpg",
            "/FRONTEND/images/game4pic/EMPOWERMENT/EMPOWERMENT4.jpg"
        ]
    },
    // Level 9: RESPECT
    {
        word: "RESPECT",
        hint: "Consideration and regard for others",
        explanation: "Gender respect means treating all people with dignity regardless of their gender identity or expression, and valuing their inherent worth as human beings.",
        images: [
            "/FRONTEND/images/game4pic/RESPECT/RESPECT1.jpg",
            "/FRONTEND/images/game4pic/RESPECT/RESPECT2.jpg",
            "/FRONTEND/images/game4pic/RESPECT/RESPECT3.jpg",
            "/FRONTEND/images/game4pic/RESPECT/RESPECT4.jpg"
        ]
    },
    // Level 10: JUSTICE
    {
        word: "JUSTICE",
        hint: "Fair treatment and moral rightness",
        explanation: "Gender justice is the concept of creating a world where people of all genders can live free from discrimination and have equal access to opportunities and resources.",
        images: [
            "/FRONTEND/images/game4pic/JUSTICE/JUSTICE1.jpg",
            "/FRONTEND/images/game4pic/JUSTICE/JUSTICE2.jpg",
            "/FRONTEND/images/game4pic/JUSTICE/JUSTICE3.jpg",
            "/FRONTEND/images/game4pic/JUSTICE/JUSTICE4.jpg"
        ]
    },
    // Level 11: RIGHTS
    {
        word: "RIGHTS",
        hint: "Legal, social, or ethical principles of freedom",
        explanation: "Women's rights are the rights and entitlements claimed for women and girls worldwide. These formed the basis for the women's rights movement in the 19th century.",
        images: [
            "/FRONTEND/images/game4pic/RIGHTS/RIGHTS1.jpg",
            "/FRONTEND/images/game4pic/RIGHTS/RIGHTS2.jpg",
            "/FRONTEND/images/game4pic/RIGHTS/RIGHTS3.jpg",
            "/FRONTEND/images/game4pic/RIGHTS/RIGHTS4.jpg"
        ]
    },
    // Level 12: LEADERSHIP
    {
        word: "LEADERSHIP",
        hint: "Action of leading a group or organization",
        explanation: "Women in leadership refers to the participation of women in leadership roles in various sectors, breaking gender barriers and stereotypes.",
        images: [
            "/FRONTEND/images/game4pic/LEADERSHIP/LEADERSHIP1.jpg",
            "/FRONTEND/images/game4pic/LEADERSHIP/LEADERSHIP2.jpg",
            "/FRONTEND/images/game4pic/LEADERSHIP/LEADERSHIP3.jpg",
            "/FRONTEND/images/game4pic/LEADERSHIP/LEADERSHIP4.jpg"
        ]
    },
    // Level 13: EDUCATION
    {
        word: "EDUCATION",
        hint: "Process of receiving or giving systematic instruction",
        explanation: "Girls' education is a strategic development priority that leads to more educated women who can participate in the labor force and contribute to economic growth.",
        images: [
            "/FRONTEND/images/game4pic/EDUCATION/EDUCATION1.jpg",
            "/FRONTEND/images/game4pic/EDUCATION/EDUCATION2.jpg",
            "/FRONTEND/images/game4pic/EDUCATION/EDUCATION3.jpg",
            "/FRONTEND/images/game4pic/EDUCATION/EDUCATION4.jpg"
        ]
    },
    // Level 14: HEALTH
    {
        word: "HEALTH",
        hint: "State of complete physical, mental and social well-being",
        explanation: "Women's health differs from that of men in many unique ways. Women's health is an example of population health, where health is defined by the World Health Organization.",
        images: [
            "/FRONTEND/images/game4pic/HEALTH/HEALTH1.jpg",
            "/FRONTEND/images/game4pic/HEALTH/HEALTH2.jpg",
            "/FRONTEND/images/game4pic/HEALTH/HEALTH3.jpg",
            "/FRONTEND/images/game4pic/HEALTH/HEALTH4.jpg"
        ]
    },
    // Level 15: SAFETY
    {
        word: "SAFETY",
        hint: "Condition of being protected from harm",
        explanation: "Women's safety involves creating environments where women can live free from violence, harassment, and discrimination in both public and private spaces.",
        images: [
            "/FRONTEND/images/game4pic/SAFETY/SAFETY1.jpg",
            "/FRONTEND/images/game4pic/SAFETY/SAFETY2.jpg",
            "/FRONTEND/images/game4pic/SAFETY/SAFETY3.jpg",
            "/FRONTEND/images/game4pic/SAFETY/SAFETY4.jpg"
        ]
    },
    // Level 16: VIOLENCE
    {
        word: "VIOLENCE",
        hint: "Behavior involving physical force intended to hurt",
        explanation: "Gender-based violence refers to harmful acts directed at an individual based on their gender. It is rooted in gender inequality and affects women disproportionately.",
        images: [
            "/FRONTEND/images/game4pic/VIOLENCE/VIOLENCE1.jpg",
            "/FRONTEND/images/game4pic/VIOLENCE/VIOLENCE2.jpg",
            "/FRONTEND/images/game4pic/VIOLENCE/VIOLENCE3.jpg",
            "/FRONTEND/images/game4pic/VIOLENCE/VIOLENCE4.jpg"
        ]
    },
    // Level 17: CONSENT
    {
        word: "CONSENT",
        hint: "Permission for something to happen or agreement",
        explanation: "Sexual consent is an agreement to participate in a sexual activity. Consent must be clear, enthusiastic, and ongoing throughout any sexual encounter.",
        images: [
            "/FRONTEND/images/game4pic/CONSENT/CONSENT1.jpg",
            "/FRONTEND/images/game4pic/CONSENT/CONSENT2.jpg",
            "/FRONTEND/images/game4pic/CONSENT/CONSENT3.jpg",
            "/FRONTEND/images/game4pic/CONSENT/CONSENT4.jpg"
        ]
    },
    // Level 18: INTERSECTIONALITY
    {
        word: "INTERSECTIONALITY",
        hint: "Overlapping of social identities and related systems",
        explanation: "Intersectionality is a framework for understanding how aspects of a person's social and political identities combine to create different modes of discrimination and privilege.",
        images: [
            "/FRONTEND/images/game4pic/INTERSECTIONALITY/INTERSECTIONALITY1.jpg",
            "/FRONTEND/images/game4pic/INTERSECTIONALITY/INTERSECTIONALITY2.jpg",
            "/FRONTEND/images/game4pic/INTERSECTIONALITY/INTERSECTIONALITY3.jpg",
            "/FRONTEND/images/game4pic/INTERSECTIONALITY/INTERSECTIONALITY4.jpg"
        ]
    },
    // Level 19: PATRIARCHY
    {
        word: "PATRIARCHY",
        hint: "Social system where men hold primary power",
        explanation: "Patriarchy is a social system in which men hold primary power and predominate in roles of political leadership, moral authority, and control of property.",
        images: [
            "/FRONTEND/images/game4pic/PATRIARCHY/PATRIARCHY1.jpg",
            "/FRONTEND/images/game4pic/PATRIARCHY/PATRIARCHY2.jpg",
            "/FRONTEND/images/game4pic/PATRIARCHY/PATRIARCHY3.jpg",
            "/FRONTEND/images/game4pic/PATRIARCHY/PATRIARCHY4.jpg"
        ]
    },
    // Level 20: FEMINISM
    {
        word: "FEMINISM",
        hint: "Advocacy of women's rights on the basis of equality",
        explanation: "Feminism is a range of social movements, political movements, and ideologies that aim to define and establish the political, economic, personal, and social equality of the sexes.",
        images: [
            "/FRONTEND/images/game4pic/FEMINISM/FEMINISM1.jpg",
            "/FRONTEND/images/game4pic/FEMINISM/FEMINISM2.jpg",
            "/FRONTEND/images/game4pic/FEMINISM/FEMINISM3.jpg",
            "/FRONTEND/images/game4pic/FEMINISM/FEMINISM4.jpg"
        ]
    },
    // Level 21: MASCULINITY
    {
        word: "MASCULINITY",
        hint: "Qualities or attributes regarded as characteristic of men",
        explanation: "Masculinity comprises socially defined attributes, behaviors, and roles associated with boys and men. Toxic masculinity refers to cultural norms that can be harmful to men, women, and society overall.",
        images: [
            "/FRONTEND/images/game4pic/MASCULINITY/MASCULINITY1.jpg",
            "/FRONTEND/images/game4pic/MASCULINITY/MASCULINITY2.jpg",
            "/FRONTEND/images/game4pic/MASCULINITY/MASCULINITY3.jpg",
            "/FRONTEND/images/game4pic/MASCULINITY/MASCULINITY4.jpg"
        ]
    },
    // Level 22: FEMININITY
    {
        word: "FEMININITY",
        hint: "Qualities or attributes regarded as characteristic of women",
        explanation: "Femininity is a set of attributes, behaviors, and roles generally associated with women and girls. Like masculinity, femininity is socially constructed but influenced by both cultural and biological factors.",
        images: [
            "/FRONTEND/images/game4pic/FEMININITY/FEMININITY1.jpg",
            "/FRONTEND/images/game4pic/FEMININITY/FEMININITY2.jpg",
            "/FRONTEND/images/game4pic/FEMININITY/FEMININITY3.jpg",
            "/FRONTEND/images/game4pic/FEMININITY/FEMININITY4.jpg"
        ]
    },
    // Level 23: EXPRESSION
    {
        word: "EXPRESSION",
        hint: "Way in which a person expresses their gender identity",
        explanation: "Gender expression refers to the external manifestation of one's gender identity, usually expressed through behavior, clothing, haircut, voice, or body characteristics.",
        images: [
            "/FRONTEND/images/game4pic/EXPRESSION/EXPRESSION1.jpg",
            "/FRONTEND/images/game4pic/EXPRESSION/EXPRESSION2.jpg",
            "/FRONTEND/images/game4pic/EXPRESSION/EXPRESSION3.jpg",
            "/FRONTEND/images/game4pic/EXPRESSION/EXPRESSION4.jpg"
        ]
    },
    // Level 24: NONBINARY
    {
        word: "NONBINARY",
        hint: "Gender identity that isn't exclusively male or female",
        explanation: "Non-binary gender is any gender identity that does not fit within the binary of male and female. Many non-binary people identify as being both male and female, or as falling completely outside these categories.",
        images: [
            "/FRONTEND/images/game4pic/NONBINARY/NONBINARY1.jpg",
            "/FRONTEND/images/game4pic/NONBINARY/NONBINARY2.jpg",
            "/FRONTEND/images/game4pic/NONBINARY/NONBINARY3.jpg",
            "/FRONTEND/images/game4pic/NONBINARY/NONBINARY4.jpg"
        ]
    },
    // Level 25: TRANSGENDER
    {
        word: "TRANSGENDER",
        hint: "People whose gender identity differs from sex assigned at birth",
        explanation: "Transgender people have a gender identity or gender expression that differs from the sex that they were assigned at birth. Some transgender people desire medical assistance to transition.",
        images: [
            "/FRONTEND/images/game4pic/TRANSGENDER/TRANSGENDER1.jpg",
            "/FRONTEND/images/game4pic/TRANSGENDER/TRANSGENDER2.jpg",
            "/FRONTEND/images/game4pic/TRANSGENDER/TRANSGENDER3.jpg",
            "/FRONTEND/images/game4pic/TRANSGENDER/TRANSGENDER4.jpg"
        ]
    },
    // Level 26: WORKPLACE
    {
        word: "WORKPLACE",
        hint: "Location where people work",
        explanation: "Gender equality in the workplace means providing equal opportunities, pay, and treatment for all employees regardless of their gender, and creating environments free from discrimination and harassment.",
        images: [
            "/FRONTEND/images/game4pic/WORKPLACE/WORKPLACE1.jpg",
            "/FRONTEND/images/game4pic/WORKPLACE/WORKPLACE2.jpg",
            "/FRONTEND/images/game4pic/WORKPLACE/WORKPLACE3.jpg",
            "/FRONTEND/images/game4pic/WORKPLACE/WORKPLACE4.jpg"
        ]
    },
    // Level 27: PARENTHOOD
    {
        word: "PARENTHOOD",
        hint: "State of being a parent",
        explanation: "Shared parenthood involves both parents taking equal responsibility for child-rearing, challenging traditional gender roles that often place disproportionate burden on mothers.",
        images: [
            "/FRONTEND/images/game4pic/PARENTHOOD/PARENTHOOD1.jpg",
            "/FRONTEND/images/game4pic/PARENTHOOD/PARENTHOOD2.jpg",
            "/FRONTEND/images/game4pic/PARENTHOOD/PARENTHOOD3.jpg",
            "/FRONTEND/images/game4pic/PARENTHOOD/PARENTHOOD4.jpg"
        ]
    },
    // Level 28: REPRESENTATION
    {
        word: "REPRESENTATION",
        hint: "Presence and portrayal of different groups in media",
        explanation: "Gender representation in media refers to how women, men, and non-binary people are depicted in television, film, advertising, and other media forms, and the impact these portrayals have on society.",
        images: [
            "/FRONTEND/images/game4pic/REPRESENTATION/REPRESENTATION1.jpg",
            "/FRONTEND/images/game4pic/REPRESENTATION/REPRESENTATION2.jpg",
            "/FRONTEND/images/game4pic/REPRESENTATION/REPRESENTATION3.jpg",
            "/FRONTEND/images/game4pic/REPRESENTATION/REPRESENTATION4.jpg"
        ]
    },
    // Level 29: ADVOCACY
    {
        word: "ADVOCACY",
        hint: "Public support for or recommendation of a particular cause",
        explanation: "Gender advocacy involves actively supporting and promoting gender equality through various means including education, policy change, and public awareness campaigns.",
        images: [
            "/FRONTEND/images/game4pic/ADVOCACY/ADVOCACY1.jpg",
            "/FRONTEND/images/game4pic/ADVOCACY/ADVOCACY2.jpg",
            "/FRONTEND/images/game4pic/ADVOCACY/ADVOCACY3.jpg",
            "/FRONTEND/images/game4pic/ADVOCACY/ADVOCACY4.jpg"
        ]
    },
    // Level 30: SOLIDARITY
    {
        word: "SOLIDARITY",
        hint: "Unity or agreement of feeling or action",
        explanation: "Gender solidarity involves people of all genders working together to achieve gender equality, recognizing that everyone benefits from a more equitable society.",
        images: [
            "/FRONTEND/images/game4pic/SOLIDARITY/SOLIDARITY1.jpg",
            "/FRONTEND/images/game4pic/SOLIDARITY/SOLIDARITY2.jpg",
            "/FRONTEND/images/game4pic/SOLIDARITY/SOLIDARITY3.jpg",
            "/FRONTEND/images/game4pic/SOLIDARITY/SOLIDARITY4.jpg"
        ]
    }
];

// Game state
let currentLevel = 1;
let currentPuzzle = null;
let selectedLetters = [];
let availableLetters = [];
let score = 0;
let hintsUsed = 0;
let timer;
let timeLeft = 60;
let gameActive = true;
let usedKeys = new Map();
let userRating = 0;
let currentTutorialSlide = 1;
const totalTutorialSlides = 7;

// DOM elements
const introductionScreen = document.getElementById('introduction-screen');
const learnMoreScreen = document.getElementById('learn-more-screen');
const gameScreen = document.getElementById('game-screen');
const resultsScreen = document.getElementById('results-screen');
const gameOverScreen = document.getElementById('game-over-screen');

const continueToGameBtn = document.getElementById('continue-to-game-btn');
const learnMoreFirstBtn = document.getElementById('learn-more-first-btn');
const backToIntroBtn = document.getElementById('back-to-intro-btn');
const hintBtn = document.getElementById('hint-btn');
const submitBtn = document.getElementById('submit-btn');
const giveUpBtn = document.getElementById('give-up-btn');
const deleteBtn = document.getElementById('delete-btn');
const nextPuzzleBtn = document.getElementById('next-puzzle-btn');
const backToMenuBtn = document.getElementById('back-to-menu-btn');
const playAgainBtn = document.getElementById('play-again-btn');
const gameOverMenuBtn = document.getElementById('game-over-menu-btn');
const submitFeedbackBtn = document.getElementById('submit-feedback-btn');
const skipFeedbackBtn = document.getElementById('skip-feedback-btn');

const levelIndicator = document.getElementById('level-indicator');
const levelBadge = document.getElementById('level-badge');
const scoreIndicator = document.getElementById('score-indicator');
const hintsIndicator = document.getElementById('hints-indicator');
const timerDisplay = document.getElementById('timer');
const levelProgress = document.getElementById('level-progress');
const puzzleContainer = document.getElementById('puzzle-container');
const answerLetters = document.getElementById('answer-letters');
const keyboard = document.getElementById('keyboard');
const hintText = document.getElementById('hint-text');
const finalScore = document.getElementById('final-score');
const scoreText = document.getElementById('score-text');
const resultsTitle = document.getElementById('results-title');
const conceptTitle = document.getElementById('concept-title');
const conceptExplanation = document.getElementById('concept-explanation');
const finalGameScore = document.getElementById('final-game-score');
const gameOverText = document.getElementById('game-over-text');

// Modal elements
const tutorialModal = document.getElementById('tutorial-modal');
const incorrectModal = document.getElementById('incorrect-modal');
const timeUpModal = document.getElementById('time-up-modal');
const noPointsModal = document.getElementById('no-points-modal');
const giveUpModal = document.getElementById('give-up-modal');
const feedbackModal = document.getElementById('feedback-modal');

// Event listeners
continueToGameBtn.addEventListener('click', showTutorial);
learnMoreFirstBtn.addEventListener('click', showLearnMore);
backToIntroBtn.addEventListener('click', showIntroduction);
hintBtn.addEventListener('click', showHint);
submitBtn.addEventListener('click', checkAnswer);
giveUpBtn.addEventListener('click', showGiveUpModal);
deleteBtn.addEventListener('click', deleteLastLetter);
nextPuzzleBtn.addEventListener('click', nextPuzzle);
backToMenuBtn.addEventListener('click', showIntroduction);
playAgainBtn.addEventListener('click', playAgain);
gameOverMenuBtn.addEventListener('click', showIntroduction);
submitFeedbackBtn.addEventListener('click', submitFeedback);
skipFeedbackBtn.addEventListener('click', skipFeedback);

// Star rating functionality
document.querySelectorAll('.star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = parseInt(this.getAttribute('data-rating'));
        userRating = rating;
        
        // Update star display
        const stars = this.parentElement.querySelectorAll('.star');
        stars.forEach((s, index) => {
            if (index < rating) {
                s.classList.add('active');
            } else {
                s.classList.remove('active');
            }
        });
    });
});

// Modal functions
function showModal(modal) {
    modal.classList.add('active');
}

function hideModal(modal) {
    modal.classList.remove('active');
}

function showIntroduction() {
    clearInterval(timer);
    gameActive = false;
    showScreen(introductionScreen);
}

function showLearnMore() {
    showScreen(learnMoreScreen);
}

function showScreen(screen) {
    // Hide all screens
    introductionScreen.classList.remove('active');
    learnMoreScreen.classList.remove('active');
    gameScreen.classList.remove('active');
    resultsScreen.classList.remove('active');
    gameOverScreen.classList.remove('active');
    
    // Show the requested screen
    screen.classList.add('active');
}

function showFeedbackModal() {
    userRating = 0;
    // Reset stars
    document.querySelectorAll('.star').forEach(star => {
        star.classList.remove('active');
    });
    showModal(feedbackModal);
}

// Database functions
async function saveScoreToDatabase(score, maxScore = 30) {
    try {
        const response = await fetch('/FRONTEND/php/game_handler.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `action=save_score&score=${score}&max_score=${maxScore}`
        });
        
        const result = await response.json();
        console.log('Score saved:', result);
        return result.success;
    } catch (error) {
        console.error('Error saving score:', error);
        return false;
    }
}

async function submitFeedback() {
    const feedbackText = document.querySelector('.feedback-textarea').value;
    
    try {
        // Save score first
        await saveScoreToDatabase(score);
        
        // In a real application, you would send feedback to a server
        console.log('User Rating:', userRating);
        console.log('User Feedback:', feedbackText);
        
        // Show thank you message
        alert('Thank you for your feedback! Your score has been saved.');
        
        hideModal(feedbackModal);
        showIntroduction();
    } catch (error) {
        console.error('Error submitting feedback:', error);
        alert('Thank you for your feedback!');
        hideModal(feedbackModal);
        showIntroduction();
    }
}

function skipFeedback() {
    // Save score even if skipping feedback
    saveScoreToDatabase(score).then(success => {
        if (success) {
            console.log('Score saved successfully');
        }
    });
    
    hideModal(feedbackModal);
    showIntroduction();
}

// Game functions
function startGame() {
    hideModal(tutorialModal);
    currentLevel = 1;
    score = 0;
    hintsUsed = 0;
    gameActive = true;
    shufflePuzzles();
    loadPuzzle();
    showScreen(gameScreen);
}

function playAgain() {
    currentLevel = 1;
    score = 0;
    hintsUsed = 0;
    gameActive = true;
    shufflePuzzles();
    loadPuzzle();
    showScreen(gameScreen);
}

function shufflePuzzles() {
    for (let i = puzzles.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [puzzles[i], puzzles[j]] = [puzzles[j], puzzles[i]];
    }
}

function loadPuzzle() {
    if (!gameActive) return;
    
    const puzzleIndex = (currentLevel - 1) % puzzles.length;
    currentPuzzle = puzzles[puzzleIndex];
    selectedLetters = [];
    usedKeys.clear();
    
    let baseLetters = currentPuzzle.word.split('');
    
    const extraLettersCount = Math.min(8, Math.floor(currentLevel / 2) + 3);
    for (let i = 0; i < extraLettersCount; i++) {
        const randomLetter = String.fromCharCode(65 + Math.floor(Math.random() * 26));
        baseLetters.push(randomLetter);
    }
    
    availableLetters = shuffleArray([...baseLetters]);
    hintsUsed = 0;
    timeLeft = 60;
    
    levelIndicator.textContent = currentLevel;
    levelBadge.textContent = currentLevel;
    scoreIndicator.textContent = score;
    hintsIndicator.textContent = hintsUsed;
    timerDisplay.textContent = timeLeft;
    timerDisplay.style.color = '#20c997';
    timerDisplay.classList.remove('pulse');
    hintText.textContent = `Hint: ${currentPuzzle.hint}`;
    
    // Update level progress bar
    const progressPercent = Math.min(100, Math.round((currentLevel - 1) / puzzles.length * 100));
    if (levelProgress) levelProgress.style.width = progressPercent + '%';
    
    clearInterval(timer);
    timer = setInterval(updateTimer, 1000);
    
    // Load puzzle images
    puzzleContainer.innerHTML = '';
    currentPuzzle.images.forEach(imageUrl => {
        const imageDiv = document.createElement('div');
        imageDiv.classList.add('puzzle-image');
        
        const img = document.createElement('img');
        img.src = imageUrl;
        img.alt = "Puzzle image";
        img.loading = "lazy";
        img.onerror = function() {
            // Fallback image if the original fails to load
            this.src = '/FRONTEND/images/game4pic/placeholder.jpg';
        };
        
        imageDiv.appendChild(img);
        puzzleContainer.appendChild(imageDiv);
    });
    
    // Create answer slots
    answerLetters.innerHTML = '';
    for (let i = 0; i < currentPuzzle.word.length; i++) {
        const letterDiv = document.createElement('div');
        letterDiv.classList.add('letter', 'empty');
        
        if (currentPuzzle.word.length > 10) {
            letterDiv.classList.add('x-small');
        } else if (currentPuzzle.word.length > 7) {
            letterDiv.classList.add('small');
        }
        
        letterDiv.dataset.index = i;
        answerLetters.appendChild(letterDiv);
    }
    
    // Create keyboard
    keyboard.innerHTML = '';
    availableLetters.forEach(letter => {
        const keyDiv = document.createElement('div');
        keyDiv.classList.add('key');
        keyDiv.textContent = letter;
        keyDiv.addEventListener('click', () => selectLetter(letter, keyDiv));
        keyboard.appendChild(keyDiv);
    });
}

function updateTimer() {
    if (!gameActive) return;
    
    timeLeft--;
    timerDisplay.textContent = timeLeft;
    
    if (timeLeft <= 10) {
        timerDisplay.style.color = '#ef4444';
        timerDisplay.classList.add('pulse');
    } else if (timeLeft <= 20) {
        timerDisplay.style.color = '#ffc107';
        timerDisplay.classList.add('pulse');
    } else if (timeLeft <= 40) {
        timerDisplay.style.color = '#06d6a0';
        timerDisplay.classList.remove('pulse');
    } else {
        timerDisplay.style.color = '#20c997';
        timerDisplay.classList.remove('pulse');
    }
    
    if (timeLeft <= 0) {
        clearInterval(timer);
        timeUp();
    }
}

function timeUp() {
    gameActive = false;
    showResults(false);
}

function endGame() {
    gameActive = false;
    clearInterval(timer);
    finalGameScore.textContent = score;
    gameOverText.textContent = `Your final score is ${score}. Great job learning about gender concepts!`;
    showScreen(gameOverScreen);
    
    // Save final score to database
    saveScoreToDatabase(score);
}

function selectLetter(letter, keyElement) {
    if (!gameActive) return;
    if (selectedLetters.length >= currentPuzzle.word.length) return;
    
    selectedLetters.push(letter);
    keyElement.classList.add('pressed', 'used');
    keyElement.style.pointerEvents = 'none';
    
    const emptySlots = document.querySelectorAll('.letter.empty');
    if (emptySlots.length > 0) {
        const slotIndex = currentPuzzle.word.length - emptySlots.length;
        emptySlots[0].textContent = letter;
        emptySlots[0].classList.remove('empty');
        emptySlots[0].classList.add('celebrate');
        
        usedKeys.set(slotIndex, keyElement);
        
        setTimeout(() => {
            emptySlots[0].classList.remove('celebrate');
        }, 500);
    }
}

function deleteLastLetter() {
    if (!gameActive) return;
    if (selectedLetters.length === 0) return;
    
    selectedLetters.pop();
    
    const filledSlots = document.querySelectorAll('.letter:not(.empty)');
    if (filledSlots.length > 0) {
        const lastSlot = filledSlots[filledSlots.length - 1];
        lastSlot.textContent = '';
        lastSlot.classList.add('empty');
        
        const slotIndex = currentPuzzle.word.length - filledSlots.length;
        const keyElement = usedKeys.get(slotIndex);
        if (keyElement) {
            keyElement.classList.remove('used');
            keyElement.classList.remove('pressed');
            keyElement.style.pointerEvents = 'auto';
            usedKeys.delete(slotIndex);
        }
    }
}

function checkAnswer() {
    if (!gameActive) return;
    
    const userAnswer = selectedLetters.join('');
    
    if (userAnswer === currentPuzzle.word) {
        clearInterval(timer);
        score += 1;
        showResults(true);
    } else {
        showModal(incorrectModal);
    }
}

function resetSelection() {
    selectedLetters = [];
    usedKeys.clear();
    
    const answerSlots = document.querySelectorAll('.letter');
    answerSlots.forEach(slot => {
        slot.textContent = '';
        slot.classList.add('empty');
        slot.classList.remove('celebrate');
    });
    
    const keys = document.querySelectorAll('.key');
    keys.forEach(key => {
        key.classList.remove('used');
        key.style.pointerEvents = 'auto';
    });
}

function showResults(isSuccess) {
    if (isSuccess) {
        resultsTitle.textContent = "Puzzle Complete!";
        finalScore.textContent = "+1";
        finalScore.classList.add('bump');
        scoreText.textContent = `You solved the puzzle! Your score is now ${score}.`;
        conceptTitle.textContent = currentPuzzle.word;
        conceptExplanation.textContent = currentPuzzle.explanation;
    } else {
        resultsTitle.textContent = "Puzzle Failed";
        finalScore.textContent = "+0";
        scoreText.textContent = `You didn't solve the puzzle. Your score is ${score}.`;
        conceptTitle.textContent = currentPuzzle.word;
        conceptExplanation.textContent = currentPuzzle.explanation;
    }
    showScreen(resultsScreen);
    setTimeout(() => finalScore.classList.remove('bump'), 700);
}

function nextPuzzle() {
    if (!gameActive) return;
    
    currentLevel++;
    if (currentLevel > puzzles.length) {
        endGame();
        return;
    }
    
    loadPuzzle();
    showScreen(gameScreen);
}

function showHint() {
    if (!gameActive) return;
    if (score <= 0) {
        showModal(noPointsModal);
        return;
    }
    
    hintsUsed++;
    score -= 1;
    
    scoreIndicator.textContent = score;
    hintsIndicator.textContent = hintsUsed;
    
    const additionalHints = [
        `The word has ${currentPuzzle.word.length} letters`,
        `The first letter is "${currentPuzzle.word[0]}"`,
        `The word relates to: ${currentPuzzle.explanation.substring(0, 100)}...`
    ];
    
    if (hintsUsed <= additionalHints.length) {
        hintText.textContent = `Extra Hint: ${additionalHints[hintsUsed - 1]}`;
    } else {
        hintBtn.disabled = true;
        hintBtn.textContent = "No More Hints";
    }
}

function showGiveUpModal() {
    if (!gameActive) return;
    
    clearInterval(timer);
    showModal(giveUpModal);
}

// Tutorial functions
function showTutorial() {
    // For now, skip tutorial and start game directly
    startGame();
}

// Utility function to shuffle array
function shuffleArray(array) {
    for (let i = array.length - 1; i > 0; i--) {
        const j = Math.floor(Math.random() * (i + 1));
        [array[i], array[j]] = [array[j], array[i]];
    }
    return array;
}

// Initialize game when page loads
document.addEventListener('DOMContentLoaded', function() {
    // Check if user is logged in
    checkLoginStatus();
});

function checkLoginStatus() {
    // Simple check - in a real app, you'd verify with the server
    const isLoggedIn = document.cookie.includes('student_logged_in=true') || 
                      sessionStorage.getItem('student_logged_in') === 'true';
    
    if (!isLoggedIn) {
        // Redirect to login or show message
        console.log('User not logged in');
        // For demo purposes, we'll continue anyway
    }
}

// Add CSS for the game elements
const style = document.createElement('style');
style.textContent = `
    .letter.celebrate {
        animation: celebrate 0.5s ease-in-out;
    }
    
    @keyframes celebrate {
        0% { transform: scale(1); }
        50% { transform: scale(1.2); }
        100% { transform: scale(1); }
    }
    
    .key.pressed {
        background-color: #4f46e5;
        color: white;
        transform: scale(0.95);
    }
    
    .key.used {
        opacity: 0.5;
        pointer-events: none;
    }
    
    .pulse {
        animation: pulse 1s infinite;
    }
    
    @keyframes pulse {
        0% { opacity: 1; }
        50% { opacity: 0.7; }
        100% { opacity: 1; }
    }
    
    .bump {
        animation: bump 0.7s ease-in-out;
    }
    
    @keyframes bump {
        0% { transform: scale(1); }
        50% { transform: scale(1.3); }
        100% { transform: scale(1); }
    }
    
    .star {
        cursor: pointer;
        font-size: 2rem;
        color: #ccc;
        transition: color 0.2s;
    }
    
    .star.active {
        color: #ffc107;
    }
    
    .star:hover {
        color: #ffc107;
    }
`;
document.head.appendChild(style);