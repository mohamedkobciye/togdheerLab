<?php
// C:\xampp\htdocs\togdheerLab\quizzes\quiz.php
$pageTitle = "Quiz Center";
require_once '../includes/db_connect.php';

// Check if fetching questions via AJAX
if (isset($_GET['action']) && $_GET['action'] === 'get_questions') {
    $subject_id = isset($_GET['subject_id']) ? (int)$_GET['subject_id'] : 1;
    try {
        $stmt = $pdo->prepare("SELECT id, question, option_a, option_b, option_c, option_d, correct_option, explanation FROM quiz_questions WHERE subject_id = ? ORDER BY RAND() LIMIT 5");
        $stmt->execute([$subject_id]);
        $questions = $stmt->fetchAll();
        header('Content-Type: application/json');
        echo json_encode($questions);
    } catch(Exception $e) {
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(['error' => $e->getMessage()]);
    }
    exit();
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5" id="quiz-heading">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">Virtual Quiz Center</h1>
        <p class="lead text-muted">Test your concepts. Pass with 60% or higher to earn your downloadable certificate of merit.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- 1. SETUP QUIZ CARD -->
            <div class="card border-0 shadow-sm glass-card p-5" id="setupCard">
                <h3 class="font-weight-bold mb-4 text-center">Quiz Registration</h3>
                <div class="mb-4">
                    <label class="form-label font-weight-bold">Student Full Name</label>
                    <input type="text" id="studentName" class="form-control form-control-lg" placeholder="Enter your name for the certificate...">
                </div>
                <div class="mb-4">
                    <label class="form-label font-weight-bold">Select Laboratory Subject</label>
                    <select id="subjectSelect" class="form-select form-select-lg">
                        <option value="1">Physics</option>
                        <option value="2">Chemistry</option>
                        <option value="3">Biology</option>
                        <option value="4">Mathematics</option>
                    </select>
                </div>
                <button class="btn btn-grad btn-lg w-100 py-3" id="startQuizBtn"><i class="bi bi-play-fill me-1"></i> Start Challenge</button>
            </div>

            <!-- 2. QUIZ RUNNING CARD -->
            <div class="card border-0 shadow-sm glass-card p-5 d-none" id="quizCard">
                <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
                    <span class="badge bg-success fs-6" id="subjectBadge" style="background-color: var(--primary-color) !important;">Physics</span>
                    <div class="fs-5 fw-bold text-danger"><i class="bi bi-stopwatch-fill me-1"></i> <span id="timerVal">03:00</span></div>
                </div>

                <div class="progress mb-4" style="height: 8px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 20%; background-color: var(--primary-color) !important;" id="quizProgress"></div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold mb-3" id="questionNum">Question 1 of 5</h5>
                    <h4 class="font-weight-bold mb-4" id="questionText">What is the unit of resistance?</h4>
                </div>

                <!-- Multiple choice options list -->
                <div class="d-flex flex-column gap-3 mb-4">
                    <button class="btn btn-outline-custom text-start py-3 px-4 option-btn" data-option="A" onclick="selectOption('A')">
                        <strong>A.</strong> <span id="optAText">Option A</span>
                    </button>
                    <button class="btn btn-outline-custom text-start py-3 px-4 option-btn" data-option="B" onclick="selectOption('B')">
                        <strong>B.</strong> <span id="optBText">Option B</span>
                    </button>
                    <button class="btn btn-outline-custom text-start py-3 px-4 option-btn" data-option="C" onclick="selectOption('C')">
                        <strong>C.</strong> <span id="optCText">Option C</span>
                    </button>
                    <button class="btn btn-outline-custom text-start py-3 px-4 option-btn" data-option="D" onclick="selectOption('D')">
                        <strong>D.</strong> <span id="optDText">Option D</span>
                    </button>
                </div>

                <div class="d-flex justify-content-between">
                    <button class="btn btn-secondary px-4 py-2" id="prevBtn" disabled>Previous</button>
                    <button class="btn btn-grad px-4 py-2" id="nextBtn">Next & Submit</button>
                </div>
            </div>

            <!-- 3. QUIZ RESULTS CARD -->
            <div class="card border-0 shadow-sm glass-card p-5 d-none text-center" id="resultCard">
                <h2 class="font-weight-bold mb-4 text-success" id="resultHeader" style="color: var(--primary-color) !important;">Challenge Completed!</h2>
                <p class="lead mb-4">Here is your scientific evaluation report:</p>

                <!-- Statistics circle -->
                <div class="row justify-content-center mb-4">
                    <div class="col-md-6">
                        <div class="p-4 rounded glass-panel border border-light-subtle">
                            <h1 class="display-3 font-weight-bold text-success mb-2" id="resultScore">80%</h1>
                            <p class="text-muted mb-0"><span id="correctCount">4</span> correct answers out of 5</p>
                        </div>
                    </div>
                </div>

                <div id="certificateWrapper" class="d-none">
                    <p class="text-muted small mb-4">Congratulations! Enter your name below and download your certificate.</p>
                    <!-- HTML5 canvas for Certificate -->
                    <div class="border rounded shadow-sm p-2 mb-4 bg-white d-flex align-items-center justify-content-center" style="overflow-x:auto;">
                        <canvas id="certificateCanvas" width="650" height="460" style="max-width: 100%; border: 1px solid #ddd;"></canvas>
                    </div>
                    <button class="btn btn-grad btn-lg px-5 mb-4" id="downloadCertBtn"><i class="bi bi-cloud-arrow-down-fill me-1"></i> Download PNG Certificate</button>
                </div>

                <div id="failWrapper" class="d-none">
                    <div class="alert alert-danger mb-4">You did not achieve the 60% passing mark. Please try again!</div>
                </div>

                <button class="btn btn-outline-custom mt-3" onclick="resetChallenge()"><i class="bi bi-arrow-clockwise"></i> Try Another Challenge</button>
            </div>

        </div>
    </div>
</div>

<script>
let questions = [];
let currentQuestionIndex = 0;
let userAnswers = {};
let timerInterval = null;
let secondsLeft = 180; // 3 minutes
let userName = '';
let subjectName = '';

const setupCard = document.getElementById('setupCard');
const quizCard = document.getElementById('quizCard');
const resultCard = document.getElementById('resultCard');

document.getElementById('startQuizBtn').addEventListener('click', () => {
    userName = document.getElementById('studentName').value.trim();
    if (!userName) {
        showToast("Please enter your name for the record.", "warning");
        return;
    }

    const select = document.getElementById('subjectSelect');
    const subjId = select.value;
    subjectName = select.options[select.selectedIndex].text;
    document.getElementById('subjectBadge').innerText = subjectName;

    // Fetch questions
    fetch(`?action=get_questions&subject_id=${subjId}`)
        .then(res => res.json())
        .then(data => {
            if (data.error) {
                showToast("Failed to fetch questions.", "error");
                return;
            }
            questions = data;
            if (questions.length === 0) {
                showToast("No quiz questions available for this subject.", "info");
                return;
            }
            startQuiz();
        });
});

function startQuiz() {
    setupCard.classList.add('d-none');
    quizCard.classList.remove('d-none');
    
    currentQuestionIndex = 0;
    userAnswers = {};
    secondsLeft = 180;
    
    renderQuestion();
    startTimer();
}

function startTimer() {
    updateTimerDisplay();
    timerInterval = setInterval(() => {
        secondsLeft--;
        updateTimerDisplay();
        if (secondsLeft <= 0) {
            clearInterval(timerInterval);
            submitQuiz();
        }
    }, 1000);
}

function updateTimerDisplay() {
    const mins = Math.floor(secondsLeft / 60);
    const secs = secondsLeft % 60;
    document.getElementById('timerVal').innerText = `${mins.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
}

function renderQuestion() {
    const q = questions[currentQuestionIndex];
    document.getElementById('questionNum').innerText = `Question ${currentQuestionIndex + 1} of ${questions.length}`;
    document.getElementById('questionText').innerText = q.question;
    
    document.getElementById('optAText').innerText = q.option_a;
    document.getElementById('optBText').innerText = q.option_b;
    document.getElementById('optCText').innerText = q.option_c;
    document.getElementById('optDText').innerText = q.option_d;

    // Reset option styling
    document.querySelectorAll('.option-btn').forEach(btn => {
        btn.classList.remove('active', 'btn-success', 'text-white');
        btn.classList.add('btn-outline-custom');
        
        const opt = btn.getAttribute('data-option');
        if (userAnswers[currentQuestionIndex] === opt) {
            btn.classList.add('active', 'btn-success', 'text-white');
            btn.classList.remove('btn-outline-custom');
        }
    });

    // Progress bar
    const prog = ((currentQuestionIndex + 1) / questions.length) * 100;
    document.getElementById('quizProgress').style.width = `${prog}%`;

    // Buttons
    document.getElementById('prevBtn').disabled = currentQuestionIndex === 0;
    document.getElementById('nextBtn').innerText = currentQuestionIndex === questions.length - 1 ? 'Submit Answers' : 'Next';
}

function selectOption(opt) {
    userAnswers[currentQuestionIndex] = opt;
    renderQuestion();
}

document.getElementById('prevBtn').addEventListener('click', () => {
    if (currentQuestionIndex > 0) {
        currentQuestionIndex--;
        renderQuestion();
    }
});

document.getElementById('nextBtn').addEventListener('click', () => {
    if (currentQuestionIndex < questions.length - 1) {
        currentQuestionIndex++;
        renderQuestion();
    } else {
        submitQuiz();
    }
});

function submitQuiz() {
    clearInterval(timerInterval);
    
    let correct = 0;
    questions.forEach((q, idx) => {
        if (userAnswers[idx] === q.correct_option) {
            correct++;
        }
    });

    const percent = Math.round((correct / questions.length) * 100);
    
    quizCard.classList.add('d-none');
    resultCard.classList.remove('d-none');

    document.getElementById('resultScore').innerText = `${percent}%`;
    document.getElementById('correctCount').innerText = correct;

    if (percent >= 60) {
        document.getElementById('certificateWrapper').classList.remove('d-none');
        document.getElementById('failWrapper').classList.add('d-none');
        drawCertificate(percent);
    } else {
        document.getElementById('failWrapper').classList.remove('d-none');
        document.getElementById('certificateWrapper').classList.add('d-none');
    }
}

function drawCertificate(percent) {
    const canvas = document.getElementById('certificateCanvas');
    const ctx = canvas.getContext('2d');

    // Background border & styles
    ctx.fillStyle = '#fff';
    ctx.fillRect(0, 0, canvas.width, canvas.height);

    ctx.strokeStyle = '#1558A0';
    ctx.lineWidth = 14;
    ctx.strokeRect(7, 7, canvas.width - 14, canvas.height - 14);

    ctx.strokeStyle = '#14305F';
    ctx.lineWidth = 2;
    ctx.strokeRect(20, 20, canvas.width - 40, canvas.height - 40);

    // Decorative corner items
    ctx.fillStyle = '#1558A0';
    ctx.fillRect(20, 20, 30, 30);
    ctx.fillRect(canvas.width - 50, 20, 30, 30);
    ctx.fillRect(20, canvas.height - 50, 30, 30);
    ctx.fillRect(canvas.width - 50, canvas.height - 50, 30, 30);

    // School Logo (Draw simple SVG or custom styling placeholder)
    const logoImg = new Image();
    logoImg.src = '<?php echo BASE; ?>/assets/images/logo/orbit.png';
    logoImg.onload = function() {
        ctx.drawImage(logoImg, canvas.width / 2 - 35, 45, 70, 70);
        
        // Write school name & title
        ctx.fillStyle = '#14305F';
        ctx.font = '900 18px Outfit, sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('ORBIT INTERNATIONAL COLLEGE', canvas.width / 2, 145);

        ctx.fillStyle = '#222';
        ctx.font = 'italic 14px Outfit, sans-serif';
        ctx.fillText('Burao, Somaliland', canvas.width / 2, 165);

        ctx.fillStyle = '#1558A0';
        ctx.font = '800 24px Outfit, sans-serif';
        ctx.fillText('CERTIFICATE OF RECOGNITION', canvas.width / 2, 215);

        ctx.fillStyle = '#444';
        ctx.font = '400 13px Outfit, sans-serif';
        ctx.fillText('This is proudly awarded to', canvas.width / 2, 250);

        ctx.fillStyle = '#14305F';
        ctx.font = 'bold 22px Outfit, sans-serif';
        ctx.fillText(userName.toUpperCase(), canvas.width / 2, 285);

        ctx.fillStyle = '#444';
        ctx.font = '400 13px Outfit, sans-serif';
        ctx.fillText(`for successfully completing the Virtual ${subjectName} Laboratory Challenge`, canvas.width / 2, 315);
        ctx.fillText(`with a performance rating of ${percent}%`, canvas.width / 2, 335);

        // Signatures
        ctx.strokeStyle = '#444';
        ctx.lineWidth = 1;
        ctx.beginPath();
        ctx.moveTo(120, 400); ctx.lineTo(250, 400);
        ctx.moveTo(canvas.width - 250, 400); ctx.lineTo(canvas.width - 120, 400);
        ctx.stroke();

        ctx.fillStyle = '#555';
        ctx.font = '600 10px Outfit, sans-serif';
        ctx.fillText('Principal Signature', 185, 415);
        ctx.fillText('Science Dept Head', canvas.width - 185, 415);

        // Award seal
        ctx.fillStyle = '#ffc107';
        ctx.beginPath();
        ctx.arc(canvas.width / 2, 385, 20, 0, Math.PI*2);
        ctx.fill();
        ctx.fillStyle = '#e6007e';
        ctx.font = 'bold 10px sans-serif';
        ctx.fillText('SEAL', canvas.width / 2, 388);
    };
}

// Download cert PNG trigger
document.getElementById('downloadCertBtn').addEventListener('click', () => {
    const canvas = document.getElementById('certificateCanvas');
    const link = document.createElement('a');
    link.download = `${userName.replace(/\s+/g, '_')}_Orbit_International_College_Certificate.png`;
    link.href = canvas.toDataURL('image/png');
    link.click();
});

function resetChallenge() {
    resultCard.classList.add('d-none');
    setupCard.classList.remove('d-none');
    document.getElementById('studentName').value = '';
}
</script>

<?php include_once '../includes/footer.php'; ?>
