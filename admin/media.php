<?php
// C:\xampp\htdocs\togdheerLab\admin\media.php
$pageTitle = "Manage Media & Downloads";
require_once '../includes/auth.php';
require_admin();
require_once '../includes/db_connect.php';

$tab = isset($_GET['tab']) ? $_GET['tab'] : 'videos';
$successMsg = '';
$errorMsg = '';

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = isset($_POST['action']) ? $_POST['action'] : '';
    
    if ($tab === 'videos') {
        $subject_id = (int)$_POST['subject_id'];
        $title = trim($_POST['title']);
        $url = trim($_POST['url']);
        $category = trim($_POST['category']);

        if (empty($title) || empty($url)) {
            $errorMsg = "Title and URL are required.";
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO videos (subject_id, title, url, category) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$subject_id, $title, $url, $category]);
                    $successMsg = "Video lecture added successfully!";
                } elseif ($action === 'edit') {
                    $id = (int)$_POST['id'];
                    $stmt = $pdo->prepare("UPDATE videos SET subject_id = ?, title = ?, url = ?, category = ? WHERE id = ?");
                    $stmt->execute([$subject_id, $title, $url, $category, $id]);
                    $successMsg = "Video lecture updated successfully!";
                }
            } catch (Exception $e) {
                $errorMsg = "Database error: " . $e->getMessage();
            }
        }
    } else { // downloads
        $title = trim($_POST['title']);
        $category = trim($_POST['category']);
        $file_path = trim($_POST['file_path']);

        if (empty($title) || empty($category)) {
            $errorMsg = "Title and Category are required.";
        } else {
            try {
                if ($action === 'add') {
                    $stmt = $pdo->prepare("INSERT INTO downloads (title, category, file_path) VALUES (?, ?, ?)");
                    $stmt->execute([$title, $category, $file_path]);
                    $successMsg = "Download resource created successfully!";
                } elseif ($action === 'edit') {
                    $id = (int)$_POST['id'];
                    $stmt = $pdo->prepare("UPDATE downloads SET title = ?, category = ?, file_path = ? WHERE id = ?");
                    $stmt->execute([$title, $category, $file_path, $id]);
                    $successMsg = "Download resource updated successfully!";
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
        if ($tab === 'videos') {
            $stmt = $pdo->prepare("DELETE FROM videos WHERE id = ?");
        } else {
            $stmt = $pdo->prepare("DELETE FROM downloads WHERE id = ?");
        }
        $stmt->execute([$id]);
        $successMsg = "Record deleted successfully!";
    } catch(Exception $e) {
        $errorMsg = "Database delete error: " . $e->getMessage();
    }
}

// Fetch resources
try {
    $videos = $pdo->query("SELECT v.*, s.name as subject_name FROM videos v JOIN subjects s ON v.subject_id = s.id ORDER BY v.id DESC")->fetchAll();
    $downloads = $pdo->query("SELECT * FROM downloads ORDER BY id DESC")->fetchAll();
    $subjects = $pdo->query("SELECT * FROM subjects")->fetchAll();
} catch (Exception $e) {
    $videos = [];
    $downloads = [];
    $subjects = [];
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Manage Resources</h1>
            <p class="text-muted mb-0"><a href="index.php" class="text-success"><i class="bi bi-arrow-left"></i> Back to Dashboard</a></p>
        </div>
        <div class="d-flex gap-2">
            <a href="?tab=videos" class="btn <?php echo $tab === 'videos' ? 'btn-success' : 'btn-outline-custom'; ?>" style="<?php echo $tab === 'videos' ? 'background-color: var(--primary-color) !important; border:none;' : ''; ?>"><i class="bi bi-camera-video"></i> Videos</a>
            <a href="?tab=downloads" class="btn <?php echo $tab === 'downloads' ? 'btn-success' : 'btn-outline-custom'; ?>" style="<?php echo $tab === 'downloads' ? 'background-color: var(--primary-color) !important; border:none;' : ''; ?>"><i class="bi bi-download"></i> Downloads</a>
            <button class="btn btn-grad ms-3" data-bs-toggle="modal" data-bs-target="#resourceModal" onclick="openAddModal()"><i class="bi bi-plus-circle-fill"></i> Add Resource</button>
        </div>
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
                        <th>Title</th>
                        <th>Category</th>
                        <th>Detail</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($tab === 'videos'): ?>
                        <?php if (!empty($videos)): ?>
                            <?php foreach ($videos as $v): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($v['title']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($v['category']); ?></span></td>
                                    <td><code><?php echo htmlspecialchars($v['url']); ?></code></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2" onclick="openEditVideoModal(<?php echo htmlspecialchars(json_encode($v)); ?>)">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <a href="?tab=videos&action=delete&id=<?php echo $v['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this video?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No videos found.</td></tr>
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if (!empty($downloads)): ?>
                            <?php foreach ($downloads as $d): ?>
                                <tr>
                                    <td class="fw-bold"><?php echo htmlspecialchars($d['title']); ?></td>
                                    <td><span class="badge bg-secondary"><?php echo htmlspecialchars($d['category']); ?></span></td>
                                    <td><code><?php echo htmlspecialchars($d['file_path']); ?></code></td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 me-2" onclick="openEditDownloadModal(<?php echo htmlspecialchars(json_encode($d)); ?>)">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </button>
                                        <a href="?tab=downloads&action=delete&id=<?php echo $d['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill px-3" onclick="return confirm('Delete this download?')">
                                            <i class="bi bi-trash"></i> Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="4" class="text-center text-muted py-4">No downloads found.</td></tr>
                        <?php endif; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="resourceModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border border-light-subtle">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title font-weight-bold text-success" id="modalTitle">Add Resource</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="id" id="formId" value="">

                    <?php if ($tab === 'videos'): ?>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Subject</label>
                            <select name="subject_id" id="formSubject" class="form-select">
                                <?php foreach ($subjects as $s): ?>
                                    <option value="<?php echo $s['id']; ?>"><?php echo htmlspecialchars($s['name']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Title</label>
                            <input type="text" name="title" id="formTitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">YouTube Embed URL</label>
                            <input type="url" name="url" id="formUrl" class="form-control" placeholder="https://www.youtube.com/embed/XXXXXX" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Category</label>
                            <input type="text" name="category" id="formCategory" class="form-control" placeholder="e.g. Physics, Chemistry Lab">
                        </div>
                    <?php else: ?>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Title</label>
                            <input type="text" name="title" id="formTitle" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Category</label>
                            <select name="category" id="formCategory" class="form-select">
                                <option value="Lab Manuals">Lab Manuals</option>
                                <option value="Worksheets">Worksheets</option>
                                <option value="Formula Sheets">Formula Sheets</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">File Resource URL/Path</label>
                            <input type="text" name="file_path" id="formFilePath" class="form-control" placeholder="#" value="#">
                        </div>
                    <?php endif; ?>
                </div>
                <div class="modal-footer border-0">
                    <button type="submit" class="btn btn-grad">Save Resource</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const activeTab = '<?php echo $tab; ?>';

function openAddModal() {
    document.getElementById('modalTitle').innerText = activeTab === 'videos' ? "Add Video Lecture" : "Add Download Resource";
    document.getElementById('formAction').value = "add";
    document.getElementById('formId').value = "";
    document.getElementById('formTitle').value = "";
    
    if (activeTab === 'videos') {
        document.getElementById('formUrl').value = "";
        document.getElementById('formCategory').value = "";
    } else {
        document.getElementById('formFilePath').value = "#";
    }
}

function openEditVideoModal(v) {
    document.getElementById('modalTitle').innerText = "Edit Video Details";
    document.getElementById('formAction').value = "edit";
    document.getElementById('formId').value = v.id;
    document.getElementById('formSubject').value = v.subject_id;
    document.getElementById('formTitle').value = v.title;
    document.getElementById('formUrl').value = v.url;
    document.getElementById('formCategory').value = v.category;

    const myModal = new bootstrap.Modal(document.getElementById('resourceModal'));
    myModal.show();
}

function openEditDownloadModal(d) {
    document.getElementById('modalTitle').innerText = "Edit Download Details";
    document.getElementById('formAction').value = "edit";
    document.getElementById('formId').value = d.id;
    document.getElementById('formTitle').value = d.title;
    document.getElementById('formCategory').value = d.category;
    document.getElementById('formFilePath').value = d.file_path;

    const myModal = new bootstrap.Modal(document.getElementById('resourceModal'));
    myModal.show();
}
</script>

<?php include_once '../includes/footer.php'; ?>
