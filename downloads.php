<?php
// C:\xampp\htdocs\togdheerLab\downloads.php
$pageTitle = "Educational Downloads";
require_once 'includes/db_connect.php';

// Fetch downloads
try {
    $stmt = $pdo->query("SELECT * FROM downloads ORDER BY category, title");
    $downloads = $stmt->fetchAll();
} catch (Exception $e) {
    $downloads = [];
}

include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">Lab Downloads & Resources</h1>
        <p class="lead text-muted">Access physics worksheets, chemistry lab manuals, and biology reference sheets for offline studying.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card border-0 shadow-sm glass-card p-4">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Resource Name</th>
                                <th>Category</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($downloads)): ?>
                                <?php foreach ($downloads as $dl): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="fs-3 text-success" style="color: var(--primary-color) !important;">
                                                    <i class="bi <?php 
                                                        echo $dl['category'] === 'Lab Manuals' ? 'bi-journal-code' : ($dl['category'] === 'Worksheets' ? 'bi-file-earmark-ruled' : 'bi-file-earmark-pdf'); 
                                                    ?>"></i>
                                                </div>
                                                <div>
                                                    <h6 class="fw-bold mb-0 text-dark-emphasis"><?php echo htmlspecialchars($dl['title']); ?></h6>
                                                    <small class="text-muted">PDF Resource Document</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo htmlspecialchars($dl['category']); ?></span>
                                        </td>
                                        <td class="text-end">
                                            <!-- Since paths are placeholders in seed data, we download mock blob or redirect to index -->
                                            <a href="#" onclick="showToast('Starting file download...', 'info'); return false;" class="btn btn-outline-custom btn-sm rounded-pill px-3">
                                                <i class="bi bi-download"></i> Download PDF
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-4">No downloads available at this time.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
