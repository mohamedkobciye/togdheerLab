<?php
// C:\xampp\htdocs\togdheerLab\admin\experiments.php
$pageTitle = "Manage Experiments";
require_once '../includes/auth.php';
require_admin();
require_once '../includes/db_connect.php';

$successMsg = '';
$errorMsg = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($action === 'add' || $action === 'edit') {
        $subject_id = (int)$_POST['subject_id'];
        $slug = trim($_POST['slug']);
        $title = trim($_POST['title']);
        $objectives = trim($_POST['objectives']);
        $theory = trim($_POST['theory']);
        $materials = trim($_POST['materials']);
        $procedure = trim($_POST['procedure']);
        $observation = trim($_POST['observation']);
        $result = trim($_POST['result']);
        $conclusion = trim($_POST['conclusion']);
        $simulation_url = trim($_POST['simulation_url']);

        if (empty($slug) || empty($title)) {
            $errorMsg = "Slug and Title are required.";
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO experiments (subject_id, slug, title, objectives, theory, materials, `procedure`, observation, result, conclusion, simulation_url) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$subject_id, $slug, $title, $objectives, $theory, $materials, $procedure, $observation, $result, $conclusion, $simulation_url]);
                    $successMsg = "Experiment added successfully!";
                } else {
                    $id = (int)$_POST['id'];
                    $stmt = $pdo->prepare("UPDATE experiments SET subject_id = ?, slug = ?, title = ?, objectives = ?, theory = ?, materials = ?, `procedure` = ?, observation = ?, result = ?, conclusion = ?, simulation_url = ? WHERE id = ?");
                    $stmt->execute([$subject_id, $slug, $title, $objectives, $theory, $materials, $procedure, $observation, $result, $conclusion, $simulation_url, $id]);
                    $successMsg = "Experiment updated successfully!";
                }
            } catch (Exception $e) {
                $errorMsg = "Database Action Error: " . $e->getMessage();
            }
        }
    }
}

// Handle Delete
if (isset($_GET['action']) && $_GET['action'] === 'delete') {
    $id = (int)$_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM experiments WHERE id = ?");
        $stmt->execute([$id]);
        $successMsg = "Experiment deleted successfully!";
    } catch(Exception $e) {
        $errorMsg = "Delete Action Error: " . $e->getMessage();
    }
}

// Fetch all subjects & experiments
try {
    $experiments = $pdo->query("SELECT e.*, s.name as subject_name FROM experiments e JOIN subjects s ON e.subject_id = s.id ORDER BY e.id DESC")->fetchAll();
    $subjects = $pdo->query("SELECT * FROM subjects")->fetchAll();
} catch(Exception $e) {
    $experiments = [];
    $subjects = [];
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Manage Experiments</h1>
            <p class="text-muted mb-0"><a href="index.php" class="text-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a></p>
        </div>
        <button class="btn btn-grad" data-bs-toggle="modal" data-bs-target="#expModal" onclick="openAddModal()"><i class="bi bi-plus-circle-fill"></i> Add Experiment</button>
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

    <!-- Table List -->
    <div class="card border-0 shadow-sm glass-card p-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Subject</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($experiments)): ?>
                        <?php foreach($experiments as $e): ?>
                            <tr>
                                <td><span class="badge bg-secondary"><?php echo htmlspecialchars($e['subject_name']); ?></span></td>
                                <td class="fw-bold"><?php echo htmlspecialchars($e['title']); ?></td>
                                <td><code><?php echo htmlspecialchars($e['slug']); ?></code></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2" 
                                            onclick="openEditModal(<?php echo htmlspecialchars(json_encode($e)); ?>)">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </button>
                                    <a href="?action=delete&id=<?php echo $e['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this experiment record?')">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No experiments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Dialog -->
<div class="modal fade" id="expModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content glass-panel border border-light-subtle">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title font-weight-bold text-success" id="modalTitle">Add Experiment</h4>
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
                                <?php foreach($subjects as $s): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Slug (Unique identifier)</label>
                            <input type="text" name="slug" id="formSlug" class="form-control" placeholder="e.g. ohms-law" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Title</label>
                            <input type="text" name="title" id="formTitle" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Objectives</label>
                            <textarea name="objectives" id="formObjectives" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Theory</label>
                            <textarea name="theory" id="formTheory" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Materials Required</label>
                            <textarea name="materials" id="formMaterials" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Procedure</label>
                            <textarea name="procedure" id="formProcedure" class="form-control" rows="3"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Expected Observation</label>
                            <input type="text" name="observation" id="formObservation" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold small">Result</label>
                            <input type="text" name="result" id="formResult" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Conclusion</label>
                            <textarea name="conclusion" id="formConclusion" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label font-weight-bold small">Simulator Redirect Path (Internal redirection URL)</label>
                            <input type="text" name="simulation_url" id="formSimUrl" class="form-control" placeholder="<?php echo BASE; ?>/physics/index.php?topic=electricity">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-grad">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAddModal() {
    document.getElementById('modalTitle').innerText = "Add New Experiment";
    document.getElementById('formAction').value = "add";
    document.getElementById('formId').value = "";
    document.getElementById('formSlug').value = "";
    document.getElementById('formTitle').value = "";
    document.getElementById('formObjectives').value = "";
    document.getElementById('formTheory').value = "";
    document.getElementById('formMaterials').value = "";
    document.getElementById('formProcedure').value = "";
    document.getElementById('formObservation').value = "";
    document.getElementById('formResult').value = "";
    document.getElementById('formConclusion').value = "";
    document.getElementById('formSimUrl').value = "";
}

function openEditModal(exp) {
    document.getElementById('modalTitle').innerText = "Edit Experiment Data";
    document.getElementById('formAction').value = "edit";
    document.getElementById('formId').value = exp.id;
    document.getElementById('formSubject').value = exp.subject_id;
    document.getElementById('formSlug').value = exp.slug;
    document.getElementById('formTitle').value = exp.title;
    document.getElementById('formObjectives').value = exp.objectives;
    document.getElementById('formTheory').value = exp.theory;
    document.getElementById('formMaterials').value = exp.materials;
    document.getElementById('formProcedure').value = exp.procedure;
    document.getElementById('formObservation').value = exp.observation;
    document.getElementById('formResult').value = exp.result;
    document.getElementById('formConclusion').value = exp.conclusion;
    document.getElementById('formSimUrl').value = exp.simulation_url;

    const myModal = new bootstrap.Modal(document.getElementById('expModal'));
    myModal.show();
}
</script>

<?php include_once '../includes/footer.php'; ?>
