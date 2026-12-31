<?php
// C:\xampp\htdocs\togdheerLab\experiments\index.php
$pageTitle = "Virtual Experiments";
require_once '../includes/db_connect.php';

// Fetch all experiments from DB
try {
    $stmt = $pdo->query("SELECT e.*, s.name as subject_name FROM experiments e JOIN subjects s ON e.subject_id = s.id ORDER BY s.name, e.title");
    $experiments = $stmt->fetchAll();
} catch (Exception $e) {
    $experiments = [];
}

include_once '../includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">Virtual Experiments Catalog</h1>
        <p class="lead text-muted">Hands-on, browser-based science simulations aligned with school curricula.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <!-- Search Input -->
    <div class="row justify-content-center mb-5">
        <div class="col-md-6">
            <div class="input-group glass-panel p-1 border border-light-subtle rounded-pill">
                <span class="input-group-text bg-transparent border-0"><i class="bi bi-search text-success"></i></span>
                <input type="text" id="searchBar" class="form-control bg-transparent border-0" placeholder="Search by experiment title or keywords...">
            </div>
        </div>
    </div>

    <!-- Category Groups -->
    <div class="row g-5">
        <?php
        $subjects = ['Physics', 'Chemistry', 'Biology'];
        foreach ($subjects as $subj):
            // Filter experiments for this subject
            $subjExps = array_filter($experiments, function($e) use ($subj) {
                return $e['subject_name'] === $subj;
            });
        ?>
            <div class="col-lg-4 col-md-6 category-section" data-subject="<?php echo strtolower($subj); ?>">
                <div class="card border-0 shadow-sm glass-card h-100 p-4">
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="p-3 bg-success rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; background-color: var(--primary-color) !important;">
                            <i class="bi <?php 
                                echo $subj === 'Physics' ? 'bi-speedometer2' : ($subj === 'Chemistry' ? 'bi-radioactive' : 'bi-virus2'); 
                            ?> fs-4"></i>
                        </div>
                        <h4 class="font-weight-bold mb-0 text-success" style="color: var(--primary-color) !important;"><?php echo $subj; ?></h4>
                    </div>

                    <div class="d-flex flex-column gap-3">
                        <?php if (!empty($subjExps)): ?>
                            <?php foreach ($subjExps as $exp): ?>
                                <div class="p-3 rounded glass-panel border border-light-subtle exp-item" data-title="<?php echo strtolower($exp['title']); ?>">
                                    <h6 class="fw-bold mb-2 text-dark-emphasis"><?php echo htmlspecialchars($exp['title']); ?></h6>
                                    <p class="small text-muted mb-3"><?php echo htmlspecialchars(substr($exp['objectives'], 0, 70)) . '...'; ?></p>
                                    <a href="<?php echo BASE; ?>/experiments/view.php?slug=<?php echo $exp['slug']; ?>" class="btn btn-sm btn-grad w-100">Perform Experiment</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p class="text-muted small">No experiments populated yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
// Live Search Filtering
document.getElementById('searchBar').addEventListener('input', (e) => {
    const query = e.target.value.toLowerCase().trim();
    const items = document.querySelectorAll('.exp-item');
    
    items.forEach(item => {
        const title = item.getAttribute('data-title');
        if (title.includes(query)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>
