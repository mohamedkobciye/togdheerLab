<?php
// C:\xampp\htdocs\togdheerLab\chemistry\index.php
$pageTitle = "Chemistry Laboratory";
require_once '../includes/db_connect.php';

$topic = isset($_GET['topic']) ? $_GET['topic'] : 'mixer';
$validTopics = ['mixer','periodic','titration','acids','electrolysis','filtration','evaporation','crystallization','distillation','chromatography','prep_hydrogen','prep_oxygen','water_purity','acid_base_indicators','neutralization_reaction','reactivity_of_metals'];
if (!in_array($topic, $validTopics)) $topic = 'mixer';

include_once '../includes/header.php';
?>

<div class="container py-4">
    <!-- Lab Title -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="p-3 bg-success rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: var(--primary-color) !important;">
            <i class="bi bi-radioactive fs-2"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Chemistry Laboratory</h1>
            <p class="text-muted mb-0">Discover molecular structures, elements, separation techniques, gas preparation, and interact with virtual chemical mixtures.</p>
        </div>
    </div>

    <div class="lab-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar-menu">
            <div class="card border-0 shadow-sm glass-panel p-3">
                <h5 class="fw-bold mb-3 p-2 border-bottom text-success" style="color: var(--primary-color) !important;">Simulators &amp; Labs</h5>
                <ul class="nav flex-column nav-pills gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'filtration' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=filtration" style="<?php echo $topic === 'filtration' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-funnel me-2"></i> 1. Filtration Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'evaporation' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=evaporation" style="<?php echo $topic === 'evaporation' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-fire me-2"></i> 2. Evaporation Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'crystallization' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=crystallization" style="<?php echo $topic === 'crystallization' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-gem me-2"></i> 3. Crystallization Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'distillation' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=distillation" style="<?php echo $topic === 'distillation' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-distribute-vertical me-2"></i> 4. Distillation Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'chromatography' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=chromatography" style="<?php echo $topic === 'chromatography' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-palette me-2"></i> 5. Chromatography Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'prep_hydrogen' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=prep_hydrogen" style="<?php echo $topic === 'prep_hydrogen' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-fuel-pump me-2"></i> 6. Hydrogen Gas Prep
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'prep_oxygen' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=prep_oxygen" style="<?php echo $topic === 'prep_oxygen' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-wind me-2"></i> 7. Oxygen Gas Prep
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'water_purity' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=water_purity" style="<?php echo $topic === 'water_purity' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-droplet-check me-2"></i> 8. Testing Water Purity
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'mixer' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=mixer" style="<?php echo $topic === 'mixer' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-funnel-fill me-2"></i> Chemical Mixer
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'periodic' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=periodic" style="<?php echo $topic === 'periodic' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-grid-3x3-gap-fill me-2"></i> Periodic Table
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'titration' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=titration" style="<?php echo $topic === 'titration' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-droplet-half me-2"></i> Titration Lab
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'acids' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=acids" style="<?php echo $topic === 'acids' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-eyedropper me-2"></i> Acids &amp; Bases pH
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'neutralization_reaction' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=neutralization_reaction" style="<?php echo $topic === 'neutralization_reaction' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-thermometer-half me-2"></i> 9. Neutralization Reaction
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'reactivity_of_metals' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=reactivity_of_metals" style="<?php echo $topic === 'reactivity_of_metals' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-arrow-left-right me-2"></i> 10. Reactivity of Metals
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'acid_base_indicators' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=acid_base_indicators" style="<?php echo $topic === 'acid_base_indicators' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-droplet-half me-2"></i> 11. Acids &amp; Bases Indicators
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'electrolysis' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=electrolysis" style="<?php echo $topic === 'electrolysis' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-lightning-charge-fill me-2"></i> Electrolysis
                        </a>
                    </li>
                </ul>

                <h5 class="fw-bold mt-4 mb-3 p-2 border-bottom text-muted" style="font-size: 0.95rem;">Subject Topics</h5>
                <div class="accordion accordion-flush" id="chemistryTopicsAccordion">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingSeparation">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSeparation" aria-expanded="false" aria-controls="collapseSeparation">
                                Separation Techniques
                            </button>
                        </h2>
                        <div id="collapseSeparation" class="accordion-collapse collapse show" aria-labelledby="headingSeparation" data-bs-parent="#chemistryTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=filtration" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 1. Filtration Experiment</a></li>
                                    <li><a href="?topic=evaporation" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 2. Evaporation Experiment</a></li>
                                    <li><a href="?topic=crystallization" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 3. Crystallization Experiment</a></li>
                                    <li><a href="?topic=distillation" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 4. Simple Distillation</a></li>
                                    <li><a href="?topic=chromatography" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 5. Chromatography</a></li>
                                    <li><a href="?topic=water_purity" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 8. Testing Water Purity</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingGasPrep">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGasPrep" aria-expanded="false" aria-controls="collapseGasPrep">
                                Gas Preparation &amp; Properties
                            </button>
                        </h2>
                        <div id="collapseGasPrep" class="accordion-collapse collapse show" aria-labelledby="headingGasPrep" data-bs-parent="#chemistryTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=prep_hydrogen" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 6. Preparation of Hydrogen Gas</a></li>
                                    <li><a href="?topic=prep_oxygen" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 7. Preparation of Oxygen Gas</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingStructure">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseStructure" aria-expanded="false" aria-controls="collapseStructure">
                                Inorganic Chemistry
                            </button>
                        </h2>
                        <div id="collapseStructure" class="accordion-collapse collapse" aria-labelledby="headingStructure" data-bs-parent="#chemistryTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=periodic" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Periodic Table</a></li>
                                    <li><a href="?topic=mixer" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Reactions Mixer</a></li>
                                    <li><span class="text-secondary py-1 d-block opacity-50"><i class="bi bi-dot"></i> Atomic bonding (Locked)</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingAnalytical">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAnalytical" aria-expanded="false" aria-controls="collapseAnalytical">
                                Analytical Chemistry
                            </button>
                        </h2>
                        <div id="collapseAnalytical" class="accordion-collapse collapse" aria-labelledby="headingAnalytical" data-bs-parent="#chemistryTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=titration" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Titration Lab</a></li>
                                    <li><a href="?topic=acids" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Acids &amp; Bases (pH)</a></li>
                                     <li><a href="?topic=neutralization_reaction" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 9. Neutralization Reaction</a></li>
                                     <li><a href="?topic=reactivity_of_metals" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 10. Reactivity of Metals</a></li>
                                     <li><a href="?topic=acid_base_indicators" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> 11. Acids &amp; Bases Indicators</a></li>
                                     <li><a href="?topic=electrolysis" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Electrolysis</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simulator Main Container -->
        <div class="main-simulation w-100 overflow-hidden">
            <div class="card border-0 shadow-sm glass-card p-4 mb-4">
                <h3 id="sim-title" class="font-weight-bold mb-3">Loading Simulator...</h3>
                <p id="sim-desc" class="text-muted">Loading reference...</p>

                <!-- Simulator UI -->
                <div id="sim-ui-wrap">
                    <!-- Dynamic Beaker or Grid renders here -->
                </div>
            </div>

            <!-- Theory Panel -->
            <div class="card border-0 shadow-sm glass-card p-4">
                <h4 class="font-weight-bold mb-3">Chemical Background</h4>
                <div id="theory-container" class="text-muted">
                    Loading chemical guidelines...
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Element Details (Periodic Table) -->
<div class="modal fade" id="elementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-panel border border-light-subtle">
            <div class="modal-header border-0 pb-0">
                <h4 class="modal-title font-weight-bold text-success" id="elemName" style="color: var(--primary-color) !important;">Element</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row align-items-center mb-3">
                    <div class="col-4 text-center">
                        <div id="elemBox" class="p-3 rounded border text-white font-weight-bold fs-2" style="background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);">H</div>
                    </div>
                    <div class="col-8">
                        <table class="table table-sm table-borderless mb-0">
                            <tr><th>Atomic Number:</th><td id="elemNum">1</td></tr>
                            <tr><th>Atomic Mass:</th><td id="elemMass">1.008</td></tr>
                            <tr><th>Electronegativity:</th><td id="elemNeg">2.2</td></tr>
                        </table>
                    </div>
                </div>
                <h6 class="fw-bold mb-1">Electron Configuration:</h6>
                <p id="elemConfig" class="font-monospace text-muted small">1s¹</p>
                <h6 class="fw-bold mb-1">Description:</h6>
                <p id="elemDesc" class="text-muted small">Hydrogen is the first chemical element in the periodic table...</p>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const simTitle = document.getElementById('sim-title');
    const simDesc = document.getElementById('sim-desc');
    const simUiWrap = document.getElementById('sim-ui-wrap');
    const theoryContainer = document.getElementById('theory-container');

    const activeTopic = '<?php echo $topic; ?>';

    if (activeTopic === 'filtration') {
        initFiltration();
    } else if (activeTopic === 'evaporation') {
        initEvaporation();
    } else if (activeTopic === 'crystallization') {
        initCrystallization();
    } else if (activeTopic === 'distillation') {
        initDistillation();
    } else if (activeTopic === 'chromatography') {
        initChromatography();
    } else if (activeTopic === 'prep_hydrogen') {
        initPrepHydrogen();
    } else if (activeTopic === 'prep_oxygen') {
        initPrepOxygen();
    } else if (activeTopic === 'water_purity') {
        initWaterPurity();
    } else if (activeTopic === 'acid_base_indicators') {
        initAcidBaseIndicators();
    } else if (activeTopic === 'neutralization_reaction') {
        initNeutralizationReaction();
    } else if (activeTopic === 'reactivity_of_metals') {
        initReactivity();
    } else if (activeTopic === 'mixer') {
        initChemicalMixer();
    } else if (activeTopic === 'periodic') {
        initPeriodicTable();
    } else if (activeTopic === 'titration') {
        initTitrationLab();
    } else if (activeTopic === 'acids') {
        initAcidsBases();
    } else if (activeTopic === 'electrolysis') {
        initElectrolysis();
    }

    /* =========================================================
       10. REACTIVITY OF METALS SIMULATOR
       ========================================================= */
    function initReactivity() {
        simTitle.innerHTML = 'Reactivity of Metals (Displacement)';
        simDesc.innerHTML = 'Observe how different metals react with acid to determine their reactivity series.';
        
        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card bg-dark text-white border-0 h-100 p-3 text-center" id="react-mg">
                        <h5 class="fw-bold text-info mb-3">Magnesium (Mg)</h5>
                        <div class="position-relative mx-auto mb-3" style="width:80px; height:120px; border:2px solid rgba(255,255,255,0.2); border-top:none; border-radius:0 0 10px 10px; background:rgba(255,255,255,0.05);">
                            <div class="position-absolute bottom-0 w-100" style="height:70%; background:rgba(0,255,255,0.1); border-radius:0 0 8px 8px;"></div>
                            <div class="position-absolute" style="bottom:10px; left:30px; width:20px; height:60px; background:#e2e8f0; border-radius:2px;"></div>
                            <div id="bubbles-mg" class="position-absolute w-100 h-100 overflow-hidden" style="top:0; left:0; pointer-events:none;"></div>
                        </div>
                        <button class="btn btn-sm btn-outline-info w-100" onclick="startReactivity('mg')">Add Acid</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark text-white border-0 h-100 p-3 text-center" id="react-zn">
                        <h5 class="fw-bold text-warning mb-3">Zinc (Zn)</h5>
                        <div class="position-relative mx-auto mb-3" style="width:80px; height:120px; border:2px solid rgba(255,255,255,0.2); border-top:none; border-radius:0 0 10px 10px; background:rgba(255,255,255,0.05);">
                            <div class="position-absolute bottom-0 w-100" style="height:70%; background:rgba(0,255,255,0.1); border-radius:0 0 8px 8px;"></div>
                            <div class="position-absolute" style="bottom:10px; left:30px; width:20px; height:60px; background:#94a3b8; border-radius:2px;"></div>
                            <div id="bubbles-zn" class="position-absolute w-100 h-100 overflow-hidden" style="top:0; left:0; pointer-events:none;"></div>
                        </div>
                        <button class="btn btn-sm btn-outline-warning w-100" onclick="startReactivity('zn')">Add Acid</button>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-dark text-white border-0 h-100 p-3 text-center" id="react-cu">
                        <h5 class="fw-bold text-danger mb-3">Copper (Cu)</h5>
                        <div class="position-relative mx-auto mb-3" style="width:80px; height:120px; border:2px solid rgba(255,255,255,0.2); border-top:none; border-radius:0 0 10px 10px; background:rgba(255,255,255,0.05);">
                            <div class="position-absolute bottom-0 w-100" style="height:70%; background:rgba(0,255,255,0.1); border-radius:0 0 8px 8px;"></div>
                            <div class="position-absolute" style="bottom:10px; left:30px; width:20px; height:60px; background:#b45309; border-radius:2px;"></div>
                            <div id="bubbles-cu" class="position-absolute w-100 h-100 overflow-hidden" style="top:0; left:0; pointer-events:none;"></div>
                        </div>
                        <button class="btn btn-sm btn-outline-danger w-100" onclick="startReactivity('cu')">Add Acid</button>
                    </div>
                </div>
            </div>
            <div class="mt-4 p-3 bg-light rounded text-center border">
                <h6 class="fw-bold mb-2">Observation Panel</h6>
                <p id="reactivity-obs" class="text-muted mb-0">Select a metal and add acid to observe the reaction.</p>
            </div>
        `;
        
        theoryContainer.innerHTML = `
            <p>Metals differ in their reactivity with acids. A more reactive metal will displace hydrogen from the acid more readily, resulting in a vigorous reaction with rapid effervescence (bubbling) of hydrogen gas.</p>
            <ul>
                <li><strong>Magnesium (Mg):</strong> Highly reactive, produces many bubbles quickly.</li>
                <li><strong>Zinc (Zn):</strong> Moderately reactive, produces a steady stream of bubbles.</li>
                <li><strong>Copper (Cu):</strong> Least reactive (below hydrogen in the series), produces no reaction with dilute acids.</li>
            </ul>
        `;
        
        window.reactivityIntervals = {};
        
        window.startReactivity = function(metal) {
            const container = document.getElementById('bubbles-' + metal);
            const obs = document.getElementById('reactivity-obs');
            container.innerHTML = '';
            if (window.reactivityIntervals[metal]) clearInterval(window.reactivityIntervals[metal]);
            
            if (metal === 'mg') {
                obs.innerHTML = "<strong class='text-info'>Magnesium:</strong> Vigorous reaction! Rapid bubbling indicates high reactivity.";
                createBubbles(container, 150, 40);
            } else if (metal === 'zn') {
                obs.innerHTML = "<strong class='text-warning'>Zinc:</strong> Moderate reaction. Steady bubbling indicates moderate reactivity.";
                createBubbles(container, 400, 20);
            } else if (metal === 'cu') {
                obs.innerHTML = "<strong class='text-danger'>Copper:</strong> No reaction. Copper is less reactive than hydrogen.";
            }
        };
        
        function createBubbles(container, intervalMs, countLimit) {
            let count = 0;
            window.reactivityIntervals[container.id] = setInterval(() => {
                if(count >= countLimit) {
                    clearInterval(window.reactivityIntervals[container.id]);
                    return;
                }
                const bubble = document.createElement('div');
                bubble.style.position = 'absolute';
                bubble.style.bottom = '20px';
                bubble.style.left = Math.floor(Math.random() * 40 + 20) + 'px';
                const size = Math.floor(Math.random() * 4 + 3) + 'px';
                bubble.style.width = size;
                bubble.style.height = size;
                bubble.style.borderRadius = '50%';
                bubble.style.border = '1px solid rgba(255,255,255,0.8)';
                bubble.style.transition = 'all 1s ease-out';
                container.appendChild(bubble);
                
                setTimeout(() => {
                    bubble.style.bottom = '80px';
                    bubble.style.opacity = '0';
                }, 50);
                setTimeout(() => {
                    if (bubble.parentNode) bubble.parentNode.removeChild(bubble);
                }, 1050);
                
                count++;
            }, intervalMs);
        }
    }

    /* =========================================================
       9. ACIDS AND BASES USING INDICATORS SIMULATOR
    ========================================================= */
    function initAcidBaseIndicators() {
        simTitle.innerText = "9: Acids and Bases Using Indicators";
        simDesc.innerText  = "To identify acids and bases using litmus paper and universal indicator with hydrochloric acid and sodium hydroxide.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-droplet-half text-danger fs-3"></i>
                <h5 class="fw-bold mb-0">Acids and Bases Using Indicators — Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To identify acids and bases.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus &amp; Materials</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Test tubes</li>
                            <li>Litmus paper (red &amp; blue)</li>
                            <li>Universal indicator</li>
                            <li>Hydrochloric acid (HCl)</li>
                            <li>Sodium hydroxide (NaOH)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-info-circle me-2"></i>Key Concept — pH Scale</h6>
                <div class="d-flex align-items-center gap-1 my-2" style="height: 28px; border-radius: 6px; overflow: hidden;">
                    <div style="flex:1; background:#dc2626; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px; font-weight:bold;">1</div>
                    <div style="flex:1; background:#ea580c; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">2</div>
                    <div style="flex:1; background:#f97316; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">3</div>
                    <div style="flex:1; background:#fb923c; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">4</div>
                    <div style="flex:1; background:#fbbf24; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">5</div>
                    <div style="flex:1; background:#fde047; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">6</div>
                    <div style="flex:1; background:#86efac; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px; font-weight:bold;">7</div>
                    <div style="flex:1; background:#4ade80; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">8</div>
                    <div style="flex:1; background:#22d3ee; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">9</div>
                    <div style="flex:1; background:#38bdf8; height:100%; display:flex; align-items:center; justify-content:center; color:#1e293b; font-size:10px;">10</div>
                    <div style="flex:1; background:#818cf8; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">11</div>
                    <div style="flex:1; background:#6366f1; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">12</div>
                    <div style="flex:1; background:#7c3aed; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">13</div>
                    <div style="flex:1; background:#6b21a8; height:100%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px;">14</div>
                </div>
                <div class="d-flex justify-content-between small text-muted mt-1">
                    <span class="text-danger fw-bold">← Acidic (HCl)</span>
                    <span class="text-success fw-bold">Neutral (7)</span>
                    <span class="text-primary fw-bold">Alkaline (NaOH) →</span>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Acid turns <strong>blue litmus red.</strong></li>
                            <li>Base turns <strong>red litmus blue.</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Indicators show whether a solution is acidic or alkaline.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#060d18;">
                        <canvas id="indicatorCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column gap-3">
                    <div class="glass-panel p-3 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-beaker"></i> Select Test Solution</h6>
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-danger text-start fw-bold" id="selectHClBtn">
                                <i class="bi bi-droplet-fill me-2"></i> Hydrochloric Acid (HCl) — pH 1
                            </button>
                            <button class="btn btn-outline-primary text-start fw-bold" id="selectNaOHBtn">
                                <i class="bi bi-droplet me-2"></i> Sodium Hydroxide (NaOH) — pH 13
                            </button>
                            <button class="btn btn-outline-success text-start" id="selectNeutralBtn">
                                <i class="bi bi-water me-2"></i> Distilled Water — pH 7 (Neutral)
                            </button>
                        </div>
                        <hr class="border-secondary my-2">
                        <h6 class="fw-bold mb-2"><i class="bi bi-layers"></i> Apply Indicator</h6>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-warning text-dark fw-bold w-50" id="applyLitmusBtn" disabled>
                                <i class="bi bi-strip me-1"></i> Litmus Paper
                            </button>
                            <button class="btn btn-outline-success w-50" id="applyUniversalBtn" disabled>
                                <i class="bi bi-palette me-1"></i> Universal Indicator
                            </button>
                        </div>
                    </div>
                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="indicatorOutput">
                        <span class="text-info fw-bold">Step 1:</span> Select a test solution (HCl, NaOH, or Distilled Water) to begin.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('indicatorCanvas');
        const ctx = canvas.getContext('2d');
        canvas.width = canvas.parentElement.clientWidth;
        canvas.height = canvas.parentElement.clientWidth * (9 / 16);

        let selectedSolution = null;   // 'acid' | 'base' | 'neutral'
        let indicatorMode   = null;    // 'litmus' | 'universal'
        let animProgress    = 0;       // 0..100
        let animating       = false;

        const selectHClBtn      = document.getElementById('selectHClBtn');
        const selectNaOHBtn     = document.getElementById('selectNaOHBtn');
        const selectNeutralBtn  = document.getElementById('selectNeutralBtn');
        const applyLitmusBtn    = document.getElementById('applyLitmusBtn');
        const applyUniversalBtn = document.getElementById('applyUniversalBtn');
        const output            = document.getElementById('indicatorOutput');

        function enableIndicatorBtns() {
            applyLitmusBtn.disabled    = false;
            applyUniversalBtn.disabled = false;
        }

        function resetIndicator() {
            indicatorMode = null;
            animProgress  = 0;
            animating     = false;
        }

        selectHClBtn.onclick = () => {
            selectedSolution = 'acid';
            selectHClBtn.className     = 'btn btn-danger text-start fw-bold';
            selectNaOHBtn.className    = 'btn btn-outline-primary text-start fw-bold';
            selectNeutralBtn.className = 'btn btn-outline-success text-start';
            resetIndicator();
            enableIndicatorBtns();
            output.innerHTML = `<span class="text-danger fw-bold">HCl (Strong Acid) Selected — pH 1</span><br>Now choose an indicator to apply.`;
        };

        selectNaOHBtn.onclick = () => {
            selectedSolution = 'base';
            selectNaOHBtn.className    = 'btn btn-primary text-start fw-bold';
            selectHClBtn.className     = 'btn btn-outline-danger text-start fw-bold';
            selectNeutralBtn.className = 'btn btn-outline-success text-start';
            resetIndicator();
            enableIndicatorBtns();
            output.innerHTML = `<span class="text-primary fw-bold">NaOH (Strong Base) Selected — pH 13</span><br>Now choose an indicator to apply.`;
        };

        selectNeutralBtn.onclick = () => {
            selectedSolution = 'neutral';
            selectNeutralBtn.className = 'btn btn-success text-start';
            selectHClBtn.className     = 'btn btn-outline-danger text-start fw-bold';
            selectNaOHBtn.className    = 'btn btn-outline-primary text-start fw-bold';
            resetIndicator();
            enableIndicatorBtns();
            output.innerHTML = `<span class="text-success fw-bold">Distilled Water (Neutral) Selected — pH 7</span><br>Now choose an indicator to apply.`;
        };

        applyLitmusBtn.onclick = () => {
            if (!selectedSolution) return;
            indicatorMode = 'litmus';
            animProgress  = 0;
            animating     = true;
            applyLitmusBtn.className    = 'btn btn-warning text-dark fw-bold w-50';
            applyUniversalBtn.className = 'btn btn-outline-success w-50';

            if (selectedSolution === 'acid') {
                output.innerHTML = `<span class="text-warning fw-bold">Litmus Paper Test — HCl (Acid):</span><br>
                    • <strong>Blue litmus paper turns RED</strong> ✅<br>
                    • Red litmus paper remains RED (no change)<br>
                    <span class="text-danger">Conclusion: The solution is <strong>ACIDIC</strong>.</span>`;
            } else if (selectedSolution === 'base') {
                output.innerHTML = `<span class="text-warning fw-bold">Litmus Paper Test — NaOH (Base):</span><br>
                    • <strong>Red litmus paper turns BLUE</strong> ✅<br>
                    • Blue litmus paper remains BLUE (no change)<br>
                    <span class="text-primary">Conclusion: The solution is <strong>ALKALINE (Basic)</strong>.</span>`;
            } else {
                output.innerHTML = `<span class="text-warning fw-bold">Litmus Paper Test — Distilled Water (Neutral):</span><br>
                    • <strong>No colour change</strong> on either litmus paper<br>
                    <span class="text-success">Conclusion: The solution is <strong>NEUTRAL</strong> (pH 7).</span>`;
            }
        };

        applyUniversalBtn.onclick = () => {
            if (!selectedSolution) return;
            indicatorMode = 'universal';
            animProgress  = 0;
            animating     = true;
            applyUniversalBtn.className = 'btn btn-success w-50';
            applyLitmusBtn.className    = 'btn btn-outline-warning text-dark fw-bold w-50';

            if (selectedSolution === 'acid') {
                output.innerHTML = `<span class="text-success fw-bold">Universal Indicator — HCl (Acid):</span><br>
                    • Indicator turns <strong style="color:#dc2626;">BRIGHT RED</strong> (pH 1) ✅<br>
                    <span class="text-danger">Conclusion: The solution is strongly <strong>ACIDIC</strong>.</span>`;
            } else if (selectedSolution === 'base') {
                output.innerHTML = `<span class="text-success fw-bold">Universal Indicator — NaOH (Base):</span><br>
                    • Indicator turns <strong style="color:#7c3aed;">DEEP VIOLET/PURPLE</strong> (pH 13) ✅<br>
                    <span class="text-primary">Conclusion: The solution is strongly <strong>ALKALINE</strong>.</span>`;
            } else {
                output.innerHTML = `<span class="text-success fw-bold">Universal Indicator — Distilled Water (Neutral):</span><br>
                    • Indicator turns <strong style="color:#22c55e;">GREEN</strong> (pH 7) ✅<br>
                    <span class="text-success">Conclusion: The solution is <strong>NEUTRAL</strong>.</span>`;
            }
        };

        // pH colours for universal indicator
        const phColors = [
            '#dc2626','#ea580c','#f97316','#fb923c','#fbbf24',
            '#fde047','#86efac','#4ade80','#22d3ee','#38bdf8',
            '#818cf8','#6366f1','#7c3aed','#6b21a8'
        ];

        function getSolutionColor(sol) {
            if (sol === 'acid')    return 'rgba(239,68,68,0.35)';
            if (sol === 'base')    return 'rgba(99,102,241,0.35)';
            return 'rgba(56,189,248,0.2)';
        }

        function draw() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = '#1e293b'; ctx.fillRect(0, H - 20, W, 20);

            // ---- Draw two test tubes side by side ----
            const tubeConfigs = [
                { x: W * 0.32, label: 'Blue Litmus',  defaultColor: 'rgba(56,189,248,0.3)' },
                { x: W * 0.52, label: 'Red Litmus',   defaultColor: 'rgba(239,68,68,0.3)'  },
            ];

            const tubeW = 36;
            const tubeH = 130;
            const by    = H - 22;

            if (indicatorMode === 'litmus' || indicatorMode === null) {
                tubeConfigs.forEach((tc) => {
                    const tx = tc.x;

                    // Tube outline (flat bottom)
                    ctx.strokeStyle = 'rgba(255,255,255,0.85)'; ctx.lineWidth = 3;
                    ctx.beginPath();
                    ctx.moveTo(tx - tubeW/2, by - tubeH);
                    ctx.lineTo(tx - tubeW/2, by);
                    ctx.lineTo(tx + tubeW/2, by);
                    ctx.lineTo(tx + tubeW/2, by - tubeH);
                    ctx.stroke();

                    // Solution fill
                    let liqColor = getSolutionColor(selectedSolution);
                    if (selectedSolution && indicatorMode === 'litmus' && animProgress > 0) {
                        const prog = Math.min(animProgress / 100, 1);
                        if (tc.label === 'Blue Litmus') {
                            liqColor = selectedSolution === 'acid'
                                ? `rgba(239,68,68,${0.25 + prog * 0.4})`
                                : getSolutionColor(selectedSolution);
                        } else {
                            liqColor = selectedSolution === 'base'
                                ? `rgba(99,102,241,${0.25 + prog * 0.4})`
                                : getSolutionColor(selectedSolution);
                        }
                    }
                    ctx.fillStyle = liqColor;
                    ctx.fillRect(tx - tubeW/2 + 3, by - tubeH + 40, tubeW - 6, tubeH - 42);

                    // Litmus paper strip inside tube
                    const stripY  = by - tubeH + 10;
                    const stripH  = tubeH - 15;
                    let stripColor = (tc.label === 'Blue Litmus') ? '#38bdf8' : '#ef4444';
                    if (selectedSolution && indicatorMode === 'litmus' && animProgress > 50) {
                        if (tc.label === 'Blue Litmus' && selectedSolution === 'acid') {
                            stripColor = `rgb(${Math.round(56 + (215-56)*(animProgress-50)/50)},${Math.round(189-(189)*(animProgress-50)/50)},${Math.round(248-(248)*(animProgress-50)/50)})`;
                        } else if (tc.label === 'Red Litmus' && selectedSolution === 'base') {
                            stripColor = `rgb(${Math.round(239-(239)*(animProgress-50)/50)},${Math.round(68+(102-68)*(animProgress-50)/50)},${Math.round(68+(241-68)*(animProgress-50)/50)})`;
                        }
                    }
                    ctx.fillStyle = stripColor;
                    ctx.fillRect(tx - 4, stripY, 8, stripH);
                    ctx.strokeStyle = 'rgba(255,255,255,0.5)'; ctx.lineWidth = 1;
                    ctx.strokeRect(tx - 4, stripY, 8, stripH);

                    // Label
                    ctx.fillStyle = '#94a3b8'; ctx.font = 'bold 10px Outfit';
                    ctx.textAlign = 'center';
                    ctx.fillText(tc.label, tx, by - tubeH - 6);
                    ctx.textAlign = 'left';
                });
            }

            // ---- Universal Indicator test tube (right side) ----
            const utx = W * 0.74;
            ctx.strokeStyle = 'rgba(255,255,255,0.85)'; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(utx - tubeW/2, by - tubeH);
            ctx.lineTo(utx - tubeW/2, by);
            ctx.lineTo(utx + tubeW/2, by);
            ctx.lineTo(utx + tubeW/2, by - tubeH);
            ctx.stroke();

            let uniColor = 'rgba(148,163,184,0.2)';
            if (selectedSolution && indicatorMode === 'universal' && animProgress > 0) {
                const prog = Math.min(animProgress / 100, 1);
                if (selectedSolution === 'acid')    uniColor = `rgba(220,38,38,${0.15 + prog * 0.55})`;
                if (selectedSolution === 'base')    uniColor = `rgba(109,40,217,${0.15 + prog * 0.55})`;
                if (selectedSolution === 'neutral') uniColor = `rgba(34,197,94,${0.15 + prog * 0.55})`;
            } else if (selectedSolution && indicatorMode === null) {
                uniColor = getSolutionColor(selectedSolution);
            }
            ctx.fillStyle = uniColor;
            ctx.fillRect(utx - tubeW/2 + 3, by - tubeH + 40, tubeW - 6, tubeH - 42);

            // Universal label
            ctx.fillStyle = '#94a3b8'; ctx.font = 'bold 10px Outfit';
            ctx.textAlign = 'center';
            ctx.fillText('Universal Ind.', utx, by - tubeH - 6);
            ctx.textAlign = 'left';

            // pH reading badge (universal)
            if (indicatorMode === 'universal' && animProgress >= 80) {
                const phVal = selectedSolution === 'acid' ? 1 : selectedSolution === 'base' ? 13 : 7;
                const badgeColor = phColors[phVal - 1];
                ctx.fillStyle = badgeColor;
                ctx.beginPath(); ctx.roundRect(utx - 22, by - tubeH - 35, 44, 22, 6); ctx.fill();
                ctx.fillStyle = phVal < 5 || phVal > 10 ? '#fff' : '#1e293b';
                ctx.font = 'bold 11px Outfit';
                ctx.textAlign = 'center';
                ctx.fillText(`pH ${phVal}`, utx, by - tubeH - 19);
                ctx.textAlign = 'left';
            }

            // Animate progress
            if (animating && animProgress < 100) {
                animProgress += 1.2;
            } else if (animProgress >= 100) {
                animating = false;
            }

            // Labels for columns
            ctx.fillStyle = '#64748b'; ctx.font = 'italic 11px Outfit';
            ctx.textAlign = 'center';
            if (selectedSolution) {
                const solLabel = selectedSolution === 'acid' ? 'HCl Solution' : selectedSolution === 'base' ? 'NaOH Solution' : 'H₂O (Neutral)';
                ctx.fillText(`← ${solLabel} →`, W * 0.52, by + 14);
            }
            ctx.textAlign = 'left';

            requestAnimationFrame(draw);
        }

        draw();
    }

    /* =========================================================
       NEUTRALIZATION REACTION SIMULATOR
    ========================================================= */
    function initNeutralizationReaction() {
        simTitle.innerText = "9: Neutralization Reaction";
        simDesc.innerText  = "To study the acid-base reaction between Hydrochloric acid and Sodium hydroxide, observing the temperature increase.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-thermometer-half text-danger fs-3"></i>
                <h5 class="fw-bold mb-0">Neutralization Reaction — Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To study acid–base reaction.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus &amp; Materials</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Beaker</li>
                            <li>Thermometer</li>
                            <li>Measuring cylinder</li>
                            <li>Hydrochloric acid (HCl)</li>
                            <li>Sodium hydroxide (NaOH)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <ul class="mb-0 small ps-3">
                            <li>The temperature of the mixture increases.</li>
                            <li><strong>Observation:</strong> Temperature increases.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Neutralization produces salt and water.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0b131e;">
                        <canvas id="neutralizationCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-gear-fill"></i> Experiment Controls</h6>
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-danger text-start fw-bold" id="pourHClBtn">
                                <i class="bi bi-funnel me-2"></i> 1. Pour 50ml HCl (Acid)
                            </button>
                            <button class="btn btn-outline-primary text-start fw-bold" id="pourNaOHBtn" disabled>
                                <i class="bi bi-funnel-fill me-2"></i> 2. Pour 50ml NaOH (Base)
                            </button>
                            <button class="btn btn-outline-secondary text-start" id="resetNeutralizationBtn">
                                <i class="bi bi-arrow-counterclockwise me-2"></i> Reset Experiment
                            </button>
                        </div>
                    </div>
                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="neutralizationOutput">
                        <span class="text-info fw-bold">Step 1:</span> Click "1. Pour 50ml HCl (Acid)" to add hydrochloric acid to the beaker.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('neutralizationCanvas');
        const ctx = canvas.getContext('2d');
        
        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9 / 16);
        }
        resizeCanvas();

        let phase = 'idle'; // 'idle' | 'pouring_hcl' | 'hcl_poured' | 'pouring_naoh' | 'mixing' | 'complete'
        let hclLevel = 50; // remaining in cylinder
        let naohLevel = 50; // remaining in cylinder
        let beakerLevel = 0; // level in beaker (0 to 100)
        let temperature = 25.0; // initial temp
        let mixProgress = 0;
        let heatWaveY = 0;

        const pourHClBtn = document.getElementById('pourHClBtn');
        const pourNaOHBtn = document.getElementById('pourNaOHBtn');
        const resetBtn = document.getElementById('resetNeutralizationBtn');
        const output = document.getElementById('neutralizationOutput');

        pourHClBtn.onclick = () => {
            if (phase !== 'idle') return;
            phase = 'pouring_hcl';
            pourHClBtn.disabled = true;
            pourHClBtn.className = 'btn btn-danger text-start fw-bold';
            output.innerHTML = `<span class="text-warning fw-bold">Pouring HCl...</span><br>Adding 50ml Hydrochloric acid into the beaker.`;
        };

        pourNaOHBtn.onclick = () => {
            if (phase !== 'hcl_poured') return;
            phase = 'pouring_naoh';
            pourNaOHBtn.disabled = true;
            pourNaOHBtn.className = 'btn btn-primary text-start fw-bold';
            output.innerHTML = `<span class="text-warning fw-bold">Pouring NaOH...</span><br>Adding 50ml Sodium Hydroxide into the beaker.`;
        };

        resetBtn.onclick = () => {
            phase = 'idle';
            hclLevel = 50;
            naohLevel = 50;
            beakerLevel = 0;
            temperature = 25.0;
            mixProgress = 0;
            pourHClBtn.disabled = false;
            pourHClBtn.className = 'btn btn-outline-danger text-start fw-bold';
            pourNaOHBtn.disabled = true;
            pourNaOHBtn.className = 'btn btn-outline-primary text-start fw-bold';
            output.innerHTML = `<span class="text-info fw-bold">Step 1:</span> Click "1. Pour 50ml HCl (Acid)" to add hydrochloric acid to the beaker.`;
        };

        function drawNeutralization() {
            if (document.getElementById('neutralizationCanvas') !== canvas) return; // stop animation loop if tab changed
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = '#1e293b';
            ctx.fillRect(0, H - 20, W, 20);

            // Beaker coordinates (Center)
            const bx = W * 0.5;
            const by = H - 22;
            const beakerW = 90;
            const beakerH = 110;

            // Draw Beaker Liquid
            if (beakerLevel > 0) {
                const fillH = (beakerLevel / 100) * (beakerH - 20);
                if (phase === 'complete' || phase === 'mixing') {
                    ctx.fillStyle = 'rgba(56, 189, 248, 0.25)';
                } else {
                    ctx.fillStyle = 'rgba(239, 68, 68, 0.15)';
                }
                ctx.beginPath();
                ctx.roundRect(bx - beakerW/2 + 4, by - fillH, beakerW - 8, fillH, [0, 0, 8, 8]);
                ctx.fill();

                ctx.strokeStyle = 'rgba(255,255,255,0.4)';
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(bx - beakerW/2 + 4, by - fillH);
                ctx.lineTo(bx + beakerW/2 - 4, by - fillH);
                ctx.stroke();
            }

            // Draw Beaker Outline
            ctx.strokeStyle = 'rgba(255,255,255,0.9)';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(bx - beakerW/2, by - beakerH);
            ctx.lineTo(bx - beakerW/2, by);
            ctx.lineTo(bx + beakerW/2, by);
            ctx.lineTo(bx + beakerW/2, by - beakerH);
            ctx.stroke();

            // Beaker Graduations
            ctx.strokeStyle = 'rgba(255,255,255,0.4)';
            ctx.lineWidth = 1;
            for (let i = 20; i <= 80; i += 20) {
                const gy = by - (i / 100) * (beakerH - 20);
                ctx.beginPath();
                ctx.moveTo(bx + beakerW/2 - 12, gy);
                ctx.lineTo(bx + beakerW/2 - 3, gy);
                ctx.stroke();
                ctx.fillStyle = 'rgba(255,255,255,0.5)';
                ctx.font = '7px Outfit';
                ctx.fillText(`${i}ml`, bx + beakerW/2 - 32, gy + 3);
            }

            ctx.fillStyle = '#94a3b8';
            ctx.font = 'bold 10px Outfit';
            ctx.textAlign = 'center';
            ctx.fillText('Beaker', bx, by + 13);

            // Draw Thermometer in Beaker
            const thermX = bx - 15;
            const thermY = by - beakerH - 20;
            const thermH = 120;
            const thermW = 8;
            const bulbR = 8;

            ctx.strokeStyle = 'rgba(255, 255, 255, 0.8)';
            ctx.lineWidth = 2;
            ctx.fillStyle = '#0f172a';
            ctx.beginPath();
            ctx.roundRect(thermX - thermW/2, thermY, thermW, thermH, 4);
            ctx.fill();
            ctx.stroke();

            ctx.beginPath();
            ctx.arc(thermX, thermY + thermH, bulbR, 0, Math.PI * 2);
            ctx.fillStyle = '#ef4444';
            ctx.fill();
            ctx.strokeStyle = 'rgba(255, 255, 255, 0.8)';
            ctx.stroke();

            const maxTemp = 50.0;
            const minTemp = 10.0;
            const tempPercent = (temperature - minTemp) / (maxTemp - minTemp);
            const columnH = tempPercent * (thermH - 20);
            ctx.fillStyle = '#ef4444';
            ctx.fillRect(thermX - 2, thermY + thermH - bulbR - columnH, 4, columnH);

            ctx.fillStyle = '#ffffff';
            ctx.font = 'bold 9px Outfit';
            ctx.fillText(`${temperature.toFixed(1)}°C`, thermX + 28, thermY + thermH - bulbR - columnH + 4);

            // Left Cylinder (HCl)
            const cy1x = W * 0.2;
            const cyH = 100;
            const cyW = 24;

            if (phase === 'pouring_hcl') {
                ctx.save();
                ctx.translate(bx - 30, by - beakerH - 10);
                ctx.rotate(-Math.PI / 3);
                ctx.strokeStyle = 'rgba(255,255,255,0.85)';
                ctx.strokeRect(-cyW/2, -cyH, cyW, cyH);
                const remH = (hclLevel / 50) * (cyH - 15);
                ctx.fillStyle = 'rgba(239, 68, 68, 0.3)';
                ctx.fillRect(-cyW/2 + 2, -remH + 2, cyW - 4, remH - 4);
                ctx.restore();

                ctx.fillStyle = 'rgba(239, 68, 68, 0.4)';
                ctx.fillRect(bx - 12, by - beakerH, 4, beakerH - (beakerLevel / 100) * (beakerH - 20));

                hclLevel -= 0.5;
                beakerLevel += 0.5;
                if (hclLevel <= 0) {
                    hclLevel = 0;
                    beakerLevel = 50;
                    phase = 'hcl_poured';
                    pourNaOHBtn.disabled = false;
                    output.innerHTML = `<span class="text-success fw-bold">HCl Poured.</span><br>Initial temperature: <strong>25.0°C</strong>.<br>Now click "2. Pour 50ml NaOH (Base)" to start the neutralization reaction.`;
                }
            } else if (phase === 'idle' || hclLevel > 0) {
                ctx.strokeStyle = 'rgba(255,255,255,0.85)'; ctx.lineWidth = 2;
                ctx.strokeRect(cy1x - cyW/2, by - cyH, cyW, cyH);
                const remH = (hclLevel / 50) * (cyH - 15);
                ctx.fillStyle = 'rgba(239, 68, 68, 0.3)';
                ctx.fillRect(cy1x - cyW/2 + 2, by - remH, cyW - 4, remH);

                ctx.fillStyle = '#94a3b8'; ctx.font = 'bold 9px Outfit';
                ctx.fillText('HCl (Acid)', cy1x, by + 12);
            }

            // Right Cylinder (NaOH)
            const cy2x = W * 0.8;

            if (phase === 'pouring_naoh') {
                ctx.save();
                ctx.translate(bx + 30, by - beakerH - 10);
                ctx.rotate(Math.PI / 3);
                ctx.strokeStyle = 'rgba(255,255,255,0.85)';
                ctx.strokeRect(-cyW/2, -cyH, cyW, cyH);
                const remH = (naohLevel / 50) * (cyH - 15);
                ctx.fillStyle = 'rgba(99, 102, 241, 0.3)';
                ctx.fillRect(-cyW/2 + 2, -remH + 2, cyW - 4, remH - 4);
                ctx.restore();

                ctx.fillStyle = 'rgba(99, 102, 241, 0.4)';
                ctx.fillRect(bx + 8, by - beakerH, 4, beakerH - (beakerLevel / 100) * (beakerH - 20));

                naohLevel -= 0.5;
                beakerLevel += 0.5;
                temperature += 0.165;
                if (naohLevel <= 0) {
                    naohLevel = 0;
                    beakerLevel = 100;
                    phase = 'mixing';
                }
            } else if (phase === 'mixing') {
                mixProgress += 1;
                if (temperature < 41.5) {
                    temperature += 0.1;
                } else {
                    temperature = 41.5;
                }

                heatWaveY -= 1.5;
                if (heatWaveY < -30) heatWaveY = 0;

                ctx.strokeStyle = 'rgba(239, 68, 68, 0.3)';
                ctx.lineWidth = 1.5;
                for (let i = -2; i <= 2; i++) {
                    ctx.beginPath();
                    const waveX = bx + i * 15;
                    const waveY = by - beakerH - 5 + heatWaveY;
                    ctx.moveTo(waveX, waveY);
                    ctx.quadraticCurveTo(waveX + 4, waveY - 8, waveX - 4, waveY - 16);
                    ctx.stroke();
                }

                if (mixProgress >= 80) {
                    phase = 'complete';
                    output.innerHTML = `<span class="text-success fw-bold">Experiment Complete!</span><br>
                    • <strong>Observation:</strong> Temperature increased from 25.0°C to 41.5°C (ΔT = +16.5°C).<br>
                    • <strong>Conclusion:</strong> Acid-base neutralization produces NaCl (Salt) and H₂O (Water). It is an exothermic reaction.`;
                }
            } else if (phase === 'complete') {
                temperature = 41.5;
                ctx.strokeStyle = 'rgba(239, 68, 68, 0.15)';
                ctx.lineWidth = 1;
                for (let i = -1; i <= 1; i++) {
                    ctx.beginPath();
                    const waveX = bx + i * 18;
                    const waveY = by - beakerH - 12;
                    ctx.moveTo(waveX, waveY);
                    ctx.quadraticCurveTo(waveX + 2, waveY - 5, waveX - 2, waveY - 10);
                    ctx.stroke();
                }
            } else if (naohLevel > 0) {
                ctx.strokeStyle = 'rgba(255,255,255,0.85)'; ctx.lineWidth = 2;
                ctx.strokeRect(cy2x - cyW/2, by - cyH, cyW, cyH);
                const remH = (naohLevel / 50) * (cyH - 15);
                ctx.fillStyle = 'rgba(99, 102, 241, 0.3)';
                ctx.fillRect(cy2x - cyW/2 + 2, by - remH, cyW - 4, remH);

                ctx.fillStyle = '#94a3b8'; ctx.font = 'bold 9px Outfit';
                ctx.fillText('NaOH (Base)', cy2x, by + 12);
            }

            requestAnimationFrame(drawNeutralization);
        }

        drawNeutralization();
    }

    /* =========================================================
       5. CHROMATOGRAPHY EXPERIMENT SIMULATOR
    ========================================================= */
    function initChromatography() {
        simTitle.innerText = "5: Chromatography Experiment";
        simDesc.innerText  = "To separate coloured substances using chromatography paper, solvent, pencil baseline, and capillary tube.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-palette text-warning fs-3"></i>
                <h5 class="fw-bold mb-0">Chromatography Experiment Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To separate coloured substances.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Chromatography paper</li>
                            <li>Solvent</li>
                            <li>Beaker</li>
                            <li>Pencil</li>
                            <li>Capillary tube</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Put a spot of ink on chromatography paper.</li>
                    <li>Place the paper in solvent.</li>
                    <li>Allow solvent to move up the paper.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <p class="mb-0 small font-weight-bold">Different colours separate into bands.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Chromatography separates substances according to their solubility</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0a0f1d;">
                        <canvas id="chromCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Procedure Steps</h6>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-warning text-dark text-start fw-bold" id="chStep1Btn">
                                <i class="bi bi-1-circle-fill me-2"></i> 1. Spot Ink with Capillary Tube
                            </button>
                            <button class="btn btn-outline-info text-start" id="chStep2Btn" disabled>
                                <i class="bi bi-2-circle-fill me-2"></i> 2. Place Paper in Solvent
                            </button>
                            <button class="btn btn-outline-success text-start" id="chStep3Btn" disabled>
                                <i class="bi bi-3-circle-fill me-2"></i> 3. Run &amp; Separate Dye Bands
                            </button>
                        </div>

                        <button class="btn btn-danger w-100" id="resetChromBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="chromOutput">
                        <span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Spot Ink with Capillary Tube" to apply an ink dot onto the pencil baseline.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('chromCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let step = 0; // 0: init, 1: spotted, 2: in solvent, 3: running/done
        let solventProgress = 0; // 0 to 100

        const chStep1Btn = document.getElementById('chStep1Btn');
        const chStep2Btn = document.getElementById('chStep2Btn');
        const chStep3Btn = document.getElementById('chStep3Btn');
        const resetChromBtn = document.getElementById('resetChromBtn');
        const output = document.getElementById('chromOutput');

        chStep1Btn.onclick = () => {
            step = 1;
            chStep1Btn.className = "btn btn-warning text-dark text-start fw-bold";
            chStep2Btn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Step 1 Complete:</span> Dark ink spot placed on pencil baseline using capillary tube. Click Step 2.`;
        };

        chStep2Btn.onclick = () => {
            if (step < 1) return;
            step = 2;
            chStep2Btn.className = "btn btn-info text-start text-white";
            chStep3Btn.disabled = false;
            output.innerHTML = `<span class="text-info fw-bold">Step 2 Complete:</span> Paper placed in beaker with solvent level below the pencil line. Click Step 3.`;
        };

        chStep3Btn.onclick = () => {
            if (step < 2) return;
            step = 3;
            chStep3Btn.className = "btn btn-success text-start";
            output.innerHTML = `<span class="text-primary fw-bold">Step 3 Active:</span> Solvent is moving up the paper strip via capillary action...`;
        };

        resetChromBtn.onclick = () => {
            step = 0;
            solventProgress = 0;
            chStep1Btn.className = "btn btn-outline-warning text-dark text-start fw-bold";
            chStep1Btn.disabled = false;
            chStep2Btn.className = "btn btn-outline-info text-start";
            chStep2Btn.disabled = true;
            chStep3Btn.className = "btn btn-outline-success text-start";
            chStep3Btn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Spot Ink with Capillary Tube" to apply an ink dot onto the pencil baseline.`;
        };

        function drawChromatography() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b"; ctx.fillRect(0, H - 20, W, 20);

            // Beaker
            const bx = W * 0.5;
            const by = H - 20;
            const bW = 180;
            const bH = 220;

            ctx.strokeStyle = "rgba(255,255,255,0.85)"; ctx.lineWidth = 3.5;
            ctx.beginPath();
            ctx.moveTo(bx - bW/2, by - bH);
            ctx.lineTo(bx - bW/2, by);
            ctx.lineTo(bx + bW/2, by);
            ctx.lineTo(bx + bW/2, by - bH);
            ctx.stroke();

            // Solvent Bath at bottom (25px high)
            ctx.fillStyle = "rgba(56, 189, 248, 0.25)";
            ctx.fillRect(bx - bW/2 + 4, by - 30, bW - 8, 28);
            ctx.fillStyle = "#38bdf8"; ctx.font = "10px Outfit";
            ctx.fillText("Solvent", bx - bW/2 + 10, by - 10);

            // Chromatography Paper Strip
            const pW = 80;
            const pH = 230;
            const pX = bx - pW/2;
            const pY = step >= 2 ? by - pH + 20 : by - pH - 10;

            ctx.fillStyle = "#f8fafc";
            ctx.fillRect(pX, pY, pW, pH);
            ctx.strokeStyle = "#cbd5e1"; ctx.lineWidth = 1;
            ctx.strokeRect(pX, pY, pW, pH);

            // Pencil Baseline (drawn 40px from bottom of paper)
            const lineY = pY + pH - 40;
            ctx.strokeStyle = "#94a3b8"; ctx.lineWidth = 1.5;
            ctx.beginPath(); ctx.moveTo(pX + 5, lineY); ctx.lineTo(pX + pW - 5, lineY); ctx.stroke();
            ctx.fillStyle = "#94a3b8"; ctx.font = "9px Outfit";
            ctx.fillText("Pencil Baseline", pX + pW + 5, lineY + 3);

            // Spot of Ink
            if (step >= 1) {
                const spotX = pX + pW/2;
                if (step < 3) {
                    ctx.fillStyle = "#0f172a";
                    ctx.beginPath(); ctx.arc(spotX, lineY, 4, 0, Math.PI*2); ctx.fill();
                } else {
                    // Running & Separating into bands
                    if (solventProgress < 100) solventProgress += 0.4;

                    const maxTravel = 130;
                    const travel = (solventProgress / 100) * maxTravel;

                    // Solvent Front Line
                    const frontY = lineY - travel;
                    ctx.strokeStyle = "rgba(56, 189, 248, 0.8)"; ctx.lineWidth = 2;
                    ctx.beginPath(); ctx.moveTo(pX + 2, frontY); ctx.lineTo(pX + pW - 2, frontY); ctx.stroke();
                    ctx.fillStyle = "#38bdf8"; ctx.font = "9px Outfit";
                    ctx.fillText("Solvent Front", pX - 65, frontY + 3);

                    // Separated Color Bands
                    // Band 1: Yellow (Highest Rf, moves fastest)
                    const yY = lineY - travel * 0.85;
                    ctx.fillStyle = "#eab308";
                    ctx.beginPath(); ctx.ellipse(spotX, yY, 8, 4, 0, 0, Math.PI*2); ctx.fill();

                    // Band 2: Cyan (Medium Rf)
                    const cY = lineY - travel * 0.55;
                    ctx.fillStyle = "#06b6d4";
                    ctx.beginPath(); ctx.ellipse(spotX, cY, 9, 4, 0, 0, Math.PI*2); ctx.fill();

                    // Band 3: Magenta (Lowest Rf, most strongly adsorbed)
                    const mY = lineY - travel * 0.25;
                    ctx.fillStyle = "#ec4899";
                    ctx.beginPath(); ctx.ellipse(spotX, mY, 10, 4, 0, 0, Math.PI*2); ctx.fill();

                    if (solventProgress >= 95) {
                        output.innerHTML = `<span class="text-success fw-bold">Chromatography Complete!</span><br>
                        • <strong>Observation:</strong> Ink separated into distinct Yellow, Cyan, and Magenta color bands.<br>
                        <span class="text-warning">Conclusion:</span> Chromatography separates substances according to their solubility.`;
                    }
                }
            }

            requestAnimationFrame(drawChromatography);
        }

        drawChromatography();
    }

    /* =========================================================
       6. PREPARATION OF HYDROGEN GAS SIMULATOR
    ========================================================= */
    function initPrepHydrogen() {
        simTitle.innerText = "6: Preparation of Hydrogen Gas";
        simDesc.innerText  = "To prepare and test hydrogen gas from zinc granules and dilute hydrochloric acid, testing with a burning splint (squeaky pop).";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-fuel-pump text-primary fs-3"></i>
                <h5 class="fw-bold mb-0">Hydrogen Gas Preparation Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To prepare and test hydrogen gas.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Conical flask</li>
                            <li>Delivery tube</li>
                            <li>Gas jar</li>
                            <li>Zinc granules</li>
                            <li>Dilute hydrochloric acid</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Put zinc granules in a flask.</li>
                    <li>Add dilute hydrochloric acid.</li>
                    <li>Collect the gas produced.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <ul class="mb-0 small ps-3">
                            <li>A colourless gas is produced.</li>
                            <li>Gas burns with a “pop” sound.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">The gas is hydrogen.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#07101e;">
                        <canvas id="h2Canvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Reaction Controls</h6>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-secondary text-start" id="h2Step1Btn">
                                <i class="bi bi-1-circle-fill me-2"></i> 1. Add Zinc Granules
                            </button>
                            <button class="btn btn-outline-primary text-start" id="h2Step2Btn" disabled>
                                <i class="bi bi-2-circle-fill me-2"></i> 2. Add Dilute HCl Acid
                            </button>
                            <button class="btn btn-outline-warning text-dark fw-bold text-start" id="h2Step3Btn" disabled>
                                <i class="bi bi-fire me-2"></i> 3. Test Gas (Burning Splint "Pop")
                            </button>
                        </div>

                        <button class="btn btn-danger w-100" id="resetH2Btn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="h2Output">
                        <span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Add Zinc Granules" to place Zn pieces inside the conical flask.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('h2Canvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let step = 0; // 0: init, 1: zinc added, 2: acid added/reacting, 3: tested with splint
        let bubbles = [];
        let gasCollected = 0;
        let splintTesting = false;
        let popSoundEffect = false;

        const h2Step1Btn = document.getElementById('h2Step1Btn');
        const h2Step2Btn = document.getElementById('h2Step2Btn');
        const h2Step3Btn = document.getElementById('h2Step3Btn');
        const resetH2Btn = document.getElementById('resetH2Btn');
        const output = document.getElementById('h2Output');

        h2Step1Btn.onclick = () => {
            step = 1;
            h2Step1Btn.className = "btn btn-secondary text-start";
            h2Step2Btn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Step 1 Complete:</span> Zinc granules added into the conical flask. Click Step 2 to add HCl acid.`;
        };

        h2Step2Btn.onclick = () => {
            if (step < 1) return;
            step = 2;
            h2Step2Btn.className = "btn btn-primary text-start";
            output.innerHTML = `<span class="text-primary fw-bold">Reaction Active:</span> Zn + 2HCl → ZnCl₂ + H₂↑. Effervescence observed! Hydrogen gas traveling down delivery tube into gas jar.`;
        };

        h2Step3Btn.onclick = () => {
            if (gasCollected < 30) return;
            step = 3;
            splintTesting = true;
            popSoundEffect = true;
            h2Step3Btn.className = "btn btn-warning text-dark fw-bold text-start";
            output.innerHTML = `<span class="text-warning fw-bold">Gas Test Observation:</span><br>
            • <strong>Colourless gas collected.</strong><br>
            • <strong>Burning splint produces a distinct "SQUEAKY POP!" sound.</strong><br>
            <span class="text-success">Conclusion:</span> The gas is Hydrogen (H₂).`;
        };

        resetH2Btn.onclick = () => {
            step = 0;
            bubbles = [];
            gasCollected = 0;
            splintTesting = false;
            popSoundEffect = false;
            h2Step1Btn.className = "btn btn-outline-secondary text-start";
            h2Step1Btn.disabled = false;
            h2Step2Btn.className = "btn btn-outline-primary text-start";
            h2Step2Btn.disabled = true;
            h2Step3Btn.className = "btn btn-outline-warning text-dark text-start";
            h2Step3Btn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Add Zinc Granules" to place Zn pieces inside the conical flask.`;
        };

        function drawPrepHydrogen() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b"; ctx.fillRect(0, H - 20, W, 20);

            // Conical Flask (Left)
            const fx = W * 0.3;
            const fy = H - 20;
            const flaskH = 130;

            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(fx - 15, fy - flaskH); ctx.lineTo(fx - 15, fy - flaskH + 30);
            ctx.lineTo(fx - 55, fy); ctx.lineTo(fx + 55, fy);
            ctx.lineTo(fx + 15, fy - flaskH + 30); ctx.lineTo(fx + 15, fy - flaskH);
            ctx.stroke();

            // Zinc Granules
            if (step >= 1) {
                ctx.fillStyle = "#94a3b8";
                for (let i = 0; i < 12; i++) {
                    const zx = fx + (Math.sin(i * 1.5) * 35);
                    const zy = fy - 6 - (i % 3) * 4;
                    ctx.fillRect(zx, zy, 7, 5);
                }
            }

            // Dilute HCl Acid
            if (step >= 2) {
                ctx.fillStyle = "rgba(56, 189, 248, 0.3)";
                ctx.beginPath();
                ctx.moveTo(fx - 40, fy - 35); ctx.lineTo(fx + 40, fy - 35);
                ctx.lineTo(fx + 52, fy); ctx.lineTo(fx - 52, fy);
                ctx.closePath(); ctx.fill();

                // Generate H2 bubbles
                if (Math.random() < 0.7) {
                    bubbles.push({
                        x: fx + (Math.random() - 0.5) * 70,
                        y: fy - 10,
                        vy: -(Math.random() * 2 + 1),
                        r: Math.random() * 3 + 1.5
                    });
                }

                if (gasCollected < 60) gasCollected += 0.25;
                if (gasCollected >= 30 && !h2Step3Btn.disabled && step < 3) {
                    h2Step3Btn.disabled = false;
                }
            }

            // Animate Bubbles
            bubbles.forEach((b, idx) => {
                b.y += b.vy;
                ctx.fillStyle = "rgba(255,255,255,0.7)";
                ctx.beginPath(); ctx.arc(b.x, b.y, b.r, 0, Math.PI*2); ctx.fill();
                if (b.y < fy - 35) bubbles.splice(idx, 1);
            });

            // Delivery Tube to Inverted Gas Jar in Water Trough (Right)
            const tx = W * 0.75;
            const ty = fy;

            // Water Trough
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.strokeRect(tx - 60, ty - 45, 120, 45);
            ctx.fillStyle = "rgba(56, 189, 248, 0.4)";
            ctx.fillRect(tx - 58, ty - 35, 116, 33);

            // Inverted Gas Jar
            const jarW = 45;
            const jarH = 100;
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.strokeRect(tx - jarW/2, ty - jarH - 10, jarW, jarH);

            // H2 Gas accumulated at top of inverted jar
            if (gasCollected > 0) {
                const gasH = (gasCollected / 60) * 60;
                ctx.fillStyle = "rgba(255,255,255,0.15)";
                ctx.fillRect(tx - jarW/2 + 2, ty - jarH - 8, jarW - 4, gasH);
                ctx.fillStyle = "#38bdf8"; ctx.font = "bold 10px Outfit";
                ctx.fillText("H₂ Gas", tx - 16, ty - jarH + 15);
            }

            // Delivery Tube connection
            ctx.strokeStyle = "rgba(255,255,255,0.9)"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(fx, fy - flaskH + 10);
            ctx.lineTo(fx, fy - flaskH - 25);
            ctx.lineTo(tx, fy - flaskH - 25);
            ctx.lineTo(tx, ty - 20);
            ctx.stroke();

            // Test Action: Burning Splint & "SQUEAKY POP!"
            if (step === 3) {
                // Burning Splint near Gas Jar Top
                const sx = tx - 5;
                const sy = ty - jarH - 30;

                // Wooden Stick
                ctx.strokeStyle = "#b45309"; ctx.lineWidth = 4;
                ctx.beginPath(); ctx.moveTo(sx - 35, sy - 20); ctx.lineTo(sx, sy); ctx.stroke();

                // Flame
                const fg = ctx.createRadialGradient(sx, sy, 2, sx, sy, 12);
                fg.addColorStop(0, "#fef08a"); fg.addColorStop(0.5, "#f97316"); fg.addColorStop(1, "transparent");
                ctx.fillStyle = fg;
                ctx.beginPath(); ctx.arc(sx, sy, 12 + Math.random()*3, 0, Math.PI*2); ctx.fill();

                // POP Explosive Callout
                ctx.fillStyle = "#ef4444";
                ctx.font = "900 22px Outfit, sans-serif";
                ctx.fillText("💥 SQUEAKY POP!", tx + 30, ty - jarH - 15);
            }

            requestAnimationFrame(drawPrepHydrogen);
        }

        drawPrepHydrogen();
    }

    /* =========================================================
       7. PREPARATION OF OXYGEN GAS SIMULATOR
    ========================================================= */
    function initPrepOxygen() {
        simTitle.innerText = "7: Preparation of Oxygen Gas";
        simDesc.innerText  = "To prepare oxygen gas using hydrogen peroxide and manganese (IV) oxide catalyst, testing with a glowing splint.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-wind text-info fs-3"></i>
                <h5 class="fw-bold mb-0">Oxygen Gas Preparation Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To prepare oxygen and test its properties.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Conical flask</li>
                            <li>Delivery tube</li>
                            <li>Gas jar</li>
                            <li>Hydrogen peroxide</li>
                            <li>Manganese (IV) oxide</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Add manganese (IV) oxide catalyst to conical flask.</li>
                    <li>Add hydrogen peroxide solution.</li>
                    <li>Collect oxygen gas produced.</li>
                    <li>Test gas with a glowing splint.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <p class="mb-0 small font-weight-bold">Glowing splint relights.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Oxygen supports combustion and relights a glowing splint.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#091220;">
                        <canvas id="o2Canvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Reaction Controls</h6>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-dark text-white text-start fw-bold" id="o2Step1Btn" style="background:#334155;">
                                <i class="bi bi-1-circle-fill me-2"></i> 1. Add MnO₂ Catalyst
                            </button>
                            <button class="btn btn-outline-info text-start" id="o2Step2Btn" disabled>
                                <i class="bi bi-2-circle-fill me-2"></i> 2. Pour Hydrogen Peroxide (H₂O₂)
                            </button>
                            <button class="btn btn-outline-warning text-dark fw-bold text-start" id="o2Step3Btn" disabled>
                                <i class="bi bi-brightness-high me-2"></i> 3. Test Gas (Glowing Splint)
                            </button>
                        </div>

                        <button class="btn btn-danger w-100" id="resetO2Btn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="o2Output">
                        <span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Add MnO₂ Catalyst" to add black manganese (IV) oxide powder to the flask.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('o2Canvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let step = 0; // 0: init, 1: MnO2 added, 2: H2O2 added/reacting, 3: splint relights
        let o2Bubbles = [];
        let o2Collected = 0;
        let splintRelit = false;

        const o2Step1Btn = document.getElementById('o2Step1Btn');
        const o2Step2Btn = document.getElementById('o2Step2Btn');
        const o2Step3Btn = document.getElementById('o2Step3Btn');
        const resetO2Btn = document.getElementById('resetO2Btn');
        const output = document.getElementById('o2Output');

        o2Step1Btn.onclick = () => {
            step = 1;
            o2Step1Btn.className = "btn btn-secondary text-start";
            o2Step2Btn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Step 1 Complete:</span> Black MnO₂ catalyst added. Click Step 2 to pour Hydrogen Peroxide.`;
        };

        o2Step2Btn.onclick = () => {
            if (step < 1) return;
            step = 2;
            o2Step2Btn.className = "btn btn-info text-start text-white";
            output.innerHTML = `<span class="text-info fw-bold">Catalytic Decomposition Active:</span> 2H₂O₂ —(MnO₂)→ 2H₂O + O₂↑. Rapid Oxygen gas generation!`;
        };

        o2Step3Btn.onclick = () => {
            if (o2Collected < 30) return;
            step = 3;
            splintRelit = true;
            o2Step3Btn.className = "btn btn-warning text-dark fw-bold text-start";
            output.innerHTML = `<span class="text-warning fw-bold">Gas Test Observation:</span><br>
            • <strong>Glowing splint relights into a bright flame!</strong><br>
            <span class="text-success">Conclusion:</span> Oxygen gas supports combustion and relights a glowing splint.`;
        };

        resetO2Btn.onclick = () => {
            step = 0;
            o2Bubbles = [];
            o2Collected = 0;
            splintRelit = false;
            o2Step1Btn.className = "btn btn-outline-dark text-white text-start fw-bold";
            o2Step1Btn.disabled = false;
            o2Step2Btn.className = "btn btn-outline-info text-start";
            o2Step2Btn.disabled = true;
            o2Step3Btn.className = "btn btn-outline-warning text-dark text-start";
            o2Step3Btn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Add MnO₂ Catalyst" to add black manganese (IV) oxide powder to the flask.`;
        };

        function drawPrepOxygen() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b"; ctx.fillRect(0, H - 20, W, 20);

            // Flask
            const fx = W * 0.3;
            const fy = H - 20;
            const flaskH = 130;

            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(fx - 15, fy - flaskH); ctx.lineTo(fx - 15, fy - flaskH + 30);
            ctx.lineTo(fx - 55, fy); ctx.lineTo(fx + 55, fy);
            ctx.lineTo(fx + 15, fy - flaskH + 30); ctx.lineTo(fx + 15, fy - flaskH);
            ctx.stroke();

            // Black MnO2 Powder
            if (step >= 1) {
                ctx.fillStyle = "#0f172a";
                ctx.beginPath();
                ctx.ellipse(fx, fy - 6, 45, 8, 0, 0, Math.PI * 2);
                ctx.fill();
            }

            // H2O2 Liquid
            if (step >= 2) {
                ctx.fillStyle = "rgba(14, 165, 233, 0.25)";
                ctx.beginPath();
                ctx.moveTo(fx - 42, fy - 40); ctx.lineTo(fx + 42, fy - 40);
                ctx.lineTo(fx + 52, fy); ctx.lineTo(fx - 52, fy);
                ctx.closePath(); ctx.fill();

                if (Math.random() < 0.8) {
                    o2Bubbles.push({
                        x: fx + (Math.random() - 0.5) * 70,
                        y: fy - 8,
                        vy: -(Math.random() * 2.5 + 1.2),
                        r: Math.random() * 3.5 + 1.5
                    });
                }

                if (o2Collected < 60) o2Collected += 0.3;
                if (o2Collected >= 30 && !o2Step3Btn.disabled && step < 3) {
                    o2Step3Btn.disabled = false;
                }
            }

            // Animate Oxygen Bubbles
            o2Bubbles.forEach((b, idx) => {
                b.y += b.vy;
                ctx.fillStyle = "rgba(255,255,255,0.8)";
                ctx.beginPath(); ctx.arc(b.x, b.y, b.r, 0, Math.PI*2); ctx.fill();
                if (b.y < fy - 40) o2Bubbles.splice(idx, 1);
            });

            // Gas Jar (Right side)
            const tx = W * 0.75;
            const ty = fy;
            const jarW = 45;
            const jarH = 110;

            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.strokeRect(tx - jarW/2, ty - jarH, jarW, jarH);

            if (o2Collected > 0) {
                const fillH = (o2Collected / 60) * 100;
                ctx.fillStyle = "rgba(14, 165, 233, 0.15)";
                ctx.fillRect(tx - jarW/2 + 2, ty - fillH, jarW - 4, fillH);
                ctx.fillStyle = "#38bdf8"; ctx.font = "bold 10px Outfit";
                ctx.fillText("O₂ Gas", tx - 16, ty - fillH - 5);
            }

            // Delivery Tube
            ctx.strokeStyle = "rgba(255,255,255,0.9)"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(fx, fy - flaskH + 10);
            ctx.lineTo(fx, fy - flaskH - 25);
            ctx.lineTo(tx, fy - flaskH - 25);
            ctx.lineTo(tx, ty - 10);
            ctx.stroke();

            // Test: Glowing Splint Relighting
            if (step === 3) {
                const sx = tx;
                const sy = ty - jarH + 30;

                // Wooden Stick
                ctx.strokeStyle = "#b45309"; ctx.lineWidth = 4;
                ctx.beginPath(); ctx.moveTo(sx + 40, sy - 40); ctx.lineTo(sx, sy); ctx.stroke();

                // Splint Bursting into Flame (Relighting!)
                const fg = ctx.createRadialGradient(sx, sy, 2, sx, sy, 18);
                fg.addColorStop(0, "#ffffff");
                fg.addColorStop(0.3, "#fef08a");
                fg.addColorStop(0.7, "#f97316");
                fg.addColorStop(1, "transparent");
                ctx.fillStyle = fg;
                ctx.beginPath(); ctx.arc(sx, sy, 18 + Math.random()*4, 0, Math.PI*2); ctx.fill();

                ctx.fillStyle = "#f59e0b";
                ctx.font = "900 18px Outfit, sans-serif";
                ctx.fillText("🔥 GLOWING SPLINT RELIGHTS!", tx - 100, ty - jarH - 15);
            }

            requestAnimationFrame(drawPrepOxygen);
        }

        drawPrepOxygen();
    }

    /* =========================================================
       8. TESTING WATER FOR PURITY SIMULATOR
    ========================================================= */
    function initWaterPurity() {
        simTitle.innerText = "8: Testing Water for Purity";
        simDesc.innerText  = "To test properties of water by heating a sample in an evaporating dish to check for solid residue upon evaporation.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-droplet-check text-success fs-3"></i>
                <h5 class="fw-bold mb-0">Testing Water Purity Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To test properties of water.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Test tube</li>
                            <li>Evaporating dish</li>
                            <li>Heat source</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Heat a sample of water.</li>
                    <li>Observe evaporation and residue.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <p class="mb-0 small font-weight-bold">Pure water leaves no solid residue.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Impurities can be detected by evaporation.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#09121a;">
                        <canvas id="purityCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-droplet"></i> Sample Selection</h6>
                        
                        <div class="d-flex gap-2 mb-3">
                            <button class="btn btn-outline-success w-50 text-start" id="samplePureBtn">
                                <i class="bi bi-check-circle me-1"></i> Pure Water
                            </button>
                            <button class="btn btn-outline-warning w-50 text-start text-dark fw-bold" id="sampleImpureBtn">
                                <i class="bi bi-exclamation-triangle me-1"></i> Impure Water
                            </button>
                        </div>

                        <button class="btn btn-warning w-100 text-dark fw-bold mb-3" id="purityHeatBtn" disabled>
                            <i class="bi bi-fire me-1"></i> Heat &amp; Evaporate Sample
                        </button>

                        <button class="btn btn-danger w-100" id="resetPurityBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="purityOutput">
                        <span class="text-info fw-bold">Step 1:</span> Select either Pure Water or Impure Water to test.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('purityCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let sampleType = null; // 'pure' or 'impure'
        let isHeating = false;
        let waterVol = 100;
        let steamParticles = [];

        const samplePureBtn = document.getElementById('samplePureBtn');
        const sampleImpureBtn = document.getElementById('sampleImpureBtn');
        const purityHeatBtn = document.getElementById('purityHeatBtn');
        const resetPurityBtn = document.getElementById('resetPurityBtn');
        const output = document.getElementById('purityOutput');

        samplePureBtn.onclick = () => {
            sampleType = 'pure';
            samplePureBtn.className = "btn btn-success w-50 text-start";
            sampleImpureBtn.className = "btn btn-outline-warning w-50 text-start text-dark fw-bold";
            purityHeatBtn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Pure Distilled Water Selected:</span> Click "Heat &amp; Evaporate Sample" to begin testing.`;
        };

        sampleImpureBtn.onclick = () => {
            sampleType = 'impure';
            sampleImpureBtn.className = "btn btn-warning w-50 text-start text-dark fw-bold";
            samplePureBtn.className = "btn btn-outline-success w-50 text-start";
            purityHeatBtn.disabled = false;
            output.innerHTML = `<span class="text-warning fw-bold">Impure Water Selected:</span> Click "Heat &amp; Evaporate Sample" to begin testing.`;
        };

        purityHeatBtn.onclick = () => {
            if (!sampleType) return;
            isHeating = true;
            purityHeatBtn.disabled = true;
            output.innerHTML = `<span class="text-warning fw-bold">Heating Sample:</span> Water boiling and evaporating...`;
        };

        resetPurityBtn.onclick = () => {
            sampleType = null;
            isHeating = false;
            waterVol = 100;
            steamParticles = [];
            samplePureBtn.className = "btn btn-outline-success w-50 text-start";
            sampleImpureBtn.className = "btn btn-outline-warning w-50 text-start text-dark fw-bold";
            purityHeatBtn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1:</span> Select either Pure Water or Impure Water to test.`;
        };

        function drawWaterPurity() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b"; ctx.fillRect(0, H - 20, W, 20);

            const bx = W * 0.5;
            const by = H - 20;

            // Burner
            ctx.fillStyle = "#475569"; ctx.fillRect(bx - 25, by - 10, 50, 10);
            ctx.fillStyle = "#94a3b8"; ctx.fillRect(bx - 6, by - 50, 12, 40);

            if (isHeating) {
                // Flame
                const fg = ctx.createRadialGradient(bx, by - 50, 2, bx, by - 50, 15);
                fg.addColorStop(0, "#38bdf8"); fg.addColorStop(0.6, "#0284c7"); fg.addColorStop(1, "transparent");
                ctx.fillStyle = fg;
                ctx.beginPath();
                ctx.moveTo(bx - 10, by - 50); ctx.quadraticCurveTo(bx, by - 75 - Math.random()*4, bx + 10, by - 50);
                ctx.closePath(); ctx.fill();

                if (waterVol > 0) waterVol -= 0.5;

                // Steam
                if (Math.random() < 0.6) {
                    steamParticles.push({
                        x: bx + (Math.random() - 0.5) * 60,
                        y: by - 110,
                        vy: -1.5,
                        alpha: 0.8
                    });
                }
            }

            // Tripod & Dish
            ctx.strokeStyle = "#64748b"; ctx.lineWidth = 4;
            ctx.beginPath(); ctx.moveTo(bx - 45, by - 85); ctx.lineTo(bx - 60, by); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(bx + 45, by - 85); ctx.lineTo(bx + 60, by); ctx.stroke();

            const dishY = by - 88;
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.fillStyle = "rgba(255,255,255,0.1)";
            ctx.beginPath(); ctx.ellipse(bx, dishY, 45, 20, 0, 0, Math.PI); ctx.fill(); ctx.stroke();

            // Water Liquid
            if (sampleType && waterVol > 0) {
                const fillH = (waterVol / 100) * 16;
                ctx.fillStyle = "rgba(56, 189, 248, 0.4)";
                ctx.beginPath(); ctx.ellipse(bx, dishY - 2, (38) * (waterVol/100), fillH, 0, 0, Math.PI); ctx.fill();
            }

            // Steam Animation
            steamParticles.forEach((sp, idx) => {
                sp.y += sp.vy;
                sp.alpha -= 0.02;
                ctx.fillStyle = `rgba(241, 245, 249, ${Math.max(0, sp.alpha)})`;
                ctx.beginPath(); ctx.arc(sp.x, sp.y, 4, 0, Math.PI*2); ctx.fill();
                if (sp.alpha <= 0) steamParticles.splice(idx, 1);
            });

            // Evaporation Completion Result
            if (sampleType && waterVol <= 0) {
                isHeating = false;

                if (sampleType === 'pure') {
                    // Pure Water -> Leaves NO solid residue!
                    ctx.fillStyle = "#22c55e"; ctx.font = "bold 13px Outfit";
                    ctx.fillText("✓ Clean Dish — Zero Solid Residue Remaining", bx - 130, dishY - 25);
                    output.innerHTML = `<span class="text-success fw-bold">Pure Water Test Complete:</span><br>
                    • <strong>Observation:</strong> Pure water leaves no solid residue.<br>
                    <span class="text-warning">Conclusion:</span> Impurities can be detected by evaporation.`;
                } else {
                    // Impure Water -> Leaves white crusty mineral residue
                    ctx.fillStyle = "#ffffff";
                    for (let rx = bx - 25; rx <= bx + 25; rx += 5) {
                        ctx.fillRect(rx, dishY - 3, 4, 3);
                    }
                    ctx.fillStyle = "#ef4444"; ctx.font = "bold 13px Outfit";
                    ctx.fillText("⚠ Impure Water — Solid Mineral Residue Detected!", bx - 145, dishY - 25);
                    output.innerHTML = `<span class="text-warning fw-bold">Impure Water Test Complete:</span><br>
                    • <strong>Observation:</strong> Impure water leaves solid mineral residue upon evaporation.<br>
                    <span class="text-success">Conclusion:</span> Impurities can be detected by evaporation.`;
                }
            }

            requestAnimationFrame(drawWaterPurity);
        }

        drawWaterPurity();
    }

    /* =========================================================
       3. CRYSTALLIZATION EXPERIMENT SIMULATOR
    ========================================================= */
    function initCrystallization() {
        simTitle.innerText = "3: Crystallization Experiment";
        simDesc.innerText  = "To obtain pure crystals from a solution by concentrating with heat, cooling, and filtering the crystals.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-gem text-info fs-3"></i>
                <h5 class="fw-bold mb-0">Crystallization Experiment Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-0">To obtain pure crystals from a solution.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Beaker</li>
                            <li>Evaporating dish</li>
                            <li>Bunsen burner</li>
                            <li>Filter paper</li>
                            <li>Funnel</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Heat the solution to concentrate it.</li>
                    <li>Allow it to cool.</li>
                    <li>Crystals form.</li>
                    <li>Filter and dry the crystals.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <p class="mb-0 small font-weight-bold">Solid crystals appear.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Crystallization produces pure crystals.</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#090d16;">
                        <canvas id="crystCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Procedure Steps</h6>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-warning text-dark text-start fw-bold" id="cStep1Btn">
                                <i class="bi bi-1-circle-fill me-2"></i> 1. Heat to Concentrate
                            </button>
                            <button class="btn btn-outline-info text-start" id="cStep2Btn" disabled>
                                <i class="bi bi-2-circle-fill me-2"></i> 2. Allow Solution to Cool
                            </button>
                            <button class="btn btn-outline-primary text-start" id="cStep3Btn" disabled>
                                <i class="bi bi-3-circle-fill me-2"></i> 3. Form &amp; Observe Crystals
                            </button>
                            <button class="btn btn-outline-success text-start" id="cStep4Btn" disabled>
                                <i class="bi bi-4-circle-fill me-2"></i> 4. Filter &amp; Dry Crystals
                            </button>
                        </div>

                        <button class="btn btn-danger w-100" id="resetCrystBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="crystOutput">
                        <span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Heat to Concentrate" to evaporate excess solvent and create a saturated hot solution.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('crystCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let stage = 0; // 0: initial, 1: heating, 2: cooling, 3: crystals formed, 4: filtered & dried
        let solutionVol = 100;
        let temp = 25;
        let crystals = [];
        let filterProgress = 0;

        const cStep1Btn = document.getElementById('cStep1Btn');
        const cStep2Btn = document.getElementById('cStep2Btn');
        const cStep3Btn = document.getElementById('cStep3Btn');
        const cStep4Btn = document.getElementById('cStep4Btn');
        const resetCrystBtn = document.getElementById('resetCrystBtn');
        const output = document.getElementById('crystOutput');

        cStep1Btn.onclick = () => {
            stage = 1;
            cStep1Btn.className = "btn btn-warning text-dark text-start fw-bold";
            cStep2Btn.disabled = false;
            output.innerHTML = `<span class="text-warning fw-bold">Step 1 In Progress:</span> Solution is heating to concentrate. Excess solvent evaporates, reaching saturation point.`;
        };

        cStep2Btn.onclick = () => {
            if (stage < 1) return;
            stage = 2;
            cStep2Btn.className = "btn btn-info text-start text-white";
            cStep3Btn.disabled = false;
            output.innerHTML = `<span class="text-info fw-bold">Step 2 Cooling:</span> Heating stopped. Solution is cooling down to room temperature. Solute solubility decreases...`;
        };

        cStep3Btn.onclick = () => {
            if (stage < 2) return;
            stage = 3;
            cStep3Btn.className = "btn btn-primary text-start";
            cStep4Btn.disabled = false;
            output.innerHTML = `<span class="text-primary fw-bold">Step 3 Observation:</span> Solid crystals appear in the dish as the solution becomes supersaturated! Click Step 4 to filter.`;
        };

        cStep4Btn.onclick = () => {
            if (stage < 3) return;
            stage = 4;
            cStep4Btn.className = "btn btn-success text-start";
            output.innerHTML = `<span class="text-success fw-bold">Step 4 Completed:</span> Solution filtered through funnel &amp; paper. Pure dry solid crystals collected on filter paper.<br>
            • <strong>Observation:</strong> Solid crystals appear.<br>
            <span class="text-warning">Conclusion:</span> Crystallization produces pure crystals.`;
        };

        resetCrystBtn.onclick = () => {
            stage = 0;
            solutionVol = 100;
            temp = 25;
            crystals = [];
            filterProgress = 0;
            cStep1Btn.className = "btn btn-outline-warning text-dark text-start fw-bold";
            cStep1Btn.disabled = false;
            cStep2Btn.className = "btn btn-outline-info text-start";
            cStep2Btn.disabled = true;
            cStep3Btn.className = "btn btn-outline-primary text-start";
            cStep3Btn.disabled = true;
            cStep4Btn.className = "btn btn-outline-success text-start";
            cStep4Btn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1 Ready:</span> Click "1. Heat to Concentrate" to evaporate excess solvent and create a saturated hot solution.`;
        };

        function drawCrystallization() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b";
            ctx.fillRect(0, H - 25, W, 25);
            ctx.fillStyle = "#334155";
            ctx.fillRect(0, H - 25, W, 4);

            const bx = W * 0.5;
            const by = H - 25;

            if (stage < 4) {
                // Render Heating / Cooling / Crystal formation in Evaporating Dish setup
                const burnerH = 65;
                const burnerTopY = by - burnerH;
                
                // Burner
                ctx.fillStyle = "#475569";
                ctx.fillRect(bx - 30, by - 10, 60, 10);
                ctx.fillStyle = "#94a3b8";
                ctx.fillRect(bx - 8, burnerTopY, 16, burnerH - 10);

                // Flame if heating
                if (stage === 1) {
                    if (temp < 95) temp += 1.2;
                    if (solutionVol > 50) solutionVol -= 0.2;

                    const flameGrad = ctx.createRadialGradient(bx, burnerTopY - 20, 2, bx, burnerTopY - 20, 18);
                    flameGrad.addColorStop(0, "#38bdf8");
                    flameGrad.addColorStop(0.5, "#0284c7");
                    flameGrad.addColorStop(1, "transparent");
                    ctx.fillStyle = flameGrad;
                    ctx.beginPath();
                    ctx.moveTo(bx - 12, burnerTopY);
                    ctx.quadraticCurveTo(bx, burnerTopY - 40 - Math.random()*4, bx + 12, burnerTopY);
                    ctx.closePath();
                    ctx.fill();
                } else if (stage === 2) {
                    if (temp > 25) temp -= 0.8;
                }

                // Tripod & Wire Gauze
                const tripodTopY = burnerTopY - 40;
                ctx.strokeStyle = "#64748b";
                ctx.lineWidth = 4;
                ctx.beginPath(); ctx.moveTo(bx - 55, tripodTopY); ctx.lineTo(bx - 70, by); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(bx + 55, tripodTopY); ctx.lineTo(bx + 70, by); ctx.stroke();
                ctx.fillStyle = "#475569";
                ctx.fillRect(bx - 60, tripodTopY - 5, 120, 8);
                ctx.fillStyle = "#94a3b8";
                ctx.fillRect(bx - 50, tripodTopY - 8, 100, 4);

                // Evaporating Dish
                const dishY = tripodTopY - 8;
                const dishW = 90;
                const dishH = 30;

                ctx.strokeStyle = "#f8fafc";
                ctx.lineWidth = 3;
                ctx.fillStyle = "rgba(248, 250, 252, 0.15)";
                ctx.beginPath();
                ctx.ellipse(bx, dishY - dishH/2, dishW/2, dishH, 0, 0, Math.PI);
                ctx.fill();
                ctx.stroke();

                // Solution inside dish
                if (solutionVol > 0) {
                    const fillH = (solutionVol / 100) * (dishH - 4);
                    ctx.fillStyle = "rgba(56, 189, 248, 0.4)";
                    ctx.beginPath();
                    ctx.ellipse(bx, dishY - 4 - fillH/2, (dishW/2 - 5) * (solutionVol/100), fillH, 0, 0, Math.PI);
                    ctx.fill();
                }

                // Crystal Growth Animation in Step 3
                if (stage >= 3) {
                    if (crystals.length < 35) {
                        crystals.push({
                            x: bx + (Math.random() - 0.5) * (dishW - 35),
                            y: dishY - 8 - Math.random() * 8,
                            size: Math.random() * 5 + 3,
                            angle: Math.random() * Math.PI
                        });
                    }

                    // Render sparkling pure crystals
                    crystals.forEach(c => {
                        ctx.save();
                        ctx.translate(c.x, c.y);
                        ctx.rotate(c.angle);
                        ctx.fillStyle = "#38bdf8";
                        ctx.fillRect(-c.size/2, -c.size/2, c.size, c.size);
                        ctx.strokeStyle = "#ffffff";
                        ctx.lineWidth = 1.5;
                        ctx.strokeRect(-c.size/2, -c.size/2, c.size, c.size);
                        ctx.restore();
                    });
                }

                // Labels
                ctx.fillStyle = "#cbd5e1"; ctx.font = "bold 11px Outfit, sans-serif";
                ctx.fillText("Evaporating Dish", bx - 40, dishY - dishH - 10);
                ctx.fillStyle = "#38bdf8";
                ctx.fillText(`Temp: ${temp.toFixed(0)}°C`, bx - 130, dishY - 10);
                ctx.fillText(`Volume: ${solutionVol.toFixed(0)}%`, bx + 70, dishY - 10);
                if (crystals.length > 0) {
                    ctx.fillStyle = "#38bdf8";
                    ctx.fillText(`Pure Crystals: ${crystals.length} formed`, bx + 70, dishY + 10);
                }

            } else {
                // Step 4: Filtering & Drying Pure Crystals
                const fx = bx;
                const fy = by;

                // Conical Flask
                ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(fx - 15, fy - 120); ctx.lineTo(fx - 15, fy - 90);
                ctx.lineTo(fx - 50, fy); ctx.lineTo(fx + 50, fy);
                ctx.lineTo(fx + 15, fy - 90); ctx.lineTo(fx + 15, fy - 120);
                ctx.stroke();

                // Filtrate liquid in flask
                ctx.fillStyle = "rgba(56, 189, 248, 0.2)";
                ctx.fillRect(fx - 40, fy - 25, 80, 23);

                // Funnel & Paper
                ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(fx - 45, fy - 165); ctx.lineTo(fx - 6, fy - 110);
                ctx.lineTo(fx - 6, fy - 70); ctx.lineTo(fx + 6, fy - 70);
                ctx.lineTo(fx + 6, fy - 110); ctx.lineTo(fx + 45, fy - 165);
                ctx.stroke();

                // Filter Paper Cone
                ctx.fillStyle = "rgba(241, 245, 249, 0.9)";
                ctx.beginPath();
                ctx.moveTo(fx - 42, fy - 163); ctx.lineTo(fx - 4, fy - 110);
                ctx.lineTo(fx + 4, fy - 110); ctx.lineTo(fx + 42, fy - 163);
                ctx.closePath(); ctx.fill();

                // Pure Dry Solid Crystals on Filter Paper
                crystals.forEach((c, idx) => {
                    const cx = fx + (Math.sin(idx) * 20);
                    const cy = fy - 140 + (Math.cos(idx) * 10);
                    ctx.fillStyle = "#38bdf8";
                    ctx.fillRect(cx, cy, c.size, c.size);
                    ctx.strokeStyle = "#ffffff";
                    ctx.lineWidth = 1;
                    ctx.strokeRect(cx, cy, c.size, c.size);
                });

                ctx.fillStyle = "#38bdf8"; ctx.font = "bold 12px Outfit, sans-serif";
                ctx.fillText("Pure Solid Crystals Dried on Filter Paper", fx + 55, fy - 135);
                ctx.strokeStyle = "#38bdf8"; ctx.lineWidth = 1.5;
                ctx.beginPath(); ctx.moveTo(fx + 50, fy - 138); ctx.lineTo(fx + 10, fy - 138); ctx.stroke();
            }

            requestAnimationFrame(drawCrystallization);
        }

        drawCrystallization();
    }

    /* =========================================================
       4. SIMPLE DISTILLATION EXPERIMENT SIMULATOR
    ========================================================= */
    function initDistillation() {
        simTitle.innerText = "4: Simple Distillation Experiment";
        simDesc.innerText  = "To separate a solvent (pure water) from a solution (salt water) based on boiling point differences using a distillation flask and condenser.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-distribute-vertical text-primary fs-3"></i>
                <h5 class="fw-bold mb-0">Simple Distillation Experiment Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-2">To separate a solvent from a solution.</p>
                        <div class="badge bg-success-subtle text-success border border-success p-2">
                            <strong>Example:</strong> Obtaining pure water from salt water.
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Distillation flask</li>
                            <li>Thermometer</li>
                            <li>Condenser</li>
                            <li>Receiver</li>
                            <li>Heat source</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Heat the solution in the flask.</li>
                    <li>Water evaporates.</li>
                    <li>Vapour condenses in the condenser.</li>
                    <li>Collect pure water.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <p class="mb-0 small font-weight-bold">A colourless liquid is collected.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Distillation separates liquids based on different boiling point</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#070f1e;">
                        <canvas id="distCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-fire text-danger me-1"></i> Distillation Controls</h6>
                        
                        <div class="mb-3">
                            <button class="btn btn-warning w-100 text-dark fw-bold" id="distHeatBtn">
                                <i class="bi bi-fire me-1"></i> Start Heating Flask
                            </button>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-info w-100 text-white fw-bold" id="distWaterBtn">
                                <i class="bi bi-water me-1"></i> Cooling Water Jacket: ON
                            </button>
                        </div>

                        <div class="row text-center mb-3">
                            <div class="col-6">
                                <span class="small text-muted d-block">Thermometer</span>
                                <strong class="fs-4 text-warning" id="distTemp">25°C</strong>
                            </div>
                            <div class="col-6">
                                <span class="small text-muted d-block">Pure Water</span>
                                <strong class="fs-4 text-info" id="distVol">0.0 ml</strong>
                            </div>
                        </div>

                        <button class="btn btn-danger w-100" id="resetDistBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="distOutput">
                        <span class="text-info fw-bold">Distillation Setup Ready:</span> Click "Start Heating Flask" to heat the salt water solution in the distillation flask.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('distCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let isHeating = false;
        let coolingWaterOn = true;
        let temp = 25; // °C
        let pureWaterVol = 0; // ml
        let vapourParticles = [];
        let condensedDrops = [];

        const distHeatBtn = document.getElementById('distHeatBtn');
        const distWaterBtn = document.getElementById('distWaterBtn');
        const resetDistBtn = document.getElementById('resetDistBtn');
        const distTemp = document.getElementById('distTemp');
        const distVol = document.getElementById('distVol');
        const output = document.getElementById('distOutput');

        distHeatBtn.onclick = () => {
            isHeating = !isHeating;
            if (isHeating) {
                distHeatBtn.className = "btn btn-danger w-100 fw-bold";
                distHeatBtn.innerHTML = `<i class="bi bi-power me-1"></i> Stop Heating`;
                output.innerHTML = `<span class="text-warning fw-bold">Step 1 &amp; 2 Active:</span> Heating salt water solution. Water boils at 100°C and vaporizes...`;
            } else {
                distHeatBtn.className = "btn btn-warning w-100 text-dark fw-bold";
                distHeatBtn.innerHTML = `<i class="bi bi-fire me-1"></i> Start Heating Flask`;
                output.innerHTML = `<span class="text-info fw-bold">Heating Paused.</span>`;
            }
        };

        distWaterBtn.onclick = () => {
            coolingWaterOn = !coolingWaterOn;
            if (coolingWaterOn) {
                distWaterBtn.className = "btn btn-info w-100 text-white fw-bold";
                distWaterBtn.innerHTML = `<i class="bi bi-water me-1"></i> Cooling Water Jacket: ON`;
            } else {
                distWaterBtn.className = "btn btn-secondary w-100 fw-bold";
                distWaterBtn.innerHTML = `<i class="bi bi-water me-1"></i> Cooling Water Jacket: OFF`;
            }
        };

        resetDistBtn.onclick = () => {
            isHeating = false;
            coolingWaterOn = true;
            temp = 25;
            pureWaterVol = 0;
            vapourParticles = [];
            condensedDrops = [];
            distHeatBtn.className = "btn btn-warning w-100 text-dark fw-bold";
            distHeatBtn.innerHTML = `<i class="bi bi-fire me-1"></i> Start Heating Flask`;
            distWaterBtn.className = "btn btn-info w-100 text-white fw-bold";
            distWaterBtn.innerHTML = `<i class="bi bi-water me-1"></i> Cooling Water Jacket: ON`;
            distTemp.innerText = "25°C";
            distVol.innerText = "0.0 ml";
            output.innerHTML = `<span class="text-info fw-bold">Distillation Setup Ready:</span> Click "Start Heating Flask" to heat the salt water solution in the distillation flask.`;
        };

        function drawDistillation() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b"; ctx.fillRect(0, H - 20, W, 20);
            ctx.fillStyle = "#334155"; ctx.fillRect(0, H - 20, W, 4);

            // 1. Distillation Flask (Left side)
            const fx = W * 0.22;
            const fy = H - 20;
            const flaskR = 40;
            const flaskCenterY = fy - 80;

            // Bunsen Burner under flask
            ctx.fillStyle = "#475569"; ctx.fillRect(fx - 25, fy - 10, 50, 10);
            ctx.fillStyle = "#94a3b8"; ctx.fillRect(fx - 6, fy - 35, 12, 25);

            if (isHeating) {
                if (temp < 100) temp += 0.8;
                distTemp.innerText = `${temp.toFixed(0)}°C`;

                // Flame
                const fg = ctx.createRadialGradient(fx, fy - 35, 2, fx, fy - 35, 14);
                fg.addColorStop(0, "#fef08a"); fg.addColorStop(0.5, "#f97316"); fg.addColorStop(1, "transparent");
                ctx.fillStyle = fg;
                ctx.beginPath();
                ctx.moveTo(fx - 10, fy - 35); ctx.quadraticCurveTo(fx, fy - 60 - Math.random()*4, fx + 10, fy - 35);
                ctx.closePath(); ctx.fill();
            } else {
                if (temp > 25) temp -= 0.4;
                distTemp.innerText = `${temp.toFixed(0)}°C`;
            }

            // Flask Round Bottom
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.fillStyle = "rgba(255,255,255,0.08)";
            ctx.beginPath();
            ctx.arc(fx, flaskCenterY, flaskR, 0, Math.PI * 2);
            ctx.fill(); ctx.stroke();

            // Flask Neck & Thermometer
            ctx.strokeRect(fx - 10, flaskCenterY - 90, 20, 60);

            // Thermometer inside neck
            ctx.strokeStyle = "#ef4444"; ctx.lineWidth = 2;
            ctx.beginPath(); ctx.moveTo(fx, flaskCenterY - 85); ctx.lineTo(fx, flaskCenterY - 30); ctx.stroke();
            ctx.fillStyle = "#ef4444"; ctx.beginPath(); ctx.arc(fx, flaskCenterY - 30, 4, 0, Math.PI*2); ctx.fill();
            ctx.fillStyle = "#ffffff"; ctx.font = "bold 10px Outfit, sans-serif";
            ctx.fillText("Thermometer", fx - 35, flaskCenterY - 95);

            // Salt Water Solution inside Distillation Flask
            ctx.fillStyle = "rgba(56, 189, 248, 0.45)";
            ctx.beginPath();
            ctx.arc(fx, flaskCenterY, flaskR - 3, Math.PI * 0.15, Math.PI * 0.85);
            ctx.closePath(); ctx.fill();
            ctx.fillStyle = "#e2e8f0"; ctx.font = "10px Outfit";
            ctx.fillText("Salt Water", fx - 22, flaskCenterY + 15);

            // 2. Condenser (Slanted tube from flask side arm to receiver)
            const armX1 = fx + 8;
            const armY1 = flaskCenterY - 50;
            const armX2 = W * 0.72;
            const armY2 = fy - 40;

            // Outer Cooling Water Jacket
            if (coolingWaterOn) {
                ctx.strokeStyle = "rgba(14, 165, 233, 0.35)";
                ctx.lineWidth = 24;
                ctx.beginPath(); ctx.moveTo(armX1 + 25, armY1 + 10); ctx.lineTo(armX2 - 25, armY2 - 10); ctx.stroke();
            }

            // Inner Condenser Tube
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 4;
            ctx.beginPath(); ctx.moveTo(armX1, armY1); ctx.lineTo(armX2, armY2); ctx.stroke();

            // Condenser Outer Glass Sleeve
            ctx.strokeStyle = "rgba(255,255,255,0.7)"; ctx.lineWidth = 20;
            ctx.beginPath(); ctx.moveTo(armX1 + 20, armY1 + 8); ctx.lineTo(armX2 - 20, armY2 - 8); ctx.stroke();

            // Cooling Water In/Out Pipes
            ctx.strokeStyle = "#38bdf8"; ctx.lineWidth = 3;
            ctx.beginPath(); ctx.moveTo(armX2 - 40, armY2 - 22); ctx.lineTo(armX2 - 40, armY2 - 38); ctx.stroke();
            ctx.fillText("Water In", armX2 - 60, armY2 - 42);

            ctx.beginPath(); ctx.moveTo(armX1 + 40, armY1 + 20); ctx.lineTo(armX1 + 40, armY1 + 36); ctx.stroke();
            ctx.fillText("Water Out", armX1 + 20, armY1 + 48);

            // 3. Receiver Flask (Right side)
            const rx = armX2 + 15;
            const ry = fy;

            // Receiver Conical Flask Outline
            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(rx - 12, ry - 50); ctx.lineTo(rx - 12, ry - 35);
            ctx.lineTo(rx - 35, ry); ctx.lineTo(rx + 35, ry);
            ctx.lineTo(rx + 12, ry - 35); ctx.lineTo(rx + 12, ry - 50);
            ctx.stroke();

            // Pure Distilled Water in Receiver Flask
            if (pureWaterVol > 0) {
                const liqH = Math.min(30, (pureWaterVol / 40) * 30);
                ctx.fillStyle = "rgba(56, 189, 248, 0.6)";
                ctx.fillRect(rx - 28, ry - liqH, 56, liqH);
            }

            ctx.fillStyle = "#38bdf8"; ctx.font = "bold 11px Outfit";
            ctx.fillText("Receiver Flask", rx - 35, ry + 14);
            ctx.fillText(`Pure Water: ${pureWaterVol.toFixed(1)} ml`, rx - 45, ry - 60);

            // 4. Distillation Physics & Animation
            if (isHeating && temp >= 95) {
                // Vapour rising in flask
                if (Math.random() < 0.6) {
                    vapourParticles.push({
                        x: fx + (Math.random() - 0.5) * 20,
                        y: flaskCenterY - 10,
                        vy: -1.5,
                        progress: 0
                    });
                }

                // Condensing drops in condenser
                if (coolingWaterOn && Math.random() < 0.4) {
                    condensedDrops.push({
                        progress: 0,
                        x: armX1 + 20,
                        y: armY1 + 8
                    });
                }
            }

            // Animate Vapour
            vapourParticles.forEach((v, idx) => {
                v.y += v.vy;
                ctx.fillStyle = "rgba(255, 255, 255, 0.7)";
                ctx.beginPath(); ctx.arc(v.x, v.y, 3, 0, Math.PI*2); ctx.fill();
                if (v.y < armY1) vapourParticles.splice(idx, 1);
            });

            // Animate Condensed Liquid Droplets traveling down condenser
            condensedDrops.forEach((d, idx) => {
                d.progress += 0.02;
                d.x = armX1 + 20 + d.progress * (armX2 - armX1 - 20);
                d.y = armY1 + 8 + d.progress * (armY2 - armY1 - 8);

                ctx.fillStyle = "#38bdf8";
                ctx.beginPath(); ctx.arc(d.x, d.y, 3.5, 0, Math.PI*2); ctx.fill();

                if (d.progress >= 1) {
                    condensedDrops.splice(idx, 1);
                    if (pureWaterVol < 50) pureWaterVol += 0.25;
                    distVol.innerText = `${pureWaterVol.toFixed(1)} ml`;
                }
            });

            // Completion Notification
            if (pureWaterVol >= 40 && isHeating) {
                output.innerHTML = `<span class="text-success fw-bold">Distillation Completed!</span><br>
                • <strong>Observation:</strong> A colourless liquid (pure water) is collected in the receiver flask.<br>
                <span class="text-warning">Conclusion:</span> Distillation separates liquids based on different boiling point.`;
            }

            requestAnimationFrame(drawDistillation);
        }

        drawDistillation();
    }

    /* =========================================================
       1. FILTRATION EXPERIMENT SIMULATOR
    ========================================================= */
    function initFiltration() {
        simTitle.innerText = "1: Filtration Experiment";
        simDesc.innerText  = "To separate an insoluble solid (sand) from a liquid (water) using a filter funnel, filter paper, and conical flask.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-funnel-fill text-success fs-3"></i>
                <h5 class="fw-bold mb-0">Filtration Experiment Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-2">To separate an insoluble solid from a liquid.</p>
                        <div class="badge bg-success-subtle text-success border border-success p-2">
                            <strong>Example:</strong> Separating sand from water.
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Filter funnel</li>
                            <li>Filter paper</li>
                            <li>Beaker</li>
                            <li>Glass rod</li>
                            <li>Conical flask</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Fold the filter paper and place it in the funnel.</li>
                    <li>Pour the sand-water mixture through the funnel.</li>
                    <li>Collect the liquid that passes through (filtrate).</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <ul class="mb-0 small ps-3">
                            <li><strong>Residue:</strong> Sand remains on the filter paper.</li>
                            <li><strong>Filtrate:</strong> Clear water collects in the flask.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Filtration separates insoluble solids from liquids</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0f172a;">
                        <canvas id="filtCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Experiment Controls</h6>
                        
                        <div class="d-flex flex-column gap-2 mb-3">
                            <button class="btn btn-outline-success text-start" id="step1Btn">
                                <i class="bi bi-1-circle-fill me-2"></i> 1. Fold &amp; Place Filter Paper
                            </button>
                            <button class="btn btn-outline-primary text-start" id="step2Btn" disabled>
                                <i class="bi bi-2-circle-fill me-2"></i> 2. Pour Sand-Water Mixture
                            </button>
                            <button class="btn btn-outline-info text-start" id="step3Btn" disabled>
                                <i class="bi bi-3-circle-fill me-2"></i> 3. Collect Filtrate
                            </button>
                        </div>

                        <button class="btn btn-danger w-100" id="resetFiltBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="filtOutput">
                        <span class="text-info fw-bold">Step 1 Ready:</span> Click "Fold &amp; Place Filter Paper" to position the filter cone inside the funnel.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('filtCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let currentStep = 0; // 0: initial, 1: paper placed, 2: pouring, 3: completed
        let paperPlaced = false;
        let isPouring = false;
        let pourProgress = 0;
        let filtrateVolume = 0;
        let residueAmount = 0;
        let droplets = [];
        let sandParticles = [];

        const step1Btn = document.getElementById('step1Btn');
        const step2Btn = document.getElementById('step2Btn');
        const step3Btn = document.getElementById('step3Btn');
        const resetBtn = document.getElementById('resetFiltBtn');
        const output = document.getElementById('filtOutput');

        step1Btn.onclick = () => {
            currentStep = 1;
            paperPlaced = true;
            step1Btn.className = "btn btn-success text-start";
            step2Btn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Step 1 Complete:</span> Filter paper cone folded and placed inside the filter funnel. Now click Step 2 to pour the sand-water mixture.`;
        };

        step2Btn.onclick = () => {
            if (currentStep < 1) return;
            currentStep = 2;
            isPouring = true;
            step2Btn.className = "btn btn-primary text-start";
            output.innerHTML = `<span class="text-primary fw-bold">Step 2 In Progress:</span> Pouring sand-water mixture down the glass rod into the filter funnel...`;
        };

        step3Btn.onclick = () => {
            if (filtrateVolume < 40) return;
            currentStep = 3;
            step3Btn.className = "btn btn-info text-start text-white";
            output.innerHTML = `<span class="text-info fw-bold">Step 3 Complete &amp; Observation:</span><br>
            • <strong>Residue:</strong> Sand remains on the filter paper cone.<br>
            • <strong>Filtrate:</strong> Clear water collects in the conical flask.<br>
            <span class="text-warning">Conclusion:</span> Filtration separates insoluble solids from liquids.`;
        };

        resetBtn.onclick = () => {
            currentStep = 0;
            paperPlaced = false;
            isPouring = false;
            pourProgress = 0;
            filtrateVolume = 0;
            residueAmount = 0;
            droplets = [];
            sandParticles = [];
            step1Btn.className = "btn btn-outline-success text-start";
            step1Btn.disabled = false;
            step2Btn.className = "btn btn-outline-primary text-start";
            step2Btn.disabled = true;
            step3Btn.className = "btn btn-outline-info text-start";
            step3Btn.disabled = true;
            output.innerHTML = `<span class="text-info fw-bold">Step 1 Ready:</span> Click "Fold &amp; Place Filter Paper" to position the filter cone inside the funnel.`;
        };

        function drawFiltration() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Laboratory Bench
            ctx.fillStyle = "#1e293b";
            ctx.fillRect(0, H - 25, W, 25);
            ctx.fillStyle = "#334155";
            ctx.fillRect(0, H - 25, W, 4);

            // Coordinates for Conical Flask
            const fx = W * 0.5;
            const fy = H - 25;
            const flaskH = 140;
            const flaskTopY = fy - flaskH;
            const neckW = 34;
            const baseW = 120;

            // Render Liquid inside Conical Flask (Filtrate)
            if (filtrateVolume > 0) {
                const liqH = (filtrateVolume / 60) * 55;
                ctx.fillStyle = "rgba(56, 189, 248, 0.45)";
                ctx.beginPath();
                ctx.moveTo(fx - (baseW/2 - 6), fy);
                ctx.lineTo(fx + (baseW/2 - 6), fy);
                const currentTopW = baseW - (liqH / flaskH) * (baseW - neckW);
                ctx.lineTo(fx + currentTopW/2, fy - liqH);
                ctx.lineTo(fx - currentTopW/2, fy - liqH);
                ctx.closePath();
                ctx.fill();

                // Surface shimmer
                ctx.strokeStyle = "rgba(255,255,255,0.6)";
                ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.ellipse(fx, fy - liqH, currentTopW/2 - 2, 4, 0, 0, Math.PI * 2);
                ctx.stroke();
            }

            // Draw Conical Flask Glass Outline
            ctx.strokeStyle = "rgba(255, 255, 255, 0.85)";
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(fx - neckW/2, flaskTopY);
            ctx.lineTo(fx - neckW/2, flaskTopY + 30);
            ctx.lineTo(fx - baseW/2, fy);
            ctx.lineTo(fx + baseW/2, fy);
            ctx.lineTo(fx + neckW/2, flaskTopY + 30);
            ctx.lineTo(fx + neckW/2, flaskTopY);
            ctx.stroke();

            // Flask Label
            ctx.fillStyle = "#94a3b8";
            ctx.font = "bold 11px Outfit, sans-serif";
            ctx.fillText("Conical Flask", fx - 35, fy - 15);
            if (filtrateVolume > 0) {
                ctx.fillStyle = "#38bdf8";
                ctx.fillText(`Filtrate: ${filtrateVolume.toFixed(0)} ml Water`, fx - 50, fy - 35);
            }

            // Funnel Coordinates
            const funX = fx;
            const funStemTopY = flaskTopY + 15;
            const funStemBotY = flaskTopY + 70;
            const funConeTopY = flaskTopY - 55;
            const funTopW = 100;
            const funStemW = 10;

            // Draw Filter Funnel Glass Outline
            ctx.strokeStyle = "rgba(255,255,255,0.9)";
            ctx.lineWidth = 3.5;
            ctx.beginPath();
            ctx.moveTo(funX - funTopW/2, funConeTopY);
            ctx.lineTo(funX - funStemW/2, funStemTopY);
            ctx.lineTo(funX - funStemW/2, funStemBotY);
            ctx.lineTo(funX + funStemW/2, funStemBotY);
            ctx.lineTo(funX + funStemW/2, funStemTopY);
            ctx.lineTo(funX + funTopW/2, funConeTopY);
            ctx.stroke();

            // Draw Filter Paper Cone if placed
            if (paperPlaced) {
                ctx.fillStyle = "rgba(241, 245, 249, 0.9)";
                ctx.beginPath();
                ctx.moveTo(funX - funTopW/2 + 6, funConeTopY + 4);
                ctx.lineTo(funX - funStemW/2 + 2, funStemTopY);
                ctx.lineTo(funX + funStemW/2 - 2, funStemTopY);
                ctx.lineTo(funX + funTopW/2 - 6, funConeTopY + 4);
                ctx.closePath();
                ctx.fill();
                ctx.strokeStyle = "#cbd5e1";
                ctx.lineWidth = 1.5;
                ctx.stroke();

                // Fold crease lines
                ctx.strokeStyle = "#94a3b8";
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(funX, funStemTopY);
                ctx.lineTo(funX - funTopW/4, funConeTopY + 4);
                ctx.moveTo(funX, funStemTopY);
                ctx.lineTo(funX + funTopW/4, funConeTopY + 4);
                ctx.stroke();
            }

            // Pouring animation logic
            if (isPouring) {
                pourProgress += 0.5;
                if (pourProgress < 100) {
                    if (Math.random() < 0.6) {
                        droplets.push({
                            x: funX + (Math.random() - 0.5) * 4,
                            y: funStemBotY,
                            vy: Math.random() * 2 + 2,
                            r: Math.random() * 2.5 + 1.5
                        });
                    }
                    if (filtrateVolume < 60) filtrateVolume += 0.3;
                    if (residueAmount < 50) {
                        residueAmount += 0.25;
                        sandParticles.push({
                            x: funX + (Math.random() - 0.5) * (funTopW - 30),
                            y: funConeTopY + 15 + Math.random() * 30,
                            r: Math.random() * 2.5 + 1
                        });
                    }
                } else {
                    isPouring = false;
                    step3Btn.disabled = false;
                    output.innerHTML = `<span class="text-success fw-bold">Filtration Completed!</span> Liquid has passed through the filter paper into the flask. Click Step 3 to review observations and conclusion.`;
                }
            }

            // Draw Sand Residue accumulated on Filter Paper
            if (residueAmount > 0) {
                ctx.fillStyle = "#d97706"; // warm sand brown
                sandParticles.forEach(p => {
                    ctx.beginPath();
                    ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2);
                    ctx.fill();
                });

                ctx.fillStyle = "#fbbf24";
                ctx.font = "bold 11px Outfit, sans-serif";
                ctx.fillText("Residue (Sand)", funX + funTopW/2 + 10, funConeTopY + 20);
                ctx.strokeStyle = "#fbbf24";
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(funX + funTopW/2 + 5, funConeTopY + 16);
                ctx.lineTo(funX + 15, funConeTopY + 25);
                ctx.stroke();
            }

            // Animate Water Droplets dripping from funnel spout
            droplets.forEach((d, idx) => {
                d.y += d.vy;
                ctx.fillStyle = "#38bdf8";
                ctx.beginPath();
                ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
                ctx.fill();
                if (d.y > fy - (filtrateVolume/60)*55) {
                    droplets.splice(idx, 1);
                }
            });

            // Draw Beaker and Glass Rod during pouring
            if (isPouring || pourProgress > 0 && pourProgress < 100) {
                const bkX = funX - 80;
                const bkY = funConeTopY - 40;

                // Glass Rod
                ctx.strokeStyle = "rgba(255, 255, 255, 0.9)";
                ctx.lineWidth = 4;
                ctx.beginPath();
                ctx.moveTo(bkX - 10, bkY - 20);
                ctx.lineTo(funX - 5, funConeTopY + 10);
                ctx.stroke();

                // Tilted Beaker
                ctx.save();
                ctx.translate(bkX - 30, bkY);
                ctx.rotate(-Math.PI / 6);
                ctx.strokeStyle = "rgba(255,255,255,0.8)";
                ctx.lineWidth = 3;
                ctx.strokeRect(0, 0, 45, 65);
                // Mixture inside beaker
                ctx.fillStyle = "rgba(217, 119, 6, 0.5)";
                ctx.fillRect(4, 25, 37, 35);
                ctx.restore();

                // Mixture stream flowing down glass rod
                ctx.strokeStyle = "rgba(56, 189, 248, 0.7)";
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(bkX - 10, bkY - 10);
                ctx.lineTo(funX - 5, funConeTopY + 5);
                ctx.stroke();
            }

            requestAnimationFrame(drawFiltration);
        }

        drawFiltration();
    }

    /* =========================================================
       2. EVAPORATION EXPERIMENT SIMULATOR
    ========================================================= */
    function initEvaporation() {
        simTitle.innerText = "2: Evaporation Experiment";
        simDesc.innerText  = "To obtain a soluble solid (salt) from a salt solution by heating until water evaporates using a Bunsen burner.";

        theoryContainer.innerHTML = `
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-fire text-danger fs-3"></i>
                <h5 class="fw-bold mb-0">Evaporation Experiment Overview</h5>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-bullseye me-2"></i>Aim</h6>
                        <p class="mb-2">To obtain a soluble solid from a solution.</p>
                        <div class="badge bg-success-subtle text-success border border-success p-2">
                            <strong>Example:</strong> Obtaining salt from salt solution.
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 bg-light rounded text-dark border h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-tools me-2"></i>Apparatus</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Evaporating dish</li>
                            <li>Tripod stand</li>
                            <li>Wire gauze</li>
                            <li>Bunsen burner</li>
                            <li>Beaker</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="p-3 bg-light rounded text-dark border mb-3">
                <h6 class="fw-bold text-success"><i class="bi bi-list-ol me-2"></i>Procedure</h6>
                <ol class="mb-0 small ps-3">
                    <li>Pour salt solution into an evaporating dish.</li>
                    <li>Heat gently until water evaporates.</li>
                    <li>Collect the remaining salt crystals.</li>
                </ol>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-warning-subtle text-dark h-100">
                        <h6 class="fw-bold text-warning-emphasis"><i class="bi bi-eye me-2"></i>Observation</h6>
                        <ul class="mb-0 small ps-3">
                            <li>Water changes into vapour.</li>
                            <li>Salt crystals remain.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded border bg-success-subtle text-dark h-100">
                        <h6 class="fw-bold text-success"><i class="bi bi-check-circle-fill me-2"></i>Conclusion</h6>
                        <p class="mb-0 small font-weight-bold fs-6">Evaporation separates dissolved solids from liquids</p>
                    </div>
                </div>
            </div>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0b1329;">
                        <canvas id="evapCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-fire text-danger me-1"></i> Heating Controls</h6>
                        
                        <div class="mb-3">
                            <button class="btn btn-primary w-100" id="pourSolBtn">
                                <i class="bi bi-box-arrow-in-down me-1"></i> 1. Pour Salt Solution
                            </button>
                        </div>

                        <div class="mb-3">
                            <button class="btn btn-warning w-100 text-dark fw-bold" id="igniteBtn" disabled>
                                <i class="bi bi-fire me-1"></i> 2. Ignite Bunsen Burner
                            </button>
                        </div>

                        <div class="mb-3">
                            <label class="form-label font-weight-bold small text-white">Heat Intensity (<span id="heatVal">Gentle (100°C)</span>)</label>
                            <input type="range" class="form-range" id="heatRange" min="1" max="3" value="1" disabled>
                        </div>

                        <button class="btn btn-danger w-100" id="resetEvapBtn">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset Experiment
                        </button>
                    </div>

                    <div class="p-3 bg-dark rounded text-white font-monospace small border border-secondary" id="evapOutput">
                        <span class="text-info fw-bold">Step 1:</span> Click "Pour Salt Solution" to add 50ml salt solution into the evaporating dish.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('evapCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let hasSolution = false;
        let isHeating = false;
        let heatLevel = 1; // 1: Gentle, 2: Moderate, 3: High
        let liquidLevel = 100; // %
        let temp = 25; // °C
        let steamParticles = [];
        let saltCrystals = [];

        const pourSolBtn = document.getElementById('pourSolBtn');
        const igniteBtn = document.getElementById('igniteBtn');
        const heatRange = document.getElementById('heatRange');
        const heatVal = document.getElementById('heatVal');
        const resetEvapBtn = document.getElementById('resetEvapBtn');
        const output = document.getElementById('evapOutput');

        pourSolBtn.onclick = () => {
            hasSolution = true;
            liquidLevel = 100;
            saltCrystals = [];
            pourSolBtn.disabled = true;
            igniteBtn.disabled = false;
            output.innerHTML = `<span class="text-success fw-bold">Step 1 Complete:</span> Salt solution poured into the evaporating dish. Click "Ignite Bunsen Burner" to heat gently.`;
        };

        igniteBtn.onclick = () => {
            if (!hasSolution) return;
            isHeating = !isHeating;
            heatRange.disabled = !isHeating;

            if (isHeating) {
                igniteBtn.className = "btn btn-danger w-100 fw-bold";
                igniteBtn.innerHTML = `<i class="bi bi-power me-1"></i> Turn Off Burner`;
                output.innerHTML = `<span class="text-warning fw-bold">Heating Active:</span> Bunsen burner ignited. Water is heating up to 100°C and turning into vapour...`;
            } else {
                igniteBtn.className = "btn btn-warning w-100 text-dark fw-bold";
                igniteBtn.innerHTML = `<i class="bi bi-fire me-1"></i> Ignite Bunsen Burner`;
                output.innerHTML = `<span class="text-info fw-bold">Heating Paused:</span> Burner turned off.`;
            }
        };

        heatRange.oninput = (e) => {
            heatLevel = parseInt(e.target.value);
            const labels = ["Gentle (100°C)", "Moderate (150°C)", "High (200°C)"];
            heatVal.innerText = labels[heatLevel - 1];
        };

        resetEvapBtn.onclick = () => {
            hasSolution = false;
            isHeating = false;
            heatLevel = 1;
            liquidLevel = 100;
            temp = 25;
            steamParticles = [];
            saltCrystals = [];
            pourSolBtn.disabled = false;
            igniteBtn.disabled = true;
            igniteBtn.className = "btn btn-warning w-100 text-dark fw-bold";
            igniteBtn.innerHTML = `<i class="bi bi-fire me-1"></i> 2. Ignite Bunsen Burner`;
            heatRange.disabled = true;
            heatRange.value = 1;
            heatVal.innerText = "Gentle (100°C)";
            output.innerHTML = `<span class="text-info fw-bold">Step 1:</span> Click "Pour Salt Solution" to add 50ml salt solution into the evaporating dish.`;
        };

        function drawEvaporation() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const W = canvas.width;
            const H = canvas.height;

            // Bench
            ctx.fillStyle = "#1e293b";
            ctx.fillRect(0, H - 25, W, 25);
            ctx.fillStyle = "#334155";
            ctx.fillRect(0, H - 25, W, 4);

            const bx = W * 0.5;
            const by = H - 25;

            // Bunsen Burner
            const burnerH = 65;
            const burnerTopY = by - burnerH;
            ctx.fillStyle = "#475569";
            ctx.fillRect(bx - 30, by - 10, 60, 10); // base
            ctx.fillStyle = "#94a3b8";
            ctx.fillRect(bx - 8, burnerTopY, 16, burnerH - 10); // barrel

            // Animated Flame if heating
            if (isHeating) {
                if (temp < 100) temp += heatLevel * 1.5;

                const flameH = 35 + heatLevel * 10;
                const flameGrad = ctx.createRadialGradient(bx, burnerTopY - flameH/2, 2, bx, burnerTopY - flameH/2, 20);
                if (heatLevel === 1) {
                    flameGrad.addColorStop(0, "#38bdf8"); // blue gentle flame
                    flameGrad.addColorStop(0.6, "#0284c7");
                    flameGrad.addColorStop(1, "transparent");
                } else {
                    flameGrad.addColorStop(0, "#fef08a"); // hot yellow/blue flame
                    flameGrad.addColorStop(0.4, "#f97316");
                    flameGrad.addColorStop(0.8, "#38bdf8");
                    flameGrad.addColorStop(1, "transparent");
                }

                ctx.fillStyle = flameGrad;
                ctx.beginPath();
                ctx.moveTo(bx - 12, burnerTopY);
                ctx.quadraticCurveTo(bx, burnerTopY - flameH - Math.random()*5, bx + 12, burnerTopY);
                ctx.closePath();
                ctx.fill();
            } else {
                if (temp > 25) temp -= 0.5;
            }

            // Tripod Stand
            const tripodTopY = burnerTopY - 40;
            ctx.strokeStyle = "#64748b";
            ctx.lineWidth = 4;
            // Left leg
            ctx.beginPath();
            ctx.moveTo(bx - 55, tripodTopY);
            ctx.lineTo(bx - 70, by);
            ctx.stroke();
            // Right leg
            ctx.beginPath();
            ctx.moveTo(bx + 55, tripodTopY);
            ctx.lineTo(bx + 70, by);
            ctx.stroke();
            // Top ring
            ctx.fillStyle = "#475569";
            ctx.fillRect(bx - 60, tripodTopY - 5, 120, 8);

            // Wire Gauze
            ctx.fillStyle = "#94a3b8";
            ctx.fillRect(bx - 50, tripodTopY - 8, 100, 4);
            ctx.strokeStyle = "#cbd5e1";
            ctx.lineWidth = 1;
            for(let gx = bx - 45; gx <= bx + 45; gx += 6) {
                ctx.beginPath();
                ctx.moveTo(gx, tripodTopY - 8);
                ctx.lineTo(gx, tripodTopY - 4);
                ctx.stroke();
            }

            // Evaporating Dish sitting on wire gauze
            const dishY = tripodTopY - 8;
            const dishW = 90;
            const dishH = 30;

            ctx.strokeStyle = "#f8fafc";
            ctx.lineWidth = 3;
            ctx.fillStyle = "rgba(248, 250, 252, 0.15)";
            ctx.beginPath();
            ctx.ellipse(bx, dishY - dishH/2, dishW/2, dishH, 0, 0, Math.PI);
            ctx.fill();
            ctx.stroke();

            // Salt Solution inside Dish
            if (hasSolution && liquidLevel > 0) {
                const fillH = (liquidLevel / 100) * (dishH - 4);
                ctx.fillStyle = "rgba(56, 189, 248, 0.5)";
                ctx.beginPath();
                ctx.ellipse(bx, dishY - 4 - fillH/2, (dishW/2 - 5) * (liquidLevel/100), fillH, 0, 0, Math.PI);
                ctx.fill();

                // Evaporation Logic
                if (isHeating && temp >= 90) {
                    liquidLevel -= heatLevel * 0.15;
                    if (liquidLevel < 0) liquidLevel = 0;

                    // Generate steam particles
                    if (Math.random() < 0.7) {
                        steamParticles.push({
                            x: bx + (Math.random() - 0.5) * (dishW - 20),
                            y: dishY - 15,
                            vy: -(Math.random() * 1.5 + 1),
                            r: Math.random() * 4 + 2,
                            alpha: 0.8
                        });
                    }

                    // Form salt crystals
                    if (saltCrystals.length < 40 && Math.random() < 0.4) {
                        saltCrystals.push({
                            x: bx + (Math.random() - 0.5) * (dishW - 30),
                            y: dishY - 6 - Math.random() * 4,
                            size: Math.random() * 3 + 2
                        });
                    }
                }
            }

            // Draw Steam / Vapour rising
            steamParticles.forEach((sp, idx) => {
                sp.y += sp.vy;
                sp.alpha -= 0.015;
                ctx.fillStyle = `rgba(241, 245, 249, ${Math.max(0, sp.alpha)})`;
                ctx.beginPath();
                ctx.arc(sp.x, sp.y, sp.r, 0, Math.PI * 2);
                ctx.fill();
                if (sp.alpha <= 0) steamParticles.splice(idx, 1);
            });

            // Draw Salt Crystals accumulated in Dish
            if (saltCrystals.length > 0) {
                ctx.fillStyle = "#ffffff";
                saltCrystals.forEach(c => {
                    ctx.fillRect(c.x, c.y, c.size, c.size);
                    ctx.strokeStyle = "#e2e8f0";
                    ctx.strokeRect(c.x, c.y, c.size, c.size);
                });
            }

            // Evaporation Completion Check
            if (hasSolution && liquidLevel <= 0 && isHeating) {
                isHeating = false;
                heatRange.disabled = true;
                igniteBtn.disabled = true;
                igniteBtn.className = "btn btn-secondary w-100 fw-bold";
                igniteBtn.innerHTML = `<i class="bi bi-check-circle me-1"></i> Evaporation Complete`;
                output.innerHTML = `<span class="text-success fw-bold">Experiment Complete!</span><br>
                • <strong>Observation:</strong> All water changed into vapour. White salt crystals remain in the evaporating dish.<br>
                <span class="text-warning">Conclusion:</span> Evaporation separates dissolved solids from liquids.`;
            }

            // Labels and Live Stats
            ctx.fillStyle = "#cbd5e1";
            ctx.font = "bold 11px Outfit, sans-serif";
            ctx.fillText("Evaporating Dish", bx - 40, dishY - dishH - 10);

            ctx.fillStyle = "#38bdf8";
            ctx.fillText(`Temp: ${temp.toFixed(0)}°C`, bx - 130, dishY - 10);
            if (hasSolution) {
                ctx.fillText(`Water: ${liquidLevel.toFixed(0)}%`, bx + 70, dishY - 10);
                if (saltCrystals.length > 0) {
                    ctx.fillStyle = "#ffffff";
                    ctx.fillText(`Salt Crystals: ${saltCrystals.length} grains`, bx + 70, dishY + 10);
                }
            }

            requestAnimationFrame(drawEvaporation);
        }

        drawEvaporation();
    }

    // 1. CHEMICAL MIXER SIMULATOR
    function initChemicalMixer() {
        simTitle.innerText = "Virtual Chemical Mixer";
        simDesc.innerText = "Select two chemicals from the supply cabinets, pour them into the virtual beaker, and control temperature to trigger safety reactions.";

        theoryContainer.innerHTML = `
            <h5>Theory & Safety</h5>
            <p>Chemical reactions occur when chemical bonds are broken and formed, creating new substances. Speed of reaction increases with heat as particles collide faster.</p>
            <ul>
                <li><strong>HCl (Acid) + NaOH (Base) + Phenolphthalein:</strong> Acid-base neutralization. Indicator fades from pink to colorless when neutral/acidic.</li>
                <li><strong>Sodium Carbonate + HCl:</strong> Na₂CO₃ + 2HCl → 2NaCl + H₂O + CO₂↑. Rapid gas production (effervescence) and release of CO₂ bubbles.</li>
                <li><strong>Copper Sulfate + Ammonia:</strong> Turns light blue copper solution into a dark royal blue complex ([Cu(NH₃)₄]²⁺).</li>
            </ul>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#111;">
                        <canvas id="chemCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-funnel"></i> Chemical Selection</h6>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Reagent A (In Beaker)</label>
                            <select id="reagentA" class="form-select">
                                <option value="hcl_indicator">HCl (with Phenolphthalein Indicator)</option>
                                <option value="sod_carb">Sodium Carbonate Solution</option>
                                <option value="copper_sulfate">Copper Sulfate Solution</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Reagent B (Add to Beaker)</label>
                            <select id="reagentB" class="form-select">
                                <option value="naoh">NaOH (Sodium Hydroxide)</option>
                                <option value="hcl">HCl (Hydrochloric Acid)</option>
                                <option value="ammonia">Aqueous Ammonia</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Heat Source (Temp: <span id="tempVal">25</span>°C)</label>
                            <input type="range" class="form-range" id="tempRange" min="20" max="100" value="25">
                        </div>
                        <button class="btn btn-grad w-100" id="mixBtn"><i class="bi bi-play-circle-fill me-1"></i>Mix Chemicals</button>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="mixerOutput">
                        Status: Ready. Select reactants and click Mix.
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('chemCanvas');
        const ctx = canvas.getContext('2d');
        
        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let liquidColor = "rgba(0, 0, 0, 0)";
        let targetColor = "rgba(0, 0, 0, 0)";
        let temp = 25;
        let mixProgress = 0;
        let reactionHappening = false;
        let bubbles = [];

        document.getElementById('tempRange').addEventListener('input', (e) => {
            temp = parseInt(e.target.value);
            document.getElementById('tempVal').innerText = temp;
        });

        document.getElementById('mixBtn').addEventListener('click', () => {
            const reactantA = document.getElementById('reagentA').value;
            const reactantB = document.getElementById('reagentB').value;
            const output = document.getElementById('mixerOutput');

            reactionHappening = true;
            mixProgress = 0;
            bubbles = [];

            if (reactantA === 'hcl_indicator' && reactantB === 'naoh') {
                // neutralization reaction: HCl is clear with indicator, adding NaOH turns it pink-purple!
                liquidColor = "rgba(224, 242, 230, 0.4)"; // light starting acid
                targetColor = "rgba(230, 0, 126, 0.65)"; // bright pink endpoint base excess
                output.innerHTML = "Result: Neutralization Reaction.<br>HCl + NaOH → NaCl + H₂O.<br>Phenolphthalein turns pink in basic conditions.";
            } else if (reactantA === 'sod_carb' && reactantB === 'hcl') {
                liquidColor = "rgba(240, 240, 240, 0.5)";
                targetColor = "rgba(255, 255, 255, 0.4)";
                output.innerHTML = "Result: Decomposition.<br>Na₂CO₃ + 2HCl → 2NaCl + H₂O + CO₂↑.<br>Carbon Dioxide gas bubbles observed.";
                // Create gas bubbles
                const count = Math.ceil(temp * 0.8);
                for(let i=0; i<count; i++) {
                    bubbles.push({
                        x: Math.random() * 120 + (canvas.width/2 - 60),
                        y: canvas.height - 70 - Math.random()*20,
                        r: Math.random() * 3 + 1,
                        vy: -(Math.random() * (temp/25) + 0.5)
                    });
                }
            } else if (reactantA === 'copper_sulfate' && reactantB === 'ammonia') {
                liquidColor = "rgba(0, 150, 255, 0.5)"; // cyan blue
                targetColor = "rgba(0, 0, 139, 0.8)"; // royal blue complex
                output.innerHTML = "Result: Complexation.<br>Cu²⁺ + 4NH₃ → [Cu(NH₃)₄]²⁺.<br>Deep blue tetraamminecopper(II) formed.";
            } else {
                liquidColor = "rgba(200, 200, 200, 0.3)";
                targetColor = "rgba(200, 200, 200, 0.3)";
                output.innerHTML = "Result: No significant reaction or incompatible reactants.";
            }
        });

        function animateMixer() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Draw Laboratory Table
            ctx.fillStyle = "#222";
            ctx.fillRect(0, canvas.height - 20, canvas.width, 20);

            // Beaker Coordinates
            const bx = canvas.width / 2;
            const bh = 180;
            const by = canvas.height - 20 - bh;
            const bw = 150;

            // Draw Beaker liquid
            if (reactionHappening) {
                if (mixProgress < 1) {
                    mixProgress += 0.01;
                }
                // Linear color blending
                ctx.fillStyle = targetColor;
            } else {
                ctx.fillStyle = "rgba(255, 255, 255, 0.1)"; // default empty/water
            }
            
            // Render Liquid inside beaker bounds
            ctx.beginPath();
            ctx.moveTo(bx - bw/2 + 4, by + bh);
            ctx.lineTo(bx + bw/2 - 4, by + bh);
            ctx.lineTo(bx + bw/2 - 4, by + bh/2);
            ctx.lineTo(bx - bw/2 + 4, by + bh/2);
            ctx.closePath();
            ctx.fill();

            // Render bubbles (if decomposition)
            if (bubbles.length > 0) {
                ctx.fillStyle = "rgba(255,255,255,0.7)";
                bubbles.forEach(b => {
                    b.y += b.vy;
                    // reset bubble to bottom if it rises above liquid level (by+bh/2)
                    if (b.y < by + bh/2 + 10) {
                        b.y = by + bh - 10;
                        b.x = Math.random() * (bw - 20) + (bx - bw/2 + 10);
                    }
                    ctx.beginPath();
                    ctx.arc(b.x, b.y, b.r, 0, Math.PI*2);
                    ctx.fill();
                });
            }

            // Draw Beaker outline
            ctx.strokeStyle = "#fff";
            ctx.lineWidth = 5;
            ctx.beginPath();
            ctx.moveTo(bx - bw/2, by);
            ctx.lineTo(bx - bw/2, by + bh);
            ctx.lineTo(bx + bw/2, by + bh);
            ctx.lineTo(bx + bw/2, by);
            ctx.stroke();

            // Beaker scale marks
            ctx.strokeStyle = "rgba(255,255,255,0.4)";
            ctx.lineWidth = 2;
            for(let mark = 1; mark <= 4; mark++) {
                const my = by + bh - (mark * (bh / 5));
                ctx.beginPath();
                ctx.moveTo(bx + bw/2 - 20, my);
                ctx.lineTo(bx + bw/2, my);
                ctx.stroke();
                ctx.fillStyle = "rgba(255,255,255,0.7)";
                ctx.font = "9px monospace";
                ctx.fillText(`${mark * 100}ml`, bx + bw/2 - 50, my + 3);
            }

            requestAnimationFrame(animateMixer);
        }
        animateMixer();
    }

    // 2. PERIODIC TABLE EXPLORATION
    function initPeriodicTable() {
        simTitle.innerText = "Interactive Periodic Table";
        simDesc.innerText = "Hover or click elements to examine key properties, configurations, shell orbitals, and electronegativity ranges.";

        theoryContainer.innerHTML = `
            <h5>Theory of Periodic Trends</h5>
            <p>Dmitri Mendeleev formulated the Periodic Law. Elements show periodic patterns in properties:</p>
            <ul>
                <li><strong>Atomic Radius:</strong> Decreases left-to-right across a period due to increased nuclear attraction; increases down a group.</li>
                <li><strong>Electronegativity:</strong> Measures attraction for shared electrons. Increases left-to-right; decreases top-to-bottom.</li>
            </ul>
        `;

        // Create Grid elements data
        const elements = [
            { num: 1, sym: "H", name: "Hydrogen", mass: 1.008, neg: 2.20, conf: "1s¹", desc: "Most abundant chemical substance in the universe.", col: 1, row: 1 },
            { num: 2, sym: "He", name: "Helium", mass: 4.0026, neg: "N/A", conf: "1s²", desc: "Colorless, odorless, tasteless, non-toxic, inert noble gas.", col: 18, row: 1 },
            
            { num: 3, sym: "Li", name: "Lithium", mass: 6.94, neg: 0.98, conf: "[He] 2s¹", desc: "Soft, silvery-white alkali metal; least dense of all solid elements.", col: 1, row: 2 },
            { num: 4, sym: "Be", name: "Beryllium", mass: 9.0122, neg: 1.57, conf: "[He] 2s²", desc: "Relatively rare element in the universe, often forming into minerals.", col: 2, row: 2 },
            { num: 5, sym: "B", name: "Boron", mass: 10.81, neg: 2.04, conf: "[He] 2s² 2p¹", desc: "Low-abundance metalloid element, common in boric acid salts.", col: 13, row: 2 },
            { num: 6, sym: "C", name: "Carbon", mass: 12.011, neg: 2.55, conf: "[He] 2s² 2p²", desc: "Tetravalent nonmetal that forms the organic chemical basis of all known life.", col: 14, row: 2 },
            { num: 7, sym: "N", name: "Nitrogen", mass: 14.007, neg: 3.04, conf: "[He] 2s² 2p³", desc: "Makes up about 78% of Earth's atmosphere.", col: 15, row: 2 },
            { num: 8, sym: "O", name: "Oxygen", mass: 15.999, neg: 3.44, conf: "[He] 2s² 2p⁴", desc: "Highly reactive nonmetal and oxidizing agent critical to respiration.", col: 16, row: 2 },
            { num: 9, sym: "F", name: "Fluorine", mass: 18.998, neg: 3.98, conf: "[He] 2s² 2p⁵", desc: "Extremely toxic, reactive halogen; most electronegative element.", col: 17, row: 2 },
            { num: 10, sym: "Ne", name: "Neon", mass: 20.180, neg: "N/A", conf: "[He] 2s² 2p⁶", desc: "Noble gas that glows with a reddish-orange light in discharge lamps.", col: 18, row: 2 },

            { num: 11, sym: "Na", name: "Sodium", mass: 22.990, neg: 0.93, conf: "[Ne] 3s¹", desc: "Highly reactive alkali metal, abundant in oceans as NaCl.", col: 1, row: 3 },
            { num: 12, sym: "Mg", name: "Magnesium", mass: 24.305, neg: 1.31, conf: "[Ne] 3s²", desc: "Shiny gray solid alkaline earth metal; vital helper molecule for biochemistry.", col: 2, row: 3 },
            { num: 13, sym: "Al", name: "Aluminium", mass: 26.982, neg: 1.61, conf: "[Ne] 3s² 3p¹", desc: "Lightweight, corrosion-resistant post-transition metal.", col: 13, row: 3 },
            { num: 14, sym: "Si", name: "Silicon", mass: 28.085, neg: 1.90, conf: "[Ne] 3s² 3p²", desc: "Hard, crystalline metalloid; standard semiconductor in electronics.", col: 14, row: 3 },
            { num: 15, sym: "P", name: "Phosphorus", mass: 30.974, neg: 2.19, conf: "[Ne] 3s² 3p³", desc: "Highly reactive nonmetal; foundational constituent of DNA backbone.", col: 15, row: 3 },
            { num: 16, sym: "S", name: "Sulfur", mass: 32.06, neg: 2.58, conf: "[Ne] 3s² 3p⁴", desc: "Abundant, multivalent nonmetal; bright yellow solid at room temp.", col: 16, row: 3 },
            { num: 17, sym: "Cl", name: "Chlorine", mass: 35.45, neg: 3.16, conf: "[Ne] 3s² 3p⁵", desc: "Yellow-green halogen gas with strong bleaching/disinfecting action.", col: 17, row: 3 },
            { num: 18, sym: "Ar", name: "Argon", mass: 39.948, neg: "N/A", conf: "[Ne] 3s² 3p⁶", desc: "Third-most abundant gas in Earth's atmosphere.", col: 18, row: 3 }
        ];

        let tableHtml = `<div class="table-responsive"><div style="min-width:700px; display: grid; grid-template-columns: repeat(18, 1fr); gap: 5px;">`;
        
        // Render cells
        for (let row = 1; row <= 3; row++) {
            for (let col = 1; col <= 18; col++) {
                const match = elements.find(e => e.col === col && e.row === row);
                if (match) {
                    tableHtml += `
                        <div class="p-2 border rounded text-center cursor-pointer elem-btn" 
                             style="background: rgba(21,88,160, 0.15); border-color: var(--primary-color); height: 75px;"
                             data-num="${match.num}"
                             data-sym="${match.sym}"
                             data-name="${match.name}"
                             data-mass="${match.mass}"
                             data-neg="${match.neg}"
                             data-conf="${match.conf}"
                             data-desc="${match.desc}">
                            <div class="small text-secondary lh-1 mb-1" style="font-size:10px;">${match.num}</div>
                            <div class="fw-bold fs-5 lh-1 text-success">${match.sym}</div>
                            <div class="lh-1" style="font-size:9px; text-overflow:ellipsis; overflow:hidden; white-space:nowrap;">${match.name}</div>
                        </div>
                    `;
                } else {
                    tableHtml += `<div></div>`; // empty placeholder
                }
            }
        }
        tableHtml += `</div></div>`;
        simUiWrap.innerHTML = tableHtml;

        // Modal triggers
        document.querySelectorAll('.elem-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('elemName').innerText = btn.getAttribute('data-name');
                document.getElementById('elemBox').innerText = btn.getAttribute('data-sym');
                document.getElementById('elemNum').innerText = btn.getAttribute('data-num');
                document.getElementById('elemMass').innerText = btn.getAttribute('data-mass');
                document.getElementById('elemNeg').innerText = btn.getAttribute('data-neg');
                document.getElementById('elemConfig').innerText = btn.getAttribute('data-conf');
                document.getElementById('elemDesc').innerText = btn.getAttribute('data-desc');

                const myModal = new bootstrap.Modal(document.getElementById('elementModal'));
                myModal.show();
            });
        });
    }

    // 3. TITRATION LAB SIMULATOR
    function initTitrationLab() {
        simTitle.innerText = "Acid-Base Titration Simulator";
        simDesc.innerText = "Open the burette valve to drip standard HCl (0.1M) into 10ml of unknown concentration NaOH. Spot the exact endpoint when the indicator turns clear.";

        theoryContainer.innerHTML = `
            <h5>Titration Calculations</h5>
            <p>At the equivalence point, moles of H⁺ ions equal moles of OH⁻ ions:</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Formula: M₁ * V₁ = M₂ * V₂</div>
            <ul>
                <li><strong>M₁:</strong> Molarity of HCl (0.1M)</li>
                <li><strong>V₁:</strong> Neutralizing volume of HCl used (ml)</li>
                <li><strong>M₂:</strong> Molarity of NaOH (Unknown)</li>
                <li><strong>V₂:</strong> Volume of NaOH analyzed (10ml)</li>
            </ul>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#151515;">
                        <canvas id="titrationCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-6 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-droplet-half"></i> Stopcock Controls</h6>
                        <div class="mb-3 d-flex gap-2">
                            <button class="btn btn-outline-custom w-50" id="dripBtn"><i class="bi bi-caret-down-fill"></i> Add Drip</button>
                            <button class="btn btn-grad w-50" id="valveBtn"><i class="bi bi-play-fill"></i> Flow Valve</button>
                        </div>
                        <hr>
                        <div class="row text-center">
                            <div class="col-6 mb-2">
                                <span class="d-block small text-muted">Burette HCl Reading</span>
                                <strong class="fs-4" id="hclVol">0.00</strong> ml
                            </div>
                            <div class="col-6 mb-2">
                                <span class="d-block small text-muted">Beaker Flask Color</span>
                                <strong class="fs-5 text-uppercase" id="colorText" style="color:#e6007e;">Deep Pink</strong>
                            </div>
                        </div>
                        <button class="btn btn-danger w-100 mt-3" id="resetTitration"><i class="bi bi-arrow-clockwise"></i> Reset Experiment</button>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="titrationOutput">
                        Status: NaOH is alkaline (pH ~13). Slowly add HCl to reach the neutral endpoint (pH 7).
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('titrationCanvas');
        const ctx = canvas.getContext('2d');
        
        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        let hclAdded = 0.0;
        // target endpoint is randomly set between 12.0 and 15.0 ml for realism
        const endpoint = 12.5 + Math.random() * 2; 
        let valveOpen = false;
        let isComplete = false;

        document.getElementById('dripBtn').addEventListener('click', () => {
            if (isComplete) return;
            addHCl(0.1);
        });

        const valveBtn = document.getElementById('valveBtn');
        valveBtn.addEventListener('click', () => {
            if (isComplete) return;
            valveOpen = !valveOpen;
            if (valveOpen) {
                valveBtn.innerHTML = `<i class="bi bi-pause-fill"></i> Pause Valve`;
                valveBtn.className = "btn btn-warning w-50";
            } else {
                valveBtn.innerHTML = `<i class="bi bi-play-fill"></i> Flow Valve`;
                valveBtn.className = "btn btn-grad w-50";
            }
        });

        document.getElementById('resetTitration').addEventListener('click', () => {
            hclAdded = 0;
            valveOpen = false;
            isComplete = false;
            document.getElementById('hclVol').innerText = "0.00";
            document.getElementById('colorText').innerText = "Deep Pink";
            document.getElementById('colorText').style.color = "#e6007e";
            document.getElementById('titrationOutput').innerHTML = "Status: NaOH is alkaline (pH ~13). Slowly add HCl to reach the neutral endpoint (pH 7).";
            valveBtn.innerHTML = `<i class="bi bi-play-fill"></i> Flow Valve`;
            valveBtn.className = "btn btn-grad w-50";
        });

        function addHCl(amount) {
            hclAdded += amount;
            if (hclAdded >= 25.0) hclAdded = 25.0;
            document.getElementById('hclVol').innerText = hclAdded.toFixed(2);

            const output = document.getElementById('titrationOutput');
            const colorText = document.getElementById('colorText');

            if (hclAdded >= endpoint && !isComplete) {
                isComplete = true;
                valveOpen = false;
                colorText.innerText = "Colorless";
                colorText.style.color = "#fff";
                const concNaOH = (0.1 * hclAdded) / 10.0;
                output.innerHTML = `
                    <span class="text-success fw-bold">ENDPOINT REACHED!</span><br>
                    HCl Neutralization volume (V₁): ${hclAdded.toFixed(2)} ml.<br>
                    Molarity of NaOH (M₂) = (0.1 * ${hclAdded.toFixed(2)}) / 10.0 = <span class="fw-bold">${concNaOH.toFixed(4)} M</span>.
                `;
            }
        }

        function drawTitration() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Table
            ctx.fillStyle = "#222";
            ctx.fillRect(0, canvas.height - 20, canvas.width, 20);

            // Lab Stand (Vertical bar and base)
            ctx.fillStyle = "#555";
            ctx.fillRect(120, 50, 8, canvas.height - 70);
            ctx.fillRect(80, canvas.height - 30, 90, 10);
            
            // Burette Clamp
            ctx.fillStyle = "#777";
            ctx.fillRect(120, 120, 40, 10);

            // Burette
            ctx.strokeStyle = "rgba(255,255,255,0.7)";
            ctx.lineWidth = 3;
            ctx.strokeRect(150, 40, 15, 180);

            // Burette liquid
            ctx.fillStyle = "rgba(0, 150, 255, 0.25)";
            const fillHeight = 180 * (1 - (hclAdded / 25));
            ctx.fillRect(151, 40 + (180 - fillHeight), 13, fillHeight);

            // Valve/Stopcock
            ctx.fillStyle = valveOpen ? "#0A8A3A" : "#dc3545";
            ctx.fillRect(145, 215, 25, 10);

            // Drips
            if (valveOpen) {
                addHCl(0.04);
                // Draw falling drop
                ctx.fillStyle = "#0dcaf0";
                ctx.beginPath();
                ctx.arc(157, 240 + (Date.now() % 60) * 0.5, 4, 0, Math.PI*2);
                ctx.fill();
            }

            // Flask (Conical)
            const fx = 157;
            const fy = canvas.height - 80;
            ctx.strokeStyle = "#fff";
            ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(fx - 15, fy);
            ctx.lineTo(fx - 15, fy + 20);
            ctx.lineTo(fx - 40, fy + 60);
            ctx.lineTo(fx + 40, fy + 60);
            ctx.lineTo(fx + 15, fy + 20);
            ctx.lineTo(fx + 15, fy);
            ctx.closePath();
            ctx.stroke();

            // Flask liquid
            ctx.fillStyle = isComplete ? "rgba(255,255,255,0.1)" : "rgba(230, 0, 126, 0.4)";
            ctx.beginPath();
            ctx.moveTo(fx - 27, fy + 40);
            ctx.lineTo(fx + 27, fy + 40);
            ctx.lineTo(fx + 38, fy + 58);
            ctx.lineTo(fx - 38, fy + 58);
            ctx.closePath();
            ctx.fill();

            requestAnimationFrame(drawTitration);
        }
        drawTitration();
    }

    /* =========================================================
       4. ACIDS & BASES pH SIMULATOR
    ========================================================= */
    function initAcidsBases() {
        simTitle.innerText = "Acids & Bases pH Simulator";
        simDesc.innerText  = "Drop substances into the virtual solution and observe pH changes using indicators. Measure the exact pH of common chemicals.";

        theoryContainer.innerHTML = `
            <h5>pH Scale &amp; Acid-Base Theory</h5>
            <p>The pH scale measures hydrogen ion concentration: <strong>pH = -log[H⁺]</strong>. Ranges from 0 (strongest acid) to 14 (strongest base), with 7 as neutral.</p>
            <table class="table table-sm table-bordered small mt-2">
                <thead class="table-success"><tr><th>Substance</th><th>pH</th><th>Classification</th></tr></thead>
                <tbody>
                    <tr><td>Hydrochloric Acid (HCl 1M)</td><td>0</td><td>Strong Acid</td></tr>
                    <tr><td>Lemon Juice</td><td>2</td><td>Weak Acid</td></tr>
                    <tr><td>Vinegar (CH₃COOH)</td><td>3</td><td>Weak Acid</td></tr>
                    <tr><td>Coffee</td><td>5</td><td>Weak Acid</td></tr>
                    <tr><td>Pure Water</td><td>7</td><td>Neutral</td></tr>
                    <tr><td>Baking Soda</td><td>9</td><td>Weak Base</td></tr>
                    <tr><td>Milk of Magnesia</td><td>10</td><td>Weak Base</td></tr>
                    <tr><td>Ammonia Solution</td><td>11</td><td>Weak Base</td></tr>
                    <tr><td>NaOH (1M)</td><td>14</td><td>Strong Base</td></tr>
                </tbody>
            </table>`;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-eyedropper"></i> pH Test Station</h6>
                        <label class="form-label fw-bold small">Select Substance</label>
                        <select id="phSelect" class="form-select mb-3">
                            <option value="0">Hydrochloric Acid 1M (HCl)</option>
                            <option value="2">Lemon Juice</option>
                            <option value="3">Vinegar (Acetic Acid)</option>
                            <option value="4">Cola / Soft Drink</option>
                            <option value="5">Coffee</option>
                            <option value="6">Milk</option>
                            <option value="7">Pure Water (Distilled)</option>
                            <option value="8">Egg White</option>
                            <option value="9">Baking Soda Solution</option>
                            <option value="10">Milk of Magnesia</option>
                            <option value="11">Ammonia Solution</option>
                            <option value="12">Household Bleach</option>
                            <option value="13">Lime (Ca(OH)₂)</option>
                            <option value="14">NaOH 1M (Strong Base)</option>
                        </select>
                        <button class="btn btn-grad w-100 mb-3" id="testPhBtn"><i class="bi bi-droplet-fill me-2"></i>Test pH</button>
                        <div class="text-center p-3 rounded" id="phDisplay" style="background:#111;border:2px solid #333;">
                            <div class="fs-1 fw-bold" id="phValue" style="color:#fff;font-family:monospace;">—</div>
                            <div class="small" id="phLabel">Select a substance and click Test pH</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3">pH Scale &amp; Indicators</h6>
                        <canvas id="phCanvas" width="320" height="220" style="width:100%;border-radius:8px;"></canvas>
                        <div class="row g-2 mt-2 text-center small" id="indicatorPanel">
                            <div class="col-4"><div class="p-2 rounded fw-bold" id="indLitmus" style="background:#ccc;">Litmus: —</div></div>
                            <div class="col-4"><div class="p-2 rounded fw-bold" id="indPhenol" style="background:#ccc;">Phenol: —</div></div>
                            <div class="col-4"><div class="p-2 rounded fw-bold" id="indUni" style="background:#ccc;">Universal: —</div></div>
                        </div>
                    </div>
                </div>
            </div>`;

        const phCanvas = document.getElementById('phCanvas');
        const phCtx = phCanvas.getContext('2d');

        function drawPhScale(activePh) {
            phCtx.clearRect(0, 0, 320, 220);
            // pH gradient bar
            const grad = phCtx.createLinearGradient(10, 0, 310, 0);
            grad.addColorStop(0,    '#cc0000');
            grad.addColorStop(0.25, '#ff6600');
            grad.addColorStop(0.4,  '#ffcc00');
            grad.addColorStop(0.5,  '#00aa44');
            grad.addColorStop(0.65, '#0066ff');
            grad.addColorStop(0.8,  '#6600cc');
            grad.addColorStop(1,    '#330066');
            phCtx.fillStyle = grad;
            phCtx.beginPath(); phCtx.roundRect(10, 30, 300, 40, 8); phCtx.fill();
            // Tick marks and numbers
            for (let i = 0; i <= 14; i++) {
                const tx = 10 + i * (300/14);
                phCtx.strokeStyle = 'rgba(255,255,255,0.6)'; phCtx.lineWidth = 1;
                phCtx.beginPath(); phCtx.moveTo(tx, 70); phCtx.lineTo(tx, 80); phCtx.stroke();
                phCtx.fillStyle = '#ddd'; phCtx.font = '10px monospace';
                phCtx.fillText(i, tx-4, 95);
            }
            phCtx.fillStyle='#888';phCtx.font='10px Outfit';
            phCtx.fillText('ACID',20,115);phCtx.fillText('NEUTRAL',140,115);phCtx.fillText('ALKALINE',240,115);
            // Active marker
            if(activePh !== null){
                const mx = 10 + activePh*(300/14);
                phCtx.fillStyle='#fff';
                phCtx.beginPath();phCtx.moveTo(mx,28);phCtx.lineTo(mx-6,15);phCtx.lineTo(mx+6,15);phCtx.closePath();phCtx.fill();
                phCtx.fillStyle='#fff'; phCtx.font='bold 12px Outfit';
                phCtx.fillText('pH '+activePh.toFixed(1), mx-15, 12);
            }
        }
        drawPhScale(null);

        document.getElementById('testPhBtn').onclick = () => {
            const ph = parseFloat(document.getElementById('phSelect').value);
            const phDisplay = document.getElementById('phDisplay');
            const phValue = document.getElementById('phValue');
            const phLabel = document.getElementById('phLabel');

            // Color based on pH
            let bg, col, label;
            if(ph<3){bg='#7f0000';col='#ff8888';label='Strong Acid';}
            else if(ph<6){bg='#8b4000';col='#ffaa44';label='Weak Acid';}
            else if(ph===7){bg='#004010';col='#44ff88';label='Neutral';}
            else if(ph<10){bg='#003870';col='#88ccff';label='Weak Base/Alkali';}
            else{bg='#2d0060';col='#cc88ff';label='Strong Base';}

            phDisplay.style.background=bg; phDisplay.style.borderColor=col;
            phValue.style.color=col; phValue.innerText=ph.toFixed(1);
            phLabel.innerHTML=`<span style="color:${col};font-weight:bold">${label}</span>`;
            drawPhScale(ph);

            // Indicators
            const litmus = ph<7?'Turns Red':'Stays Blue';
            const litColor = ph<7?'#cc3333':'#3333cc';
            const phenol = ph>=8.2?'Turns Pink':'Colorless';
            const phenColor = ph>=8.2?'#e6007e':'#ddd';
            const uni = ph<=2?'Red':ph<=4?'Orange':ph<=6?'Yellow':ph===7?'Green':ph<=9?'Teal':ph<=11?'Blue':'Purple';
            const uniColors=['Red','Orange','Yellow','Green','Teal','Blue','Purple'];
            const uniMap={'Red':'#cc0000','Orange':'#ff6600','Yellow':'#ffcc00','Green':'#00aa44','Teal':'#008888','Blue':'#0044cc','Purple':'#660099'};

            const il=document.getElementById('indLitmus'),ip=document.getElementById('indPhenol'),iu=document.getElementById('indUni');
            il.innerText='Litmus: '+litmus; il.style.background=litColor; il.style.color='#fff';
            ip.innerText='Phenol: '+phenol; ip.style.background=phenColor; ip.style.color='#fff';
            iu.innerText='Universal: '+uni; iu.style.background=uniMap[uni]||'#888'; iu.style.color='#fff';
        };
    }

    /* =========================================================
       5. ELECTROLYSIS SIMULATOR
    ========================================================= */
    function initElectrolysis() {
        simTitle.innerText = "Electrolysis of Water Simulator";
        simDesc.innerText  = "Apply a DC current to acidified water. Observe oxygen forming at the anode and hydrogen at the cathode in a 1:2 ratio.";

        theoryContainer.innerHTML = `
            <h5>Electrolysis Theory</h5>
            <p>Electrolysis uses <strong>electrical energy</strong> to drive a non-spontaneous chemical reaction. Water is split into its component elements.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Overall: 2H₂O(l) → 2H₂(g) + O₂(g)<br>Cathode (−): 4H⁺ + 4e⁻ → 2H₂ ↑<br>Anode (+): 2H₂O → O₂ + 4H⁺ + 4e⁻</div>
            <ul>
                <li>Hydrogen gas volume is always <strong>double</strong> the oxygen volume.</li>
                <li>Electrolyte (H₂SO₄) improves conductivity without being consumed.</li>
                <li>Test H₂ with burning splint: produces a \"squeaky pop\".</li>
                <li>Test O₂ with glowing splint: relights the splint.</li>
            </ul>`;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0a0a15;">
                        <canvas id="electroCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning"></i> Electrolysis Controls</h6>
                        <label class="form-label fw-bold small">Voltage (V: <span id="eVoltVal">6</span> V)</label>
                        <input type="range" class="form-range mb-3" id="eVoltRange" min="1" max="24" value="6" step="0.5">
                        <label class="form-label fw-bold small">Electrolyte Concentration</label>
                        <select id="eElecSelect" class="form-select mb-3">
                            <option value="0.3">Dilute H₂SO₄ (0.1 M)</option>
                            <option value="0.7" selected>Moderate H₂SO₄ (1 M)</option>
                            <option value="1.0">Concentrated H₂SO₄ (5 M)</option>
                        </select>
                        <div class="d-flex gap-2">
                            <button class="btn btn-grad w-50" id="eStartBtn"><i class="bi bi-play-fill"></i> Start</button>
                            <button class="btn btn-outline-danger w-50" id="eStopBtn"><i class="bi bi-stop-fill"></i> Stop</button>
                        </div>
                    </div>
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-2">Gas Volumes Collected</h6>
                        <div class="row text-center">
                            <div class="col-6">
                                <div class="small text-muted">Cathode (−) H₂</div>
                                <div class="fs-4 fw-bold" id="h2Vol" style="color:#0dcaf0;">0.0 ml</div>
                            </div>
                            <div class="col-6">
                                <div class="small text-muted">Anode (+) O₂</div>
                                <div class="fs-4 fw-bold" id="o2Vol" style="color:#ff6b6b;">0.0 ml</div>
                            </div>
                        </div>
                        <div class="text-center mt-2 small text-muted">Ratio H₂:O₂ = <span id="gasRatio" class="fw-bold text-success">—</span></div>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="electroOutput">
                        Set voltage and click Start to begin electrolysis.
                    </div>
                </div>
            </div>`;

        const ec = document.getElementById('electroCanvas');
        const ectx = ec.getContext('2d');
        ec.width = ec.parentElement.clientWidth;
        ec.height = ec.parentElement.clientWidth * (9/16);

        let running = false, voltage = 6, elec = 0.7;
        let h2Bubbles = [], o2Bubbles = [], h2Vol = 0, o2Vol = 0;

        document.getElementById('eVoltRange').oninput = e => {
            voltage = +e.target.value;
            document.getElementById('eVoltVal').innerText = voltage;
        };
        document.getElementById('eElecSelect').oninput = e => elec = +e.target.value;
        document.getElementById('eStartBtn').onclick = () => { running = true; };
        document.getElementById('eStopBtn').onclick = () => { running = false; };

        let frame2 = 0;
        function drawElectrolysis() {
            frame2++;
            ectx.clearRect(0, 0, ec.width, ec.height);
            ectx.fillStyle = '#0a0a15'; ectx.fillRect(0, 0, ec.width, ec.height);

            const W = ec.width, H = ec.height;
            const tankX = W*0.12, tankY = H*0.08, tankW = W*0.76, tankH = H*0.82;

            // Tank
            ectx.strokeStyle = 'rgba(255,255,255,0.6)'; ectx.lineWidth = 4;
            ectx.strokeRect(tankX, tankY, tankW, tankH);

            // Water fill
            const waterGrad = ectx.createLinearGradient(0, tankY, 0, tankY+tankH);
            waterGrad.addColorStop(0, 'rgba(100,180,255,0.1)');
            waterGrad.addColorStop(1, 'rgba(50,120,200,0.35)');
            ectx.fillStyle = waterGrad; ectx.fillRect(tankX+2, tankY+2, tankW-4, tankH-4);
            ectx.fillStyle = '#6bbde8aa';
            ectx.font = 'bold 11px Outfit'; ectx.fillText('Acidified Water (H₂SO₄ electrolyte)', tankX+10, tankY+tankH-12);

            // Electrodes
            const cathX = tankX + tankW*0.28, anX = tankX + tankW*0.72;
            const elecTop = tankY + 15, elecBot = tankY + tankH - 30;
            // Cathode (−) blue
            ectx.fillStyle = '#0d6efd'; ectx.fillRect(cathX-8, elecTop, 16, elecBot-elecTop);
            ectx.fillStyle = '#0d6efd'; ectx.font = 'bold 13px Outfit';
            ectx.fillText('− Cathode', cathX-35, elecTop-8);
            ectx.fillStyle = '#0dcaf0'; ectx.font = '11px Outfit';
            ectx.fillText('H₂↑', cathX-10, elecTop-22);
            // Anode (+) red
            ectx.fillStyle = '#dc3545'; ectx.fillRect(anX-8, elecTop, 16, elecBot-elecTop);
            ectx.fillStyle = '#dc3545'; ectx.font = 'bold 13px Outfit';
            ectx.fillText('+ Anode', anX-15, elecTop-8);
            ectx.fillStyle = '#ff8888'; ectx.font = '11px Outfit';
            ectx.fillText('O₂↑', anX-8, elecTop-22);

            // DC source wires
            ectx.strokeStyle = '#555'; ectx.lineWidth = 3;
            ectx.beginPath(); ectx.moveTo(cathX, tankY+15); ectx.lineTo(cathX, tankY-30); ectx.lineTo(W/2-30, tankY-30); ectx.stroke();
            ectx.beginPath(); ectx.moveTo(anX, tankY+15); ectx.lineTo(anX, tankY-30); ectx.lineTo(W/2+30, tankY-30); ectx.stroke();
            // Battery
            ectx.fillStyle = '#333'; ectx.fillRect(W/2-30, tankY-40, 60, 20); ectx.strokeStyle='#888'; ectx.lineWidth=2; ectx.strokeRect(W/2-30, tankY-40, 60, 20);
            ectx.fillStyle='#fff'; ectx.font='11px Outfit'; ectx.fillText(`${voltage}V DC`, W/2-18, tankY-26);

            if (running) {
                const rate = voltage * elec * 0.5;
                // Generate bubbles
                if (frame2 % Math.max(1, Math.floor(6/rate)) === 0) {
                    // H2 at cathode (2x more)
                    for(let i=0;i<2;i++) h2Bubbles.push({x:cathX+(Math.random()-0.5)*12,y:elecBot,r:Math.random()*3+2,vy:-(Math.random()*1.2+0.6)});
                    // O2 at anode
                    o2Bubbles.push({x:anX+(Math.random()-0.5)*12,y:elecBot,r:Math.random()*4+2,vy:-(Math.random()*1.2+0.6)});
                    h2Vol += rate * 0.15; o2Vol += rate * 0.075;
                    document.getElementById('h2Vol').innerText = h2Vol.toFixed(1)+' ml';
                    document.getElementById('o2Vol').innerText = o2Vol.toFixed(1)+' ml';
                    document.getElementById('gasRatio').innerText = '2 : 1 ✓';
                    document.getElementById('electroOutput').innerHTML=`
                        Running at ${voltage}V | Rate: ${rate.toFixed(2)} ml/s<br>
                        Cathode: 4H⁺ + 4e⁻ → 2H₂↑<br>
                        Anode: 2H₂O → O₂↑ + 4H⁺ + 4e⁻<br>
                        <strong>H₂:O₂ ratio = 2:1 (by volume)</strong>`;
                }
                h2Bubbles = h2Bubbles.filter(b=>b.y>tankY+5);
                o2Bubbles = o2Bubbles.filter(b=>b.y>tankY+5);
                h2Bubbles.forEach(b=>{b.y+=b.vy; ectx.strokeStyle='rgba(13,202,240,0.7)'; ectx.lineWidth=1.5; ectx.beginPath();ectx.arc(b.x,b.y,b.r,0,Math.PI*2);ectx.stroke();});
                o2Bubbles.forEach(b=>{b.y+=b.vy; ectx.strokeStyle='rgba(255,100,100,0.7)'; ectx.lineWidth=1.5; ectx.beginPath();ectx.arc(b.x,b.y,b.r,0,Math.PI*2);ectx.stroke();});
            } else {
                // Still show accumulated bubbles drifting
                h2Bubbles.forEach(b=>{b.y+=b.vy*0.3; ectx.strokeStyle='rgba(13,202,240,0.4)'; ectx.lineWidth=1; ectx.beginPath();ectx.arc(b.x,b.y,b.r,0,Math.PI*2);ectx.stroke();});
                o2Bubbles.forEach(b=>{b.y+=b.vy*0.3; ectx.strokeStyle='rgba(255,100,100,0.4)'; ectx.lineWidth=1; ectx.beginPath();ectx.arc(b.x,b.y,b.r,0,Math.PI*2);ectx.stroke();});
            }
            requestAnimationFrame(drawElectrolysis);
        }
        drawElectrolysis();
    }
});
</script>

<?php include_once '../includes/footer.php'; ?>
