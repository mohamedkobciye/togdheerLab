<?php
// C:\xampp\htdocs\togdheerLab\home.php
$pageTitle = "Home";
require_once 'includes/db_connect.php';

// Fetch stats dynamically
try {
    $expCount = $pdo->query("SELECT COUNT(*) FROM experiments")->fetchColumn();
    $quizCount = $pdo->query("SELECT COUNT(*) FROM quiz_questions")->fetchColumn();
    $formulaCount = $pdo->query("SELECT COUNT(*) FROM formula_library")->fetchColumn();
} catch (Exception $e) {
    $expCount = 6;
    $quizCount = 12;
    $formulaCount = 8;
}

include_once 'includes/header.php';
?>

<!-- Hero Section with Carousel -->
<div id="heroCarousel" class="carousel slide hero-slider" data-bs-ride="carousel" data-bs-interval="6000">
    <div class="carousel-indicators">
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
    </div>
    <div class="carousel-inner">
        <!-- Slide 1: Physics/General -->
        <div class="carousel-item active">
            <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo BASE; ?>/assets/images/slider/slide1.jpg') no-repeat center center; background-size: cover;">
                <div class="hero-content">
                    <img src="<?php echo BASE; ?>/assets/images/logo/orbit.png" alt="Orbit International College logo" width="100" class="mb-3 float-animation">
                    <h1 class="display-3 text-white">Orbit International College</h1>
                    <p class="lead mb-4">Empowering students through virtual scientific exploration, visual simulation, and analytical thinking.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="<?php echo BASE; ?>/experiments/index.php" class="btn btn-grad btn-lg">Explore Simulations</a>
                        <a href="<?php echo BASE; ?>/about.php" class="btn btn-outline-light rounded-pill btn-lg px-4">About School</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 2: Chemistry -->
        <div class="carousel-item">
            <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo BASE; ?>/assets/images/slider/slide2.jpg') no-repeat center center; background-size: cover;">
                <div class="hero-content">
                    <h1 class="display-3 text-white">Virtual Chemistry Lab</h1>
                    <p class="lead mb-4">Mix chemicals, observe organic and inorganic bonding structures, and balance complex reactions safely in 3D.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="<?php echo BASE; ?>/chemistry/index.php" class="btn btn-grad btn-lg">Open Chemistry</a>
                        <a href="<?php echo BASE; ?>/quizzes/quiz.php" class="btn btn-outline-light rounded-pill btn-lg px-4">Take Chemistry Quiz</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slide 3: Math -->
        <div class="carousel-item">
            <div class="hero-slide" style="background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.8)), url('<?php echo BASE; ?>/assets/images/slider/slide3.jpg') no-repeat center center; background-size: cover;">
                <div class="hero-content">
                    <h1 class="display-3 text-white">Interactive Mathematics</h1>
                    <p class="lead mb-4">Plot dynamic equations, construct complex geometric shapes, and master calculus through visual modules.</p>
                    <div class="d-flex justify-content-center gap-3">
                        <a href="<?php echo BASE; ?>/mathematics/index.php" class="btn btn-grad btn-lg">Start Plotting</a>
                        <a href="<?php echo BASE; ?>/calculators.php" class="btn btn-outline-light rounded-pill btn-lg px-4">Scientific Calculator</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>

<!-- Welcome Message -->
<section class="py-5 text-center my-4 container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h2 class="mb-3 font-weight-bold" style="color: var(--primary-color);">Welcome to Orbit International College</h2>
            <div class="w-25 border-bottom border-3 border-success mx-auto mb-4" style="border-color: var(--primary-color) !important;"></div>
            <p class="lead text-muted fs-5">
                We believe that education must evolve. Our brand-new Virtual Science Laboratory provides interactive, hands-on science education in physics, chemistry, biology, and mathematics. Perform experiments, test chemical reactions, and analyze graphing behaviors online—completely free and with no login required.
            </p>
        </div>
    </div>
</section>

<!-- Science Categories Section -->
<section class="py-5 bg-light-subtle">
    <div class="container">
        <h3 class="text-center mb-5 font-weight-bold">Science Laboratories</h3>
        <div class="row g-4">
            <!-- Physics -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm glass-card text-center p-4">
                    <div class="subject-icon-wrap mx-auto">
                        <i class="bi bi-speedometer2"></i>
                    </div>
                    <h4 class="card-title text-success font-weight-bold mb-3" style="color: var(--primary-color) !important;">Physics</h4>
                    <p class="card-text text-muted flex-grow-1">Study mechanics, electric circuits, electromagnetic waves, and optics through responsive simulations.</p>
                    <a href="<?php echo BASE; ?>/physics/index.php" class="btn btn-outline-custom mt-3">Enter Lab</a>
                </div>
            </div>
            <!-- Chemistry -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm glass-card text-center p-4">
                    <div class="subject-icon-wrap mx-auto">
                        <i class="bi bi-radioactive"></i>
                    </div>
                    <h4 class="card-title text-success font-weight-bold mb-3" style="color: var(--primary-color) !important;">Chemistry</h4>
                    <p class="card-text text-muted flex-grow-1">Explore elements, balance chemical equations, run titration experiments, and explore molecules.</p>
                    <a href="<?php echo BASE; ?>/chemistry/index.php" class="btn btn-outline-custom mt-3">Enter Lab</a>
                </div>
            </div>
            <!-- Biology -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm glass-card text-center p-4">
                    <div class="subject-icon-wrap mx-auto">
                        <i class="bi bi-virus2"></i>
                    </div>
                    <h4 class="card-title text-success font-weight-bold mb-3" style="color: var(--primary-color) !important;">Biology</h4>
                    <p class="card-text text-muted flex-grow-1">Observe cellular models, run microscope simulations, and analyze human anatomy systems.</p>
                    <a href="<?php echo BASE; ?>/biology/index.php" class="btn btn-outline-custom mt-3">Enter Lab</a>
                </div>
            </div>
            <!-- Mathematics -->
            <div class="col-lg-3 col-md-6">
                <div class="card h-100 border-0 shadow-sm glass-card text-center p-4">
                    <div class="subject-icon-wrap mx-auto">
                        <i class="bi bi-calculator-fill"></i>
                    </div>
                    <h4 class="card-title text-success font-weight-bold mb-3" style="color: var(--primary-color) !important;">Mathematics</h4>
                    <p class="card-text text-muted flex-grow-1">Plot analytical graphs, solve mathematical matrices, construct geometry, and master formulas.</p>
                    <a href="<?php echo BASE; ?>/mathematics/index.php" class="btn btn-outline-custom mt-3">Enter Lab</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Dynamic Statistics Counter -->
