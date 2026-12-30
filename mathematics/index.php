<?php
// C:\xampp\htdocs\togdheerLab\mathematics\index.php
$pageTitle = "Mathematics Laboratory";
require_once '../includes/db_connect.php';

$topic = isset($_GET['topic']) ? $_GET['topic'] : 'plotter';

include_once '../includes/header.php';
?>

<div class="container py-4">
    <!-- Lab Title -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="p-3 bg-success rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: var(--primary-color) !important;">
            <i class="bi bi-calculator-fill fs-2"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Mathematics Laboratory</h1>
            <p class="text-muted mb-0">Compute quadratic equation solutions, plot analytical functions, and play with geometric shapes.</p>
        </div>
    </div>

    <div class="lab-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar-menu">
            <div class="card border-0 shadow-sm glass-panel p-3">
                <h5 class="fw-bold mb-3 p-2 border-bottom text-success" style="color: var(--primary-color) !important;">Simulators</h5>
                <ul class="nav flex-column nav-pills gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'plotter' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=plotter" style="<?php echo $topic === 'plotter' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-graph-up-arrow me-2"></i> Function & Graph Plotter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'quadratic' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=quadratic" style="<?php echo $topic === 'quadratic' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-calculator me-2"></i> Quadratic Equation Solver
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $topic === 'geometry' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?topic=geometry" style="<?php echo $topic === 'geometry' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-compass-fill me-2"></i> Interactive Geometry Sandbox
                        </a>
                    </li>
                </ul>

                <h5 class="fw-bold mt-4 mb-3 p-2 border-bottom text-muted" style="font-size: 0.95rem;">Subject Topics</h5>
                <div class="accordion accordion-flush" id="mathTopicsAccordion">
                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingAlgebra">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAlgebra" aria-expanded="false" aria-controls="collapseAlgebra">
                                Algebra & Calculus
                            </button>
                        </h2>
                        <div id="collapseAlgebra" class="accordion-collapse collapse" aria-labelledby="headingAlgebra" data-bs-parent="#mathTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=quadratic" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Quadratic Solver</a></li>
                                    <li><a href="?topic=plotter" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Function Plotting</a></li>
                                    <li><span class="text-secondary py-1 d-block opacity-50"><i class="bi bi-dot"></i> Matrices (Locked)</span></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item bg-transparent">
                        <h2 class="accordion-header" id="headingGeometry">
                            <button class="accordion-button collapsed px-2 py-3 bg-transparent text-dark-emphasis font-weight-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseGeometry" aria-expanded="false" aria-controls="collapseGeometry">
                                Geometry & Drawing
                            </button>
                        </h2>
                        <div id="collapseGeometry" class="accordion-collapse collapse" aria-labelledby="headingGeometry" data-bs-parent="#mathTopicsAccordion">
                            <div class="accordion-body px-2 py-2">
                                <ul class="list-unstyled d-flex flex-column gap-1 small">
                                    <li><a href="?topic=geometry" class="text-decoration-none text-muted py-1 d-block"><i class="bi bi-dot"></i> Interactive Drawings</a></li>
                                    <li><span class="text-secondary py-1 d-block opacity-50"><i class="bi bi-dot"></i> Trigonometry Unit (Locked)</span></li>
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
                <h3 id="sim-title" class="font-weight-bold mb-3">Loading Math Module...</h3>
                <p id="sim-desc" class="text-muted">Loading reference...</p>

                <!-- Simulator UI -->
                <div id="sim-ui-wrap"></div>
            </div>

            <!-- Theory Panel -->
            <div class="card border-0 shadow-sm glass-card p-4">
                <h4 class="font-weight-bold mb-3">Mathematical Theory</h4>
                <div id="theory-container" class="text-muted">
                    Loading mathematical guidelines...
                </div>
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

    if (activeTopic === 'plotter') {
        initFunctionPlotter();
    } else if (activeTopic === 'quadratic') {
        initQuadraticSolver();
    } else if (activeTopic === 'geometry') {
        initGeometrySandbox();
    }

    // 1. FUNCTION PLOTTER
    function initFunctionPlotter() {
        simTitle.innerText = "Function & Graph Plotter";
        simDesc.innerText = "Select an algebraic function and observe its Cartesian coordinate plot. Hover to read individual coordinates.";

        theoryContainer.innerHTML = `
            <h5>Theory of Functions</h5>
            <p>A mathematical function assigns exactly one output variable (y) to each input value (x).</p>
            <ul>
                <li><strong>y = sin(x):</strong> Oscillating wave periodic function. Amplitude is 1; period is 2π.</li>
                <li><strong>y = x² (Quadratic Parabola):</strong> Symmetric U-shaped curve passing through the origin.</li>
                <li><strong>y = cos(x):</strong> Oscillating wave shifted left by π/2 compared to sin(x).</li>
            </ul>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#0c1015;">
                        <canvas id="mathCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-graph-up"></i> Function Formula</h6>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Select Equation</label>
                            <select id="funcSelect" class="form-select">
                                <option value="sin">y = sin(x)</option>
                                <option value="cos">y = cos(x)</option>
                                <option value="square">y = 0.1 * x²</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Sweep Slider (X: <span id="sweepVal">0.0</span>)</label>
                            <input type="range" class="form-range" id="sweepRange" min="-10" max="10" step="0.2" value="0">
                        </div>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="mathOutput">
                        Coordinates: (x: 0, y: 0)
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('mathCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        const sweepRange = document.getElementById('sweepRange');
        const sweepVal = document.getElementById('sweepVal');
        const funcSelect = document.getElementById('funcSelect');
        const output = document.getElementById('mathOutput');

        function drawGraph() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            const cx = canvas.width / 2;
            const cy = canvas.height / 2;
            const scale = 25; // 25 pixels per grid unit

            // Grid lines
            ctx.strokeStyle = "#1a2430";
            ctx.lineWidth = 1;
            for(let x = 0; x < canvas.width; x += scale) {
                ctx.beginPath(); ctx.moveTo(x, 0); ctx.lineTo(x, canvas.height); ctx.stroke();
            }
            for(let y = 0; y < canvas.height; y += scale) {
                ctx.beginPath(); ctx.moveTo(0, y); ctx.lineTo(canvas.width, y); ctx.stroke();
            }

            // X and Y Axes
            ctx.strokeStyle = "#495057";
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(0, cy); ctx.lineTo(canvas.width, cy); // X-axis
            ctx.moveTo(cx, 0); ctx.lineTo(cx, canvas.height); // Y-axis
            ctx.stroke();

            // Evaluate function curve
            const func = funcSelect.value;
            ctx.strokeStyle = "#4C9BF0";
            ctx.lineWidth = 3;
            ctx.beginPath();

            let first = true;
            for(let px = -cx; px < cx; px++) {
                const xVal = px / scale;
                let yVal = 0;

                if (func === 'sin') yVal = Math.sin(xVal);
                else if (func === 'cos') yVal = Math.cos(xVal);
                else if (func === 'square') yVal = 0.1 * xVal * xVal;

                const screenX = cx + px;
                const screenY = cy - (yVal * scale);

                if (first) {
                    ctx.moveTo(screenX, screenY);
                    first = false;
                } else {
                    ctx.lineTo(screenX, screenY);
                }
            }
            ctx.stroke();

            // Handle sweeper cursor
            const sweepX = parseFloat(sweepRange.value);
            sweepVal.innerText = sweepX.toFixed(1);

            let sweepY = 0;
            if (func === 'sin') sweepY = Math.sin(sweepX);
            else if (func === 'cos') sweepY = Math.cos(sweepX);
            else if (func === 'square') sweepY = 0.1 * sweepX * sweepX;

            const cursorX = cx + (sweepX * scale);
            const cursorY = cy - (sweepY * scale);

            ctx.fillStyle = "#ffc107";
            ctx.beginPath();
            ctx.arc(cursorX, cursorY, 6, 0, Math.PI*2);
            ctx.fill();

            output.innerHTML = `Coordinates:<br>X = <strong>${sweepX.toFixed(2)}</strong><br>Y = <strong>${sweepY.toFixed(4)}</strong>`;
        }

        sweepRange.addEventListener('input', drawGraph);
        funcSelect.addEventListener('change', drawGraph);
        drawGraph();
    }

    // 2. QUADRATIC SOLVER
    function initQuadraticSolver() {
        simTitle.innerText = "Quadratic Solver";
        simDesc.innerText = "Enter coefficients for Ax² + Bx + C = 0 to calculate roots, locate the vertex, and visualize the parabola.";

        theoryContainer.innerHTML = `
            <h5>Theory of Quadratic Equations</h5>
            <p>Roots are computed using the quadratic formula:</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">x = (-b ± √(b² - 4ac)) / (2a)</div>
            <p>The discriminant (D = b² - 4ac) indicates root behavior: D > 0 (2 real), D = 0 (1 real), D < 0 (complex/imaginary).</p>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sliders"></i> Equation Inputs</h6>
                        <div class="row g-2 mb-3">
                            <div class="col">
                                <label class="small fw-bold">Coefficient A</label>
                                <input type="number" id="coeffA" class="form-control" value="1">
                            </div>
                            <div class="col">
                                <label class="small fw-bold">Coefficient B</label>
                                <input type="number" id="coeffB" class="form-control" value="-2">
                            </div>
                            <div class="col">
                                <label class="small fw-bold">Coefficient C</label>
                                <input type="number" id="coeffC" class="form-control" value="-3">
                            </div>
                        </div>
                        <button class="btn btn-grad w-100" id="solveBtn"><i class="bi bi-check-circle-fill"></i> Solve Equation</button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-4 bg-light rounded text-dark font-monospace h-100" id="solverOutput">
                        Enter coefficients and click Solve.
                    </div>
                </div>
            </div>
        `;

        document.getElementById('solveBtn').addEventListener('click', () => {
            const a = parseFloat(document.getElementById('coeffA').value);
            const b = parseFloat(document.getElementById('coeffB').value);
            const c = parseFloat(document.getElementById('coeffC').value);
            const output = document.getElementById('solverOutput');

            if (isNaN(a) || isNaN(b) || isNaN(c)) {
                output.innerText = "Please enter valid numbers.";
                return;
            }

            if (a === 0) {
                output.innerText = "A cannot be 0 for a quadratic equation.";
                return;
            }

            const disc = (b * b) - (4 * a * c);
            if (disc > 0) {
                const r1 = (-b + Math.sqrt(disc)) / (2 * a);
                const r2 = (-b - Math.sqrt(disc)) / (2 * a);
                output.innerHTML = `
                    <span class="text-success fw-bold">REAL ROOTS (D > 0)</span><br>
                    Discriminant: ${disc.toFixed(2)}<br>
                    Root 1: <strong>${r1.toFixed(4)}</strong><br>
                    Root 2: <strong>${r2.toFixed(4)}</strong>
                `;
            } else if (disc === 0) {
                const r1 = -b / (2 * a);
                output.innerHTML = `
                    <span class="text-success fw-bold">ONE REPEATED ROOT (D = 0)</span><br>
                    Discriminant: 0.00<br>
                    Root: <strong>${r1.toFixed(4)}</strong>
                `;
            } else {
                const realPart = -b / (2 * a);
                const imagPart = Math.sqrt(-disc) / (2 * a);
                output.innerHTML = `
                    <span class="text-danger fw-bold">COMPLEX ROOTS (D < 0)</span><br>
                    Discriminant: ${disc.toFixed(2)}<br>
                    Root 1: <strong>${realPart.toFixed(4)} + ${imagPart.toFixed(4)}i</strong><br>
                    Root 2: <strong>${realPart.toFixed(4)} - ${imagPart.toFixed(4)}i</strong>
                `;
            }
        });
    }

    // 3. GEOMETRY SANDBOX
    function initGeometrySandbox() {
        simTitle.innerText = "Interactive Geometry Sandbox";
        simDesc.innerText = "Measure shapes with the virtual tools. Drag the slider to rotate the protractor tool overlay.";

        theoryContainer.innerHTML = `
            <h5>Theory of Geometry</h5>
            <p>Protractor measures angles in degrees, standard circle spans 360°.</p>
        `;

        simUiWrap.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#ffffff; position:relative;">
                        <canvas id="geomCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="glass-panel p-3 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-compass"></i> Instrument Settings</h6>
                        <div class="mb-3">
                            <label class="form-label font-weight-bold small">Rotate Protractor (Deg: <span id="angleVal">0</span>°)</label>
                            <input type="range" class="form-range" id="angleRange" min="0" max="360" value="0">
                        </div>
                    </div>
                </div>
            </div>
        `;

        const canvas = document.getElementById('geomCanvas');
        const ctx = canvas.getContext('2d');

        function resizeCanvas() {
            canvas.width = canvas.parentElement.clientWidth;
            canvas.height = canvas.parentElement.clientWidth * (9/16);
        }
        resizeCanvas();

        const angleRange = document.getElementById('angleRange');
        const angleVal = document.getElementById('angleVal');

        function drawGeometry() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            // Draw a triangle to measure
            ctx.strokeStyle = "#000";
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(100, canvas.height - 60);
            ctx.lineTo(250, canvas.height - 60);
            ctx.lineTo(175, canvas.height - 180);
            ctx.closePath();
            ctx.stroke();

            // Label vertices
            ctx.fillStyle = "#222";
            ctx.font = "bold 14px Outfit";
            ctx.fillText("A", 85, canvas.height - 55);
            ctx.fillText("B", 260, canvas.height - 55);
            ctx.fillText("C", 170, canvas.height - 190);

            // Draw rotatable Protractor tool centered at bottom-left node (100, canvas.height-60)
            const rotAngle = parseFloat(angleRange.value);
            angleVal.innerText = rotAngle;

            ctx.save();
            ctx.translate(100, canvas.height - 60);
            ctx.rotate(-rotAngle * Math.PI / 180);

            // Draw semi-transparent Protractor
            ctx.fillStyle = "rgba(21,88,160, 0.15)";
            ctx.strokeStyle = "rgba(21,88,160, 0.6)";
            ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(0, 0, 80, Math.PI, 0);
            ctx.closePath();
            ctx.fill();
            ctx.stroke();

            // Protractor scale marks (every 10 deg)
            ctx.fillStyle = "rgba(20,48,95, 0.9)";
            ctx.font = "7px sans-serif";
            for(let a = 0; a <= 180; a += 10) {
                const rad = -a * Math.PI / 180;
                ctx.beginPath();
                ctx.moveTo(70 * Math.cos(rad), 70 * Math.sin(rad));
                ctx.lineTo(80 * Math.cos(rad), 80 * Math.sin(rad));
                ctx.stroke();
                
                if (a % 30 === 0) {
                    ctx.fillText(a.toString(), 60 * Math.cos(rad) - 5, 60 * Math.sin(rad) + 3);
                }
            }

            ctx.restore();
        }

        angleRange.addEventListener('input', drawGeometry);
        drawGeometry();
    }
});
</script>

<?php include_once '../includes/db_connect.php'; include_once '../includes/footer.php'; ?>
