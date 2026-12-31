<?php
// C:\xampp\htdocs\togdheerLab\about.php
$pageTitle = "About Our School";
include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">About Orbit International College</h1>
        <p class="lead text-muted">Learn about our historical background, motto, and scientific vision.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <div class="row g-5 align-items-center mb-5">
        <div class="col-lg-6 text-center">
            <img src="<?php echo BASE; ?>/assets/images/logo/orbit.png" alt="Orbit International College logo" class="img-fluid float-animation" style="max-height:300px;">
        </div>
        <div class="col-lg-6">
            <h3 class="font-weight-bold text-success" style="color: var(--primary-color) !important;">Our History & Mission</h3>
            <p class="text-muted">Orbit International College is dedicated to cultivating the next generation of leadership and intelligence.</p>
            <p class="text-muted">Our science program focuses on unlocking analytical creativity. With the launch of the Virtual Science Lab, we hope to expand this standard by bringing virtual simulators to students everywhere—offline and online—completely free.</p>
            <div class="mt-4 p-4 glass-panel border border-light-subtle rounded-4 text-center">
                <h5 class="fw-bold mb-1">Our Motto</h5>
                <h4 class="text-success font-weight-bold mb-0" style="color: var(--primary-color) !important;">Education • Leadership • Wisdom</h4>
            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
