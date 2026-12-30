<?php
// C:\xampp\htdocs\togdheerLab\admin\quizzes.php
$pageTitle = "Manage Quiz Questions";
require_once '../includes/auth.php';
require_admin();
require_once '../includes/db_connect.php';

$successMsg = '';
$errorMsg = '';

// Handle add / edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add' || $action === 'edit') {
        $subject_id = (int)$_POST['subject_id'];
        $question = trim($_POST['question']);
        $option_a = trim($_POST['option_a']);
        $option_b = trim($_POST['option_b']);
        $option_c = trim($_POST['option_c']);
        $option_d = trim($_POST['option_d']);
        $correct_option = trim($_POST['correct_option']);
        $explanation = trim($_POST['explanation']);

        if (empty($question) || empty($option_a) || empty($option_b) || empty($option_c) || empty($option_d) || empty($correct_option)) {
            $errorMsg = "Question text, options and the correct answer mapping are all required.";
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO quiz_questions (subject_id, question, option_a, option_b, option_c, option_d, correct_option, explanation) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$subject_id, $question, $option_a, $option_b, $option_c, $option_d, $correct_option, $explanation]);
                    $successMsg = "Question created successfully!";
                } else {
                    $id = (int)$_POST['id'];
                    $stmt = $pdo->prepare("UPDATE quiz_questions SET subject_id = ?, question = ?, option_a = ?, option_b = ?, option_c = ?, option_d = ?, correct_option = ?, explanation = ? WHERE id = ?");
                    $stmt->execute([$subject_id, $question, $option_a, $option_b, $option_c, $option_d, $correct_option, $explanation, $id]);
                    $successMsg = "Question updated successfully!";
                }
            } catch (Exception $e) {
                $errorMsg = "Database error: " . $e->getMessage();
            }
        }
    }
}

// Handle delete
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM quiz_questions WHERE id = ?");
        $stmt->execute([$id]);
        $successMsg = "Question deleted successfully!";
    } catch(Exception $e) {
        $errorMsg = "Database delete error: " . $e->getMessage();
    }
}

// Fetch questions
try {
    $questions = $pdo->query("SELECT q.*, s.name as subject_name FROM quiz_questions q JOIN subjects s ON q.subject_id = s.id ORDER BY q.id DESC")->fetchAll();
    $subjects = $pdo->query("SELECT * FROM subjects")->fetchAll();
} catch (Exception $e) {
    $questions = [];
    $subjects = [];
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Manage Quiz Questions</h1>
            <p class="text-muted mb-0"><a href="index.php" class="text-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a></p>
        </div>
        <button class="btn btn-grad" data-bs-toggle="modal" data-bs-target="#quizModal" onclick="openAddModal()"><i class="bi bi-plus-circle-fill"></i> Add Question</button>
    </div>

    <?php if (!empty($successMsg)): ?>
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <?php echo htmlspecialchars($successMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>
    <?php if (!empty($errorMsg)): ?>
        <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
            <?php echo htmlspecialchars($errorMsg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="card border-0 shadow-sm glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Subject</th>
                        <th>Question</th>
                        <th>Correct Option</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($questions)): ?>
                        <?php foreach ($questions as $q): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($q['subject_name']); ?></span></td>
                                <td class="fw-bold"><?php echo htmlspecialchars(substr($q['question'], 0, 75)) . '...'; ?></td>
                                <td><span class="badge bg-success"><?php echo htmlspecialchars($q['correct_option']); ?></span></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2" onclick="openEditModal(<?php echo htmlspecialchars(json_encode($q)); ?>)">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <a href="?action=delete&id=<?php echo $q['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this question?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No questions found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="quizModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content glass-panel border border-light-subtle">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title font-weight-bold text-success" id="modalTitle">Add Question</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="formId" value="">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Subject</label>
                            <select name="subject_id" id="formSubject" class="form-select">
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Correct Option</label>
                            <select name="correct_option" id="formCorrectOption" class="form-select">
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Question Text</label>
                            <textarea name="question" id="formQuestion" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Option A</label>
                            <input type="text" name="option_a" id="formOptA" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Option B</label>
                            <input type="text" name="option_b" id="formOptB" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Option C</label>
                            <input type="text" name="option_c" id="formOptC" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Option D</label>
                            <input type="text" name="option_d" id="formOptD" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Explanation (Shown after answering)</label>
                            <textarea name="explanation" id="formExplanation" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-grad">Save Question</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = "Add New Question";
    document.getElementById('formAction').value = "add";
    document.getElementById('formId').value = "";
    document.getElementById('formQuestion').value = "";
    document.getElementById('formOptA').value = "";
    document.getElementById('formOptB').value = "";
    document.getElementById('formOptC').value = "";
    document.getElementById('formOptD').value = "";
    document.getElementById('formExplanation').value = "";
}

function openEditModal(q) {
    document.getElementById('modalTitle').innerText = "Edit Question";
    document.getElementById('formAction').value = "edit";
    document.getElementById('formId').value = q.id;
    document.getElementById('formSubject').value = q.subject_id;
    document.getElementById('formCorrectOption').value = q.correct_option;
    document.getElementById('formQuestion').value = q.question;
    document.getElementById('formOptA').value = q.option_a;
    document.getElementById('formOptB').value = q.option_b;
    document.getElementById('formOptC').value = q.option_c;
    document.getElementById('formOptD').value = q.option_d;
    document.getElementById('formExplanation').value = q.explanation;

    const myModal = new bootstrap.Modal(document.getElementById('quizModal'));
    myModal.show();
}
</script>

<?php include_once '../includes/footer.php'; ?>
