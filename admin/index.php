<?php
// C:\xampp\htdocs\togdheerLab\admin\index.php
$pageTitle = "Admin Dashboard";
require_once '../includes/auth.php';
require_admin();
require_once '../includes/db_connect.php';

// Fetch stats
try {
    $expCount = $pdo->query("SELECT COUNT(*) FROM experiments")->fetchColumn();
    $quizCount = $pdo->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
    $videoCount = $pdo->query("SELECT COUNT(*) FROM videos")->fetchColumn();
    $downloadCount = $pdo->query("SELECT COUNT(*) FROM downloads")->fetchColumn();
    
    // Fetch contact messages
    $messages = $pdo->query("SELECT * FROM contact_messages ORDER BY submitted_at DESC LIMIT 5")->fetchAll();
} catch (Exception $e) {
    $expCount = $quizCount = $videoCount = $downloadCount = 0;
    $messages = [];
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h1 class="h2 mb-0 font-weight-bold text-success" style="color: var(--primary-color) !important;">Admin Control Center</h1>
            <p class="text-muted mb-0">Hidden development panel. Configure core laboratories contents below.</p>
        </div>
        <a href="<?php echo BASE; ?>/index.php" class="btn btn-outline-custom"><i class="bi bi-box-arrow-right"></i> View Website</a>
    </div>

    <!-- Stats Grid -->
    <div class="row g-4 mb-5">
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm glass-card p-4 text-center">
                <div class="fs-1 text-success mb-2"><i class="bi bi-clipboard2-pulse-fill"></i></div>
                <h4 class="fw-bold mb-1"><?php echo $expCount; ?></h4>
                <p class="text-muted mb-0 small">Experiments</p>
                <a href="experiments.php" class="btn btn-sm btn-grad mt-3">Manage</a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm glass-card p-4 text-center">
                <div class="fs-1 text-success mb-2"><i class="bi bi-patch-question-fill"></i></div>
                <h4 class="fw-bold mb-1"><?php echo $quizCount; ?></h4>
                <p class="text-muted mb-0 small">Quiz Questions</p>
                <a href="quizzes.php" class="btn btn-sm btn-grad mt-3">Manage</a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm glass-card p-4 text-center">
                <div class="fs-1 text-success mb-2"><i class="bi bi-play-circle-fill"></i></div>
                <h4 class="fw-bold mb-1"><?php echo $videoCount; ?></h4>
                <p class="text-muted mb-0 small">Videos</p>
                <a href="media.php?tab=videos" class="btn btn-sm btn-grad mt-3">Manage</a>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="card border-0 shadow-sm glass-card p-4 text-center">
                <div class="fs-1 text-success mb-2"><i class="bi bi-download"></i></div>
                <h4 class="fw-bold mb-1"><?php echo $downloadCount; ?></h4>
                <p class="text-muted mb-0 small">Downloads</p>
                <a href="media.php?tab=downloads" class="btn btn-sm btn-grad mt-3">Manage</a>
            </div>
        </div>
    </div>

    <!-- Contact Messages -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm glass-card p-4">
                <h4 class="font-weight-bold mb-4"><i class="bi bi-envelope"></i> Contact Messages</h4>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Sender</th>
                                <th>Email</th>
                                <th>Message</th>
                                <th>Submitted At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($messages)): ?>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td class="fw-bold"><?php echo htmlspecialchars($msg['name']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['message']); ?></td>
                                        <td class="small text-muted"><?php echo htmlspecialchars($msg['submitted_at']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">No contact messages received.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
