<?php
// C:\xampp\htdocs\togdheerLab\experiments\view.php
require_once '../includes/auth.php';
require_once '../includes/db_connect.php';

$slug = isset($_GET['slug']) ? $_GET['slug'] : '';

// Query experiment
try {
    $stmt = $pdo->prepare("SELECT e.*, s.name as subject_name FROM experiments e JOIN subjects s ON e.subject_id = s.id WHERE e.slug = ?");
    $stmt->execute([$slug]);
    $exp = $stmt->fetch();
} catch (Exception $e) {
    $exp = null;
}

if (!$exp) {
    header("Location: " . BASE . "/experiments/index.php");
    exit();
}

$pageTitle = $exp['title'];
include_once '../includes/header.php';
?>

<style>
/* Print stylesheet overrides */
@media print {
    .sticky-navbar, footer, .btn-no-print {
        display: none !important;
    }
    body {
        background: #fff !important;
        color: #000 !important;
        font-size: 12pt;
    }
    .print-container {
        box-shadow: none !important;
        border: none !important;
        background: transparent !important;
    }
}
</style>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9 col-md-11">
            <!-- Navigation Back & Utilities -->
            <div class="d-flex justify-content-between align-items-center mb-4 btn-no-print">
                <a href="<?php echo BASE; ?>/experiments/index.php" class="btn btn-outline-custom"><i class="bi bi-arrow-left"></i> Back to Catalog</a>
                <div class="d-flex gap-2">
                    <button onclick="window.print();" class="btn btn-grad"><i class="bi bi-printer-fill me-1"></i> Print Lab Report</button>
                </div>
            </div>

            <!-- Experiment Report Card -->
            <div class="card border-0 shadow-sm glass-card p-5 print-container">
                <!-- Branding Header for Printable Reports -->
                <div class="d-flex justify-content-between align-items-center border-bottom pb-4 mb-4">
                    <div class="d-flex align-items-center gap-3">
                        <img src="<?php echo BASE; ?>/assets/images/logo/orbit.png" alt="Orbit International College logo" width="60">
                        <div>
                            <h4 class="fw-bold mb-0 text-success" style="color: var(--primary-color) !important;">Orbit International College</h4>
                            <small class="text-muted">Virtual Science Laboratory Record</small>
                        </div>
                    </div>
                    <div class="text-end text-muted small">
                        <div>Date: <?php echo date("d-M-Y"); ?></div>
                        <div>Subject: <?php echo htmlspecialchars($exp['subject_name']); ?></div>
                    </div>
                </div>

                <!-- Experiment Info -->
                <h1 class="display-6 font-weight-bold text-dark-emphasis mb-3"><?php echo htmlspecialchars($exp['title']); ?></h1>
                
                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-bullseye me-2"></i>Objectives</h5>
                    <p class="text-muted fs-6"><?php echo nl2br(htmlspecialchars($exp['objectives'])); ?></p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-book me-2"></i>Scientific Theory</h5>
                    <div class="p-3 bg-light rounded text-dark-emphasis small">
                        <?php echo nl2br(htmlspecialchars($exp['theory'])); ?>
                    </div>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-box me-2"></i>Materials & Apparatus</h5>
                    <p class="text-muted small"><?php echo nl2br(htmlspecialchars($exp['materials'])); ?></p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-list-ol me-2"></i>Procedure</h5>
                    <div class="text-muted small">
                        <?php echo nl2br(htmlspecialchars($exp['procedure'])); ?>
                    </div>
                </div>

                <!-- Simulation Callout -->
                <?php if (!empty($exp['simulation_url'])): ?>
                    <div class="p-4 rounded glass-panel border border-light-subtle my-5 text-center btn-no-print">
                        <h6 class="fw-bold mb-2">Ready to run the simulation?</h6>
                        <p class="text-muted small mb-3">Interact with variables, adjust parameters, and observe physical feedback live.</p>
                        <a href="<?php echo htmlspecialchars(site_url($exp['simulation_url'])); ?>" class="btn btn-grad px-4 py-2"><i class="bi bi-play-circle-fill me-1"></i> Launch Simulator</a>
                    </div>
                <?php endif; ?>

                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-check-circle me-2"></i>Expected Observation</h5>
                    <p class="text-muted small"><?php echo nl2br(htmlspecialchars($exp['observation'])); ?></p>
                </div>

                <div class="mb-4">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-bar-chart me-2"></i>Result</h5>
                    <p class="text-muted small"><?php echo nl2br(htmlspecialchars($exp['result'])); ?></p>
                </div>

                <div class="mb-0">
                    <h5 class="fw-bold text-success" style="color: var(--primary-color) !important;"><i class="bi bi-flag-fill me-2"></i>Conclusion</h5>
                    <p class="text-muted small mb-0"><?php echo nl2br(htmlspecialchars($exp['conclusion'])); ?></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