<section class="py-5 text-white" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);">
    <div class="container text-center">
        <div class="row g-4">
            <div class="col-md-3 col-6">
                <div class="stat-counter-wrap">
                    <div class="stat-number text-white" data-target="4">0</div>
                    <p class="mb-0 fw-semibold text-white-50">Core Departments</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-counter-wrap">
                    <div class="stat-number text-white" data-target="<?php echo $expCount; ?>">0</div>
                    <p class="mb-0 fw-semibold text-white-50">Simulated Experiments</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-counter-wrap">
                    <div class="stat-number text-white" data-target="<?php echo $quizCount; ?>">0</div>
                    <p class="mb-0 fw-semibold text-white-50">Quiz Questions</p>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="stat-counter-wrap">
                    <div class="stat-number text-white" data-target="<?php echo $formulaCount; ?>">0</div>
                    <p class="mb-0 fw-semibold text-white-50">Scientific Formulas</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Experiments & Science News -->
<section class="py-5 container">
    <div class="row g-5">
        <!-- Featured Experiments -->
        <div class="col-lg-7">
            <h3 class="mb-4 font-weight-bold">Featured Simulations</h3>
            <div class="list-group d-flex flex-column gap-3">
                <?php
                // Fetch 3 random experiments for the home feed
                try {
                    $stmt = $pdo->query("SELECT e.*, s.name as subject_name FROM experiments e JOIN subjects s ON e.subject_id = s.id ORDER BY RAND() LIMIT 3");
                    $featuredExps = $stmt->fetchAll();
                } catch(Exception $e) {
                    $featuredExps = [];
                }
                
                if (!empty($featuredExps)):
                    foreach ($featuredExps as $exp):
                ?>
                    <div class="list-group-item list-group-item-action border-0 shadow-sm glass-panel p-4 d-flex flex-sm-row flex-column justify-content-between align-items-sm-center gap-3">
                        <div>
                            <span class="badge bg-success mb-2" style="background-color: var(--primary-color) !important;"><?php echo htmlspecialchars($exp['subject_name']); ?></span>
                            <h5 class="mb-1 font-weight-bold text-dark-emphasis"><?php echo htmlspecialchars($exp['title']); ?></h5>
                            <p class="mb-0 text-muted small"><?php echo htmlspecialchars(substr($exp['objectives'], 0, 100)) . '...'; ?></p>
                        </div>
                        <a href="<?php echo BASE; ?>/experiments/view.php?slug=<?php echo $exp['slug']; ?>" class="btn btn-grad shrink-0">Open Lab</a>
                    </div>
                <?php 
                    endforeach; 
                endif; 
                ?>
            </div>
        </div>

        <!-- Science Facts / News -->
        <div class="col-lg-5">
            <h3 class="mb-4 font-weight-bold">Daily Scientific Facts</h3>
            <div class="card border-0 shadow-sm glass-card p-4">
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="fs-1 text-success" style="color: var(--primary-color) !important;">
                        <i class="bi bi-lightbulb"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Did you know?</h6>
                        <p class="text-muted small mb-0">Sound travels about 4.3 times faster in water than in air! This is because water particles are closer together, carrying energy faster.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3 mb-4">
                    <div class="fs-1 text-success" style="color: var(--primary-color) !important;">
                        <i class="bi bi-clouds"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Plant Growth Fact</h6>
                        <p class="text-muted small mb-0">Chlorophyll absorbs red and blue light for energy, but reflects green light, which is why plants appear green to human eyes.</p>
                    </div>
                </div>
                <div class="d-flex align-items-start gap-3">
                    <div class="fs-1 text-success" style="color: var(--primary-color) !important;">
                        <i class="bi bi-bounding-box-circles"></i>
                    </div>
                    <div>
                        <h6 class="fw-bold mb-1">Gravity & Space</h6>
                        <p class="text-muted small mb-0">Gravity keeps the planets in orbit around the Sun and keeps the Moon in orbit around the Earth. The gravitational pull of the Moon causes tides on Earth.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include_once 'includes/footer.php'; ?>
