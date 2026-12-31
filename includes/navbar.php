<!-- C:\xampp\htdocs\togdheerLab\includes\navbar.php -->
<nav class="navbar navbar-expand-xl navbar-dark sticky-navbar py-2">
    <div class="container-fluid px-4">
        <a class="navbar-brand" href="<?php echo BASE; ?>/index.php">
            <img src="<?php echo BASE; ?>/assets/images/logo/orbit.png" alt="Orbit International College logo" width="45" height="45" class="d-inline-block align-top">
            <div class="d-flex flex-column text-start">
                <span class="lh-1 font-weight-bold" style="font-size: 1.1rem; font-family: 'Outfit';">Orbit International College</span>
                <span class="lh-1 opacity-75" style="font-size: 0.75rem;">Secondary Science Portal</span>
            </div>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 gap-1 align-items-center">
                <!-- Home -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/home.php"><i class="bi bi-house-door-fill me-1"></i> Home</a>
                </li>
                
                <!-- Physics Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="physicsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-speedometer2 me-1"></i> Physics
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="physicsDropdown">
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="color: var(--primary-color) !important;">Form 1 Experiments</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=density_irregular">1. Density of Irregular Body</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=magnetic_force">2. Demonstrating Magnetic Force</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=electrostatic_force">3. Electrostatic Force</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=hookes_law">4. Investigating Hooke's Law</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=energy_transformation">5. Energy Transformation</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=charging_friction">6. Charging by Friction</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=current_series_parallel">7. Current in Series & Parallel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="color: var(--primary-color) !important;">Form 2 Experiments</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=brownian_motion">1. Brownian Motion</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=electromagnetism">2. Electromagnetism</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=diffusion_liquids">3. Diffusion in Liquids</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=diffusion_gases">4. Diffusion in Gases</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=cohesion_adhesion">5. Cohesion & Adhesion</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=capillary_action">6. Capillary Action</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=surface_tension">7. Surface Tension</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=expansion_solids">8. Expansion of Solids</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-muted">Advanced Physics Labs</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=pendulum">Simple Pendulum</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=electricity">Electricity & Ohm's Law</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=capacitors">Capacitors (DC/AC)</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=magnetism">Magnetism Fields</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=optics">Optics & Lenses</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=waves">Waves & Sound</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/physics/index.php?topic=thermodynamics">Thermodynamics & Heat</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header text-uppercase fw-bold" style="color:#f59e0b!important;">⚡ Interactive Tools</h6></li>
                        <li><a class="dropdown-item fw-bold" href="<?php echo BASE; ?>/physics/circuit_builder.php" style="color:#f59e0b;"><i class="bi bi-lightning-charge-fill me-1"></i> Circuit Builder</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold" href="<?php echo BASE; ?>/physics/index.php">All Physics Labs</a></li>
                    </ul>
                </li>
                
                <!-- Chemistry Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="chemistryDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-radioactive me-1"></i> Chemistry
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="chemistryDropdown">
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="color: var(--primary-color) !important;">Separation Techniques</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=filtration">1. Filtration Experiment</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=evaporation">2. Evaporation Experiment</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=crystallization">3. Crystallization Experiment</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=distillation">4. Simple Distillation Experiment</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=chromatography">5. Chromatography Experiment</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="color: var(--primary-color) !important;">Gas Preparation</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=prep_hydrogen">6. Preparation of Hydrogen Gas</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=prep_oxygen">7. Preparation of Oxygen Gas</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><h6 class="dropdown-header text-uppercase fw-bold text-success" style="color: var(--primary-color) !important;">Analytical Chemistry</h6></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=water_purity">8. Testing Water for Purity</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=neutralization_reaction"><i class="bi bi-thermometer-half me-1 text-danger"></i> 9. Neutralization Reaction</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=reactivity_of_metals">10. Reactivity of Metals (Displacement)</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=acid_base_indicators">11. Acids &amp; Bases Using Indicators</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=acids">Acids &amp; Bases (pH Scale)</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=titration">Titration Lab</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=electrolysis">Electrolysis Simulator</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=periodic">Periodic Table</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/chemistry/index.php?topic=mixer">Chemical Mixer &amp; Reactions</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold" href="<?php echo BASE; ?>/chemistry/index.php">All Chemistry Labs</a></li>
                    </ul>
                </li>

                <!-- Biology Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="biologyDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-virus2 me-1"></i> Biology
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="biologyDropdown">
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=cells">Animal & Plant Cells</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=systems">Cardiovascular System</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=respiratory">Respiratory System</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=digestion">Digestive System</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=nervous">Nervous System</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=genetics">DNA, RNA & Genetics</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=growth">Photosynthesis & Growth</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/biology/index.php?topic=microscope">Microscope Simulator</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold" href="<?php echo BASE; ?>/biology/index.php">All Biology Labs</a></li>
                    </ul>
                </li>

                <!-- Mathematics Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="mathDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-calculator-fill me-1"></i> Mathematics
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="mathDropdown">
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/mathematics/index.php?topic=algebra">Algebra & Solvers</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/mathematics/index.php?topic=geometry">Geometry Drawing & Tools</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/mathematics/index.php?topic=plotter">Function & Graph Plotter</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/mathematics/index.php?topic=trigonometry">Trigonometry & Calculus</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item fw-bold" href="<?php echo BASE; ?>/mathematics/index.php">All Math Modules</a></li>
                    </ul>
                </li>

                <!-- Virtual Experiments -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/experiments/index.php"><i class="bi bi-clipboard2-pulse-fill me-1"></i> Experiments</a>
                </li>

                <!-- Calculators Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="calculatorsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-gear-wide-connected me-1"></i> Calculators
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="calculatorsDropdown">
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/calculators.php?type=scientific">Scientific Calculator</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/calculators.php?type=converter">Unit Converter</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/calculators.php?type=bmi">BMI Calculator</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/calculators.php?type=age">Age Calculator</a></li>
                        <li><a class="dropdown-item" href="<?php echo BASE; ?>/calculators.php?type=percentage">Percentage Calculator</a></li>
                    </ul>
                </li>

                <!-- Quiz Center -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/quizzes/quiz.php"><i class="bi bi-patch-question-fill me-1"></i> Quizzes</a>
                </li>

                <!-- Downloads -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/downloads.php"><i class="bi bi-download me-1"></i> Downloads</a>
                </li>

                <!-- About -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/about.php"><i class="bi bi-info-circle-fill me-1"></i> About</a>
                </li>

                <!-- Contact -->
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/contact.php"><i class="bi bi-envelope-fill me-1"></i> Contact</a>
                </li>

                <!-- Teacher account -->
                <?php if (current_admin()): ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/admin/index.php"><i class="bi bi-shield-lock-fill me-1"></i> Admin panel</a>
                </li>
                <li class="nav-item">
                    <form method="post" action="<?php echo BASE; ?>/logout.php">
                        <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent"><i class="bi bi-box-arrow-right me-1"></i> Log out</button>
                    </form>
                </li>
                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE; ?>/login.php"><i class="bi bi-box-arrow-in-right me-1"></i> Login</a>
                </li>
                <?php endif; ?>

                <!-- Dark Mode Toggle Button -->
                <li class="nav-item ms-xl-3">
                    <div id="theme-toggle-btn" class="theme-switch-wrap shadow-sm">
                        <i class="bi bi-moon-stars-fill"></i>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</nav>
