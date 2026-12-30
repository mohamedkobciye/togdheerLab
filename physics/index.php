<?php
// C:\xampp\htdocs\togdheerLab\physics\index.php
$pageTitle = "Physics Laboratory";
require_once '../includes/db_connect.php';

$topic = isset($_GET['topic']) ? $_GET['topic'] : 'pendulum';
$validTopics = ['pendulum','electricity','projectile','series','parallel','magnetism','waves','optics','thermodynamics','capacitors','circuit_builder','density_irregular','magnetic_force','electrostatic_force','hookes_law','energy_transformation','charging_friction','current_series_parallel','brownian_motion','electromagnetism','diffusion_liquids','diffusion_gases','cohesion_adhesion','capillary_action','surface_tension','expansion_solids'];
if (!in_array($topic, $validTopics)) $topic = 'pendulum';

include_once '../includes/header.php';
?>

<div class="container py-4">
    <!-- Lab Title -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="p-3 bg-success rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 60px; height: 60px; background-color: var(--primary-color) !important;">
            <i class="bi bi-speedometer2 fs-2"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Physics Laboratory</h1>
            <p class="text-muted mb-0">Interactive mechanics, electricity, circuits, waves, and field simulators.</p>
        </div>
    </div>

    <div class="lab-container">
        <!-- Sidebar Navigation -->
        <div class="sidebar-menu">
            <div class="card border-0 shadow-sm glass-panel p-3">
                <h5 class="fw-bold mb-3 p-2 border-bottom text-success" style="color: var(--primary-color) !important;">Simulators</h5>
                <ul class="nav flex-column nav-pills gap-1">
                    <?php
                    $navCategories = [
                        'Form 1 Experiments' => [
                            ['density_irregular',       'bi-box-seam',            '1. Density of Irregular Body'],
                            ['magnetic_force',          'bi-magnet',              '2. Demonstrating Magnetic Force'],
                            ['electrostatic_force',     'bi-lightning-charge',   '3. Demonstrating Electrostatic Force'],
                            ['hookes_law',              'bi-arrows-expand',       "4. Investigating Hooke's Law"],
                            ['energy_transformation',   'bi-gear-wide-connected', '5. Energy Transformation'],
                            ['charging_friction',       'bi-lightning-fill',      '6. Charging by Friction'],
                            ['current_series_parallel', 'bi-diagram-3-fill',      '7. Current in Series & Parallel'],
                        ],
                        'Form 2 Experiments' => [
                            ['brownian_motion',   'bi-eye',            '1. Brownian Motion'],
                            ['electromagnetism',  'bi-magnet-fill',    '2. Electromagnetism'],
                            ['diffusion_liquids', 'bi-droplet-half',   '3. Diffusion in Liquids'],
                            ['diffusion_gases',   'bi-wind',           '4. Diffusion in Gases'],
                            ['cohesion_adhesion', 'bi-droplet',        '5. Cohesion & Adhesion'],
                            ['capillary_action',  'bi-align-center',   '6. Capillary Action'],
                            ['surface_tension',   'bi-water',          '7. Surface Tension'],
                            ['expansion_solids',  'bi-arrows-angle-expand', '8. Expansion of Solids'],
                        ],
                        'Mechanics' => [
                            ['pendulum',   'bi-clock-history',       'Simple Pendulum'],
                            ['projectile', 'bi-cursor-fill',         'Projectile Motion'],
                        ],
                        'Electricity & Circuits' => [
                            ['electricity',      'bi-cpu',                 "Ohm's Law Circuit"],
                            ['circuit_builder',  'bi-lightning-charge-fill','Circuit Builder'],
                            ['series',           'bi-layout-sidebar-inset','Series Circuits'],
                            ['parallel',         'bi-diagram-3-fill',      'Parallel Circuits'],
                            ['capacitors',       'bi-battery-charging',    'Capacitors (DC/AC)'],
                        ],
                        'Magnetism & Waves' => [
                            ['magnetism',  'bi-magnet-fill',         'Magnetism Fields'],
                            ['waves',      'bi-soundwave',           'Sound & Light Waves'],
                            ['optics',     'bi-eye',                 'Lens & Optics'],
                        ],
                        'Thermodynamics' => [
                            ['thermodynamics','bi-thermometer-half', 'Heat & Thermodynamics'],
                        ]
                    ];
                    
                    foreach ($navCategories as $categoryName => $items):
                    ?>
                    <li class="nav-item mt-2 mb-1">
                        <span class="text-muted small fw-bold text-uppercase px-2"><?php echo $categoryName; ?></span>
                    </li>
                    <?php
                        foreach ($items as $item):
                            $active = $topic === $item[0];
                    ?>
                    <li class="nav-item">
                        <a class="nav-link text-start py-2 <?php echo $active ? 'active' : 'text-dark-emphasis'; ?>"
                           href="?topic=<?php echo $item[0]; ?>"
                           style="<?php echo $active ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi <?php echo $item[1]; ?> me-2"></i><?php echo $item[2]; ?>
                        </a>
                    </li>
                    <?php 
                        endforeach; 
                    endforeach; 
                    ?>
                </ul>
            </div>
        </div>

        <!-- Simulator Main Container -->
        <div class="main-simulation">
            <div class="card border-0 shadow-sm glass-card p-4 mb-4">
                <h3 id="sim-title" class="font-weight-bold mb-3">Loading Simulator...</h3>
                <p id="sim-desc" class="text-muted"></p>

                <!-- Canvas Wrap -->
                <div class="simulation-canvas-card border border-light-subtle" id="canvas-wrap">
                    <canvas id="physicsCanvas"></canvas>
                </div>

                <!-- Simulation Controls -->
                <div class="simulation-controls glass-panel border border-light-subtle mt-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-sliders me-2"></i>Control Board</h5>
                    <div id="controls-container" class="row g-3"></div>
                </div>
            </div>

            <!-- Theory Panel -->
            <div class="card border-0 shadow-sm glass-card p-4">
                <h4 class="font-weight-bold mb-3">Theoretical Background</h4>
                <div id="theory-container" class="text-muted">Loading reference...</div>
            </div>
        </div>
    </div>
</div>

<script src="/togdheerLab/assets/vendor/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const canvas = document.getElementById('physicsCanvas');
    const ctx = canvas.getContext('2d');
    const simTitle = document.getElementById('sim-title');
    const simDesc = document.getElementById('sim-desc');
    const controlsContainer = document.getElementById('controls-container');
    const theoryContainer = document.getElementById('theory-container');

    function resizeCanvas() {
        const wrap = document.getElementById('canvas-wrap');
        canvas.width = wrap.clientWidth;
        canvas.height = Math.max(320, wrap.clientWidth * (9/16));
    }
    resizeCanvas();
    window.addEventListener('resize', () => { resizeCanvas(); });

    const activeTopic = '<?php echo $topic; ?>';
    let animationId = null;

    function stopAnimation() {
        if (animationId) { cancelAnimationFrame(animationId); animationId = null; }
    }

    const dispatchers = {
        density_irregular:       initDensityIrregularSimulator,
        magnetic_force:          initMagneticForceSimulator,
        electrostatic_force:     initElectrostaticForceSimulator,
        hookes_law:              initHookesLawSimulator,
        energy_transformation:   initEnergyTransformationSimulator,
        charging_friction:       initChargingFrictionSimulator,
        current_series_parallel: initCurrentSeriesParallelSimulator,
        brownian_motion:         initBrownianMotionSimulator,
        electromagnetism:        initElectromagnetismSimulator,
        diffusion_liquids:       initDiffusionLiquidsSimulator,
        diffusion_gases:         initDiffusionGasesSimulator,
        cohesion_adhesion:       initCohesionAdhesionSimulator,
        capillary_action:        initCapillaryActionSimulator,
        surface_tension:         initSurfaceTensionSimulator,
        expansion_solids:        initExpansionSolidsSimulator,
        pendulum:        initPendulumSimulator,
        electricity:     initElectricitySimulator,
        projectile:      initProjectileSimulator,
        series:          initSeriesCircuits,
        parallel:        initParallelCircuits,
        capacitors:      initCapacitorSimulator,
        magnetism:       initMagnetismSimulator,
        waves:           initWavesSimulator,
        optics:          initOpticsSimulator,
        thermodynamics:  initThermodynamicsSimulator,
        circuit_builder: initCircuitBuilder,
    };
    if (dispatchers[activeTopic]) {
        dispatchers[activeTopic]();
    } else {
        // Fallback: unknown topic → show pendulum
        initPendulumSimulator();
    }

    /* =========================================================
       1. SIMPLE PENDULUM
    ========================================================= */
    function initPendulumSimulator() {
        simTitle.innerText = "Simple Pendulum Simulator";
        simDesc.innerText = "Observe harmonic motion. Adjust length, gravity, and damping to see the effect on period and energy.";
        theoryContainer.innerHTML = `
            <h5>Theory &amp; Equations</h5>
            <p>A simple pendulum exhibits <strong>Simple Harmonic Motion (SHM)</strong>. Time period depends only on string length.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">T = 2π √(L / g)</div>
            <ul>
                <li><strong>L:</strong> String length (m)</li>
                <li><strong>g:</strong> Gravitational acceleration (m/s²)</li>
                <li><strong>Mass</strong> does NOT affect period.</li>
                <li><strong>KE</strong> maximum at lowest point; <strong>PE</strong> maximum at extremes.</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Length (L: <span id="lenVal">150</span> px)</label>
                <input type="range" class="form-range" id="lenRange" min="60" max="250" value="150"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Gravity (g: <span id="gravVal">9.8</span> m/s²)</label>
                <input type="range" class="form-range" id="gravRange" min="1" max="25" step="0.5" value="9.8"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Damping</label>
                <input type="range" class="form-range" id="dampingRange" min="0" max="0.05" step="0.001" value="0.005"></div>
            <div class="col-12 d-flex justify-content-end mt-2">
                <button class="btn btn-grad" id="resetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button></div>`;

        let L=150, g=9.8/100, damping=0.005, angle=Math.PI/4, av=0, aa=0;
        document.getElementById('lenRange').oninput = e => { L=+e.target.value; document.getElementById('lenVal').innerText=L; };
        document.getElementById('gravRange').oninput = e => { g=+e.target.value/100; document.getElementById('gravVal').innerText=e.target.value; };
        document.getElementById('dampingRange').oninput = e => damping=+e.target.value;
        document.getElementById('resetBtn').onclick = () => { angle=Math.PI/4; av=0; };

        function animate() {
            aa = (-g/(L/100)) * Math.sin(angle);
            av += aa; av *= (1-damping); angle += av;
            const ox = canvas.width/2, oy = 55;
            const bx = ox + L*Math.sin(angle), by = oy + L*Math.cos(angle);
            ctx.clearRect(0,0,canvas.width,canvas.height);
            // Ceiling
            ctx.strokeStyle="#495057"; ctx.lineWidth=6;
            ctx.beginPath(); ctx.moveTo(ox-50,oy); ctx.lineTo(ox+50,oy); ctx.stroke();
            // String
            ctx.strokeStyle="#1558A0"; ctx.lineWidth=3;
            ctx.beginPath(); ctx.moveTo(ox,oy); ctx.lineTo(bx,by); ctx.stroke();
            // Bob
            const grad = ctx.createRadialGradient(bx-6,by-6,3,bx,by,20);
            grad.addColorStop(0,'#7db8f5'); grad.addColorStop(1,'#14305F');
            ctx.fillStyle=grad; ctx.beginPath(); ctx.arc(bx,by,20,0,Math.PI*2); ctx.fill();
            ctx.strokeStyle="#fff"; ctx.lineWidth=2; ctx.stroke();
            // Energy bar
            const pe = Math.abs(L*(1-Math.cos(angle)))*g*60;
            const ke = 0.5*(av*L)*(av*L)*0.08;
            ctx.fillStyle="rgba(0,0,0,0.55)"; ctx.fillRect(18,18,200,90);
            ctx.fillStyle="#ccc"; ctx.font="11px Outfit";
            ctx.fillText("PE (Potential)", 28,36); ctx.fillText("KE (Kinetic)", 28,68);
            ctx.fillStyle="#ffc107"; ctx.fillRect(28,42,Math.min(pe*8,170),10);
            ctx.fillStyle="#0d6efd"; ctx.fillRect(28,74,Math.min(ke*8,170),10);
            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       2. OHM'S LAW ELECTRICITY
    ========================================================= */
    function initElectricitySimulator() {
        simTitle.innerText = "Ohm's Law Simulator";
        simDesc.innerText = "Adjust voltage and resistance. Watch electron flow speed change and read instantaneous current.";
        theoryContainer.innerHTML = `
            <h5>Theory &amp; Equations</h5>
            <p>Ohm's Law: current is directly proportional to potential difference and inversely proportional to resistance.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">V = I × R &nbsp;|&nbsp; I = V / R &nbsp;|&nbsp; P = V × I</div>
            <ul>
                <li><strong>V</strong> = Voltage (Volts, V)</li>
                <li><strong>I</strong> = Current (Amperes, A)</li>
                <li><strong>R</strong> = Resistance (Ohms, Ω)</li>
                <li><strong>P</strong> = Power dissipated (Watts, W)</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-5"><label class="form-label fw-bold">Voltage (V: <span id="voltVal">9</span> V)</label>
                <input type="range" class="form-range" id="voltRange" min="1" max="24" value="9" step="0.5"></div>
            <div class="col-md-5"><label class="form-label fw-bold">Resistance (R: <span id="resVal">100</span> Ω)</label>
                <input type="range" class="form-range" id="resRange" min="10" max="500" value="100" step="5"></div>
            <div class="col-md-2 d-flex flex-column align-items-center justify-content-end">
                <span class="small text-muted">I (Amps)</span>
                <h4 class="fw-bold text-success mb-0" id="currentVal">0.090</h4></div>`;

        let V=9, R=100, electronOffset=0;
        document.getElementById('voltRange').oninput = e => { V=+e.target.value; document.getElementById('voltVal').innerText=V; document.getElementById('currentVal').innerText=(V/R).toFixed(3); };
        document.getElementById('resRange').oninput = e => { R=+e.target.value; document.getElementById('resVal').innerText=R; document.getElementById('currentVal').innerText=(V/R).toFixed(3); };

        function animate() {
            const I = V/R;
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#1a1a1a"; ctx.fillRect(0,0,canvas.width,canvas.height);
            const cW=canvas.width-200, cH=canvas.height-100;
            ctx.strokeStyle="#3a4048"; ctx.lineWidth=4; ctx.strokeRect(100,50,cW,cH);
            // Battery
            const srcY=canvas.height/2;
            [[0,12],[5,8],[10,12]].forEach(([dy,w])=>{
                ctx.strokeStyle=dy===5?"#aaa":"#dc3545"; ctx.lineWidth=dy===5?2:4;
                ctx.beginPath(); ctx.moveTo(100-w,srcY-15+dy*2); ctx.lineTo(100+w,srcY-15+dy*2); ctx.stroke();
            });
            ctx.fillStyle="#fff"; ctx.font="bold 14px Outfit"; ctx.fillText(`${V.toFixed(1)} V`,22,srcY+5);
            // Resistor zig-zag
            const rx=100+cW, ry=srcY-35;
            ctx.strokeStyle="#ffc107"; ctx.lineWidth=4;
            ctx.beginPath(); ctx.moveTo(rx,ry);
            for(let i=0;i<7;i++) ctx.lineTo(rx+(i%2===0?15:-15),ry+10*(i+1));
            ctx.lineTo(rx,ry+80); ctx.stroke();
            ctx.fillStyle="#ffc107"; ctx.fillText(`${R} Ω`,rx+20,srcY+5);
            // Ammeter circle
            ctx.strokeStyle="#0dcaf0"; ctx.lineWidth=3;
            ctx.beginPath(); ctx.arc(100+cW/2,50+cH,18,0,Math.PI*2); ctx.stroke();
            ctx.fillStyle="#0dcaf0"; ctx.font="bold 11px Outfit";
            ctx.fillText("A",100+cW/2-5,50+cH+5);
            // Flowing electrons
            const perimeter=2*(cW+cH);
            electronOffset=(electronOffset+I*60)%perimeter;
            const nElec=Math.min(20,Math.ceil(I*80)+5);
            for(let i=0;i<nElec;i++){
                const pos=(electronOffset+(i*perimeter/nElec))%perimeter;
                let ex,ey;
                if(pos<cW){ex=100+pos;ey=50;}
                else if(pos<cW+cH){ex=100+cW;ey=50+(pos-cW);}
                else if(pos<2*cW+cH){ex=100+cW-(pos-(cW+cH));ey=50+cH;}
                else{ex=100;ey=50+cH-(pos-(2*cW+cH));}
                const g2=ctx.createRadialGradient(ex,ey,0,ex,ey,7);
                g2.addColorStop(0,'rgba(13,202,240,0.9)'); g2.addColorStop(1,'rgba(13,202,240,0)');
                ctx.fillStyle=g2; ctx.beginPath(); ctx.arc(ex,ey,7,0,Math.PI*2); ctx.fill();
            }
            ctx.fillStyle="rgba(13,202,240,0.85)"; ctx.font="bold 13px Outfit";
            ctx.fillText(`I = ${I.toFixed(3)} A   P = ${(V*I).toFixed(2)} W`,canvas.width/2-100,srcY+30);
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       3. PROJECTILE MOTION
    ========================================================= */
    function initProjectileSimulator() {
        simTitle.innerText = "Projectile Motion Simulator";
        simDesc.innerText = "Launch a projectile at different angles and velocities. Study the parabolic trajectory and measure range.";
        theoryContainer.innerHTML = `
            <h5>Theory &amp; Equations</h5>
            <p>A projectile has two independent components: constant horizontal velocity and downward acceleration due to gravity.</p>
            <ul>
                <li><strong>Range R = (u² sin2θ) / g</strong></li>
                <li><strong>Max Height H = (u² sin²θ) / 2g</strong></li>
                <li><strong>Time of Flight T = (2u sinθ) / g</strong></li>
                <li>Maximum range is achieved at <strong>θ = 45°</strong></li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-3"><label class="form-label fw-bold">Angle (θ: <span id="angleVal">45</span>°)</label>
                <input type="range" class="form-range" id="angleRange" min="5" max="85" value="45"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Speed (u: <span id="speedVal">60</span> m/s)</label>
                <input type="range" class="form-range" id="speedRange" min="20" max="100" value="60"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Gravity (<span id="projGravVal">9.8</span> m/s²)</label>
                <input type="range" class="form-range" id="projGravRange" min="2" max="25" step="0.5" value="9.8"></div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-grad w-100" id="launchBtn"><i class="bi bi-rocket-takeoff-fill me-1"></i>Launch!</button></div>`;

        let angle=45, u=60, g=9.8, projX=50, projY, vx=0, vy=0, isFlying=false, path=[];
        document.getElementById('angleRange').oninput=e=>{angle=+e.target.value;document.getElementById('angleVal').innerText=angle;};
        document.getElementById('speedRange').oninput=e=>{u=+e.target.value;document.getElementById('speedVal').innerText=u;};
        document.getElementById('projGravRange').oninput=e=>{g=+e.target.value;document.getElementById('projGravVal').innerText=g;};
        document.getElementById('launchBtn').onclick=()=>{
            projX=55; projY=canvas.height-50;
            const rad=angle*Math.PI/180;
            vx=u*Math.cos(rad)*0.15; vy=-u*Math.sin(rad)*0.15;
            path=[]; isFlying=true;
        };

        function animate() {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            // Sky gradient
            const sky=ctx.createLinearGradient(0,0,0,canvas.height-50);
            sky.addColorStop(0,'#0c1b33'); sky.addColorStop(1,'#1a3a5c');
            ctx.fillStyle=sky; ctx.fillRect(0,0,canvas.width,canvas.height-50);
            // Ground
            ctx.fillStyle="#0A8A3A"; ctx.fillRect(0,canvas.height-50,canvas.width,50);
            // Grid dots
            ctx.fillStyle="rgba(255,255,255,0.06)";
            for(let x=0;x<canvas.width;x+=40) for(let y=0;y<canvas.height-50;y+=40){ctx.beginPath();ctx.arc(x,y,1.5,0,Math.PI*2);ctx.fill();}
            // Cannon base
            ctx.fillStyle="#555"; ctx.beginPath(); ctx.arc(55,canvas.height-50,18,Math.PI,0); ctx.fill();
            const rad=angle*Math.PI/180;
            ctx.strokeStyle="#777"; ctx.lineWidth=10; ctx.lineCap="round";
            ctx.beginPath(); ctx.moveTo(55,canvas.height-50); ctx.lineTo(55+40*Math.cos(rad),canvas.height-50-40*Math.sin(rad)); ctx.stroke();
            // Trajectory path
            if(path.length>1){
                ctx.strokeStyle="rgba(255,200,0,0.5)"; ctx.lineWidth=2; ctx.setLineDash([4,4]);
                ctx.beginPath(); ctx.moveTo(path[0].x,path[0].y);
                path.forEach(p=>ctx.lineTo(p.x,p.y)); ctx.stroke(); ctx.setLineDash([]);
            }
            if(isFlying){
                projX+=vx; projY+=vy; vy+=g*0.1*0.15;
                path.push({x:projX,y:projY});
                if(projY>=canvas.height-50){projY=canvas.height-50;isFlying=false;}
            }
            // Ball
            const bg=ctx.createRadialGradient(projX-3,projY-3,2,projX,projY,10);
            bg.addColorStop(0,'#ffe066'); bg.addColorStop(1,'#ff6600');
            ctx.fillStyle=bg; ctx.beginPath(); ctx.arc(projX,projY,10,0,Math.PI*2); ctx.fill();
            // Stats
            if(path.length>1){
                const range=(projX-55).toFixed(0);
                ctx.fillStyle="rgba(0,0,0,0.6)"; ctx.fillRect(canvas.width-175,12,165,35);
                ctx.fillStyle="#fff"; ctx.font="12px Outfit";
                ctx.fillText(`Range: ${range}px | θ=${angle}°`,canvas.width-168,34);
            }
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       4 & 5. CIRCUITS (SERIES & PARALLEL)
    ========================================================= */
    function initSeriesCircuits() { initCircuitsSimulator('series'); }
    function initParallelCircuits() { initCircuitsSimulator('parallel'); }

    function initCircuitsSimulator(initialMode = 'series') {
        simTitle.innerText = "Circuits Simulator (Series & Parallel)";
        simDesc.innerText = "Build circuits with up to 4 resistors. Toggle between Series and Parallel modes to observe voltage drops, current division, and equivalent resistance.";
        theoryContainer.innerHTML = `
            <h5>Circuit Laws</h5>
            <p><strong>Series:</strong> Current is constant. Voltage divides. R<sub>eq</sub> = R₁ + R₂ + ...</p>
            <p><strong>Parallel:</strong> Voltage is constant. Current divides. 1/R<sub>eq</sub> = 1/R₁ + 1/R₂ + ...</p>
            <ul>
                <li>Conventional current flows from Positive (+) to Negative (-).</li>
                <li>Power dissipated P = V × I.</li>
            </ul>`;

        controlsContainer.innerHTML = `
            <div class="col-12 mb-2 d-flex justify-content-between align-items-center">
                <div class="btn-group">
                    <button class="btn btn-sm ${initialMode==='series'?'btn-grad active':'btn-outline-custom'}" id="modeSeriesBtn">Series Circuit</button>
                    <button class="btn btn-sm ${initialMode==='parallel'?'btn-grad active':'btn-outline-custom'}" id="modeParallelBtn">Parallel Circuit</button>
                </div>
                <div class="btn-group">
                    <button class="btn btn-sm btn-outline-success" id="addResBtn"><i class="bi bi-plus-circle me-1"></i>Add Resistor</button>
                    <button class="btn btn-sm btn-outline-danger" id="remResBtn"><i class="bi bi-dash-circle me-1"></i>Remove</button>
                </div>
            </div>
            <div class="col-md-12 row g-2" id="resistorsControls"></div>
            <div class="col-12 mt-3 p-2 rounded" style="background:rgba(21,88,160,0.15); border:1px solid var(--primary-color);">
                <div class="row text-center">
                    <div class="col-4"><span class="small text-muted d-block">Total Resistance</span><span id="cRt" class="fw-bold text-success fs-5">0 Ω</span></div>
                    <div class="col-4"><span class="small text-muted d-block">Total Current</span><span id="cIt" class="fw-bold text-success fs-5">0 A</span></div>
                    <div class="col-4"><span class="small text-muted d-block">Total Power</span><span id="cPt" class="fw-bold text-success fs-5">0 W</span></div>
                </div>
            </div>`;

        let mode = initialMode;
        let sV = 12;
        let R = [100, 200, 150]; // Up to 4 resistors

        function renderControls() {
            let html = `
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Source (V: <span id="svVal">${sV}</span>V)</label>
                    <input type="range" class="form-range" id="svRange" min="1" max="30" value="${sV}" step="0.5">
                </div>`;
            for(let i=0; i<R.length; i++){
                html += `
                <div class="col">
                    <label class="form-label fw-bold small">R${i+1} (<span id="r${i}Val">${R[i]}</span>Ω)</label>
                    <input type="range" class="form-range" id="r${i}Range" min="10" max="500" value="${R[i]}" step="10">
                </div>`;
            }
            document.getElementById('resistorsControls').innerHTML = html;

            document.getElementById('svRange').oninput = e => { sV = +e.target.value; document.getElementById('svVal').innerText = sV; updateSim(); };
            for(let i=0; i<R.length; i++){
                document.getElementById(`r${i}Range`).oninput = e => { R[i] = +e.target.value; document.getElementById(`r${i}Val`).innerText = R[i]; updateSim(); };
            }
            updateSim();
        }

        function updateSim() {
            let Rt = 0, It = 0;
            if (mode === 'series') {
                Rt = R.reduce((a,b)=>a+b, 0);
                It = sV / Rt;
            } else {
                let invRt = R.reduce((a,b)=>a+(1/b), 0);
                Rt = 1 / invRt;
                It = sV / Rt;
            }
            document.getElementById('cRt').innerText = Rt.toFixed(2) + ' Ω';
            document.getElementById('cIt').innerText = It.toFixed(4) + ' A';
            document.getElementById('cPt').innerText = (sV * It).toFixed(3) + ' W';
        }

        renderControls();

        document.getElementById('modeSeriesBtn').onclick = () => { mode = 'series'; document.getElementById('modeSeriesBtn').className='btn btn-sm btn-grad active'; document.getElementById('modeParallelBtn').className='btn btn-sm btn-outline-custom'; updateSim(); };
        document.getElementById('modeParallelBtn').onclick = () => { mode = 'parallel'; document.getElementById('modeParallelBtn').className='btn btn-sm btn-grad active'; document.getElementById('modeSeriesBtn').className='btn btn-sm btn-outline-custom'; updateSim(); };
        document.getElementById('addResBtn').onclick = () => { if(R.length < 4) { R.push(100); renderControls(); attachModeButtons(); } };
        document.getElementById('remResBtn').onclick = () => { if(R.length > 1) { R.pop(); renderControls(); attachModeButtons(); } };

        function attachModeButtons() {
            document.getElementById('modeSeriesBtn').onclick = () => { mode='series'; document.getElementById('modeSeriesBtn').className='btn btn-sm btn-grad active'; document.getElementById('modeParallelBtn').className='btn btn-sm btn-outline-custom'; updateSim(); };
            document.getElementById('modeParallelBtn').onclick = () => { mode='parallel'; document.getElementById('modeParallelBtn').className='btn btn-sm btn-grad active'; document.getElementById('modeSeriesBtn').className='btn btn-sm btn-outline-custom'; updateSim(); };
            document.getElementById('addResBtn').onclick = () => { if(R.length < 4){ R.push(100); renderControls(); attachModeButtons(); } };
            document.getElementById('remResBtn').onclick = () => { if(R.length > 1){ R.pop(); renderControls(); attachModeButtons(); } };
        }

        let eOffset = 0;
        let pOff = [0,0,0,0];

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#0d1117"; ctx.fillRect(0,0,canvas.width,canvas.height);

            const W = canvas.width, H = canvas.height;
            const colors = ["#ffc107", "#0dcaf0", "#ff6b6b", "#a020f0"];
            
            let Rt = 0, It = 0;
            if(mode === 'series'){
                Rt = R.reduce((a,b)=>a+b, 0);
                It = sV / Rt;
                
                const mx=W/2, my=H/2;
                const pw=W*0.75, ph=H*0.5;
                const x0=mx-pw/2, y0=my-ph/2;
                
                ctx.strokeStyle="#3a4a5a"; ctx.lineWidth=4; ctx.strokeRect(x0,y0,pw,ph);
                
                // Battery
                const bx=x0, by=my;
                [[0,'#dc3545',16], [8,'#888',10], [16,'#3a8aff',16], [24,'#888',10]].forEach(([dy,c,w])=>{
                    ctx.strokeStyle=c; ctx.lineWidth=4; ctx.beginPath(); ctx.moveTo(bx-w/2,by-15+dy); ctx.lineTo(bx+w/2,by-15+dy); ctx.stroke();
                });
                ctx.fillStyle="#fff"; ctx.font="bold 13px Outfit"; ctx.fillText(`${sV}V`, x0-35, my+35);
                ctx.fillStyle="#dc3545"; ctx.fillText("+", x0-25, my-20);
                
                // Resistors
                R.forEach((res, i)=>{
                    const spacing = pw / (R.length + 1);
                    const rx = x0 + spacing * (i+1);
                    ctx.fillStyle = colors[i]+"33"; ctx.fillRect(rx-20, y0-12, 40, 24);
                    ctx.strokeStyle = colors[i]; ctx.lineWidth=2; ctx.strokeRect(rx-20, y0-12, 40, 24);
                    
                    ctx.beginPath(); ctx.moveTo(rx-15, y0);
                    for(let z=0;z<4;z++) ctx.lineTo(rx-15+7.5*(z+1),(z%2===0?y0+6:y0-6));
                    ctx.lineTo(rx+15, y0); ctx.stroke();
                    
                    const vDrop = (It * res).toFixed(2);
                    ctx.fillStyle = colors[i]; ctx.font="bold 11px Outfit"; ctx.fillText(`R${i+1}=${res}Ω`, rx-20, y0+30);
                    ctx.fillStyle = "rgba(255,255,255,0.7)"; ctx.fillText(`${vDrop}V`, rx-10, y0+45);
                });
                
                // Ammeter
                ctx.strokeStyle="#0dcaf0"; ctx.lineWidth=3; ctx.beginPath(); ctx.arc(mx, y0+ph, 16, 0, Math.PI*2); ctx.stroke();
                ctx.fillStyle="#0dcaf0"; ctx.font="bold 12px Outfit"; ctx.fillText("A", mx-5, y0+ph+4);
                
                // Electrons (Conventional Current - Positive to Negative)
                const perimeter=2*(pw+ph);
                eOffset = (eOffset + It*80) % perimeter;
                const nE = Math.min(25, 10 + Math.ceil(It*40));
                for(let i=0; i<nE; i++){
                    let pos = (eOffset + i*perimeter/nE) % perimeter;
                    let ex, ey;
                    if(pos < ph/2) { ex=x0; ey=my-pos; } // Up left edge
                    else if(pos < ph/2+pw) { ex=x0+(pos-ph/2); ey=y0; } // Right top edge
                    else if(pos < ph/2+pw+ph) { ex=x0+pw; ey=y0+(pos-(ph/2+pw)); } // Down right edge
                    else if(pos < ph/2+2*pw+ph) { ex=x0+pw-(pos-(ph/2+pw+ph)); ey=y0+ph; } // Left bottom edge
                    else { ex=x0; ey=y0+ph-(pos-(ph/2+2*pw+ph)); } // Up left edge to battery
                    
                    const grd=ctx.createRadialGradient(ex,ey,0,ex,ey,5);
                    grd.addColorStop(0,'rgba(255,200,0,0.9)'); grd.addColorStop(1,'transparent');
                    ctx.fillStyle=grd; ctx.beginPath(); ctx.arc(ex,ey,5,0,Math.PI*2); ctx.fill();
                }
                
            } else {
                // Parallel
                let invRt = R.reduce((a,b)=>a+(1/b), 0);
                Rt = 1 / invRt;
                It = sV / Rt;
                
                const busX1=W*0.2, busX2=W*0.8;
                const topY=H*0.15, botY=H*0.9;
                
                ctx.strokeStyle="#dc3545"; ctx.lineWidth=4; ctx.beginPath(); ctx.moveTo(busX1,topY); ctx.lineTo(busX1,botY); ctx.stroke();
                ctx.strokeStyle="#3a8aff"; ctx.lineWidth=4; ctx.beginPath(); ctx.moveTo(busX2,topY); ctx.lineTo(busX2,botY); ctx.stroke();
                
                const bCx = (busX1+busX2)/2;
                ctx.strokeStyle="#aaa"; ctx.lineWidth=3; ctx.beginPath(); ctx.moveTo(busX1,topY); ctx.lineTo(bCx-20,topY); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(bCx+20,topY); ctx.lineTo(busX2,topY); ctx.stroke();
                
                [[0,'#dc3545',16], [8,'#888',10], [16,'#3a8aff',16], [24,'#888',10]].forEach(([dx,c,h])=>{
                    ctx.strokeStyle=c; ctx.lineWidth=4; ctx.beginPath(); ctx.moveTo(bCx-dx/2-4,topY-h/2); ctx.lineTo(bCx-dx/2-4,topY+h/2); ctx.stroke();
                });
                ctx.fillStyle="#fff"; ctx.font="bold 13px Outfit"; ctx.fillText(`${sV}V`, bCx-10, topY-15);
                ctx.fillStyle="#dc3545"; ctx.fillText("+", busX1-15, topY+5);
                ctx.fillStyle="#3a8aff"; ctx.fillText("-", busX2+10, topY+5);
                
                R.forEach((res, i)=>{
                    const branchI = sV / res;
                    const spacing = (botY - topY) / (R.length + 1);
                    const by = topY + spacing * (i+1);
                    
                    ctx.strokeStyle="#3a4a5a"; ctx.lineWidth=3;
                    ctx.beginPath(); ctx.moveTo(busX1, by); ctx.lineTo(busX2, by); ctx.stroke();
                    
                    const rx = bCx;
                    ctx.fillStyle=colors[i]+"33"; ctx.fillRect(rx-25, by-12, 50, 24);
                    ctx.strokeStyle=colors[i]; ctx.lineWidth=2; ctx.strokeRect(rx-25, by-12, 50, 24);
                    
                    ctx.beginPath(); ctx.moveTo(rx-20, by);
                    for(let z=0;z<5;z++) ctx.lineTo(rx-20+8*(z+1),(z%2===0?by+6:by-6));
                    ctx.lineTo(rx+20, by); ctx.stroke();
                    
                    ctx.fillStyle=colors[i]; ctx.font="bold 11px Outfit"; 
                    ctx.fillText(`R${i+1}=${res}Ω`, rx-25, by-18);
                    ctx.fillStyle="rgba(255,255,255,0.7)"; ctx.fillText(`I=${branchI.toFixed(3)}A`, rx+30, by-18);
                    
                    // Conventional current (Left to Right)
                    const bLen = busX2 - busX1;
                    pOff[i] = (pOff[i] + branchI*80) % bLen;
                    for(let e=0; e<5; e++){
                        const px = busX1 + (pOff[i] + e*bLen/5) % bLen;
                        const grd=ctx.createRadialGradient(px,by,0,px,by,4);
                        grd.addColorStop(0,'rgba(255,200,0,0.9)'); grd.addColorStop(1,'transparent');
                        ctx.fillStyle=grd; ctx.beginPath(); ctx.arc(px,by,4,0,Math.PI*2); ctx.fill();
                    }
                });
            }
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       X. CAPACITORS (DC/AC, Series/Parallel)
    ========================================================= */
    function initCapacitorSimulator() {
        simTitle.innerText = "Capacitors in DC & AC";
        simDesc.innerText = "Explore capacitors in series and parallel. Switch between DC (charging) and AC (reactance) sources.";
        theoryContainer.innerHTML = `
            <h5>Theory &amp; Equations</h5>
            <p>Capacitors store energy in an electric field. Their behavior depends on the source type and configuration.</p>
            <ul>
                <li><strong>Capacitance (C):</strong> Measure of charge storage (Farads, F).</li>
                <li><strong>DC Source:</strong> Capacitor charges to source voltage, then blocks current.</li>
                <li><strong>AC Source:</strong> Capacitor continuously charges and discharges. It offers Capacitive Reactance (X<sub>C</sub> = 1 / 2πfC).</li>
                <li><strong>Series:</strong> 1/C<sub>T</sub> = 1/C<sub>1</sub> + 1/C<sub>2</sub></li>
                <li><strong>Parallel:</strong> C<sub>T</sub> = C<sub>1</sub> + C<sub>2</sub></li>
            </ul>`;
        
        controlsContainer.innerHTML = `
            <div class="col-md-3"><label class="form-label fw-bold">Source (<span id="srcVal">DC 12V</span>)</label>
                <input type="range" class="form-range" id="srcVolts" min="1" max="24" value="12">
                <div class="btn-group w-100 mt-1">
                    <button class="btn btn-sm btn-grad active" id="dcBtn">DC</button>
                    <button class="btn btn-sm btn-outline-custom" id="acBtn">AC</button>
                </div>
            </div>
            <div class="col-md-3"><label class="form-label fw-bold">AC Freq (f: <span id="freqVal">0</span> Hz)</label>
                <input type="range" class="form-range" id="acFreq" min="10" max="100" value="50" disabled>
                <div class="btn-group w-100 mt-1">
                    <button class="btn btn-sm btn-grad active" id="seriesBtn">Series</button>
                    <button class="btn btn-sm btn-outline-custom" id="parallelBtn">Parallel</button>
                </div>
            </div>
            <div class="col-md-3"><label class="form-label fw-bold">C₁ (<span id="c1Val">100</span> µF)</label>
                <input type="range" class="form-range" id="c1Range" min="10" max="500" value="100" step="10"></div>
            <div class="col-md-3"><label class="form-label fw-bold">C₂ (<span id="c2Val">100</span> µF)</label>
                <input type="range" class="form-range" id="c2Range" min="10" max="500" value="100" step="10"></div>
            <div class="col-12 mt-2 d-flex justify-content-end">
                <div class="p-2 rounded w-100 text-end" style="background:rgba(21,88,160,0.15); border:1px solid var(--primary-color);">
                    <span class="small text-muted me-3">Ct = <span id="ctTotal" class="fw-bold text-success">50 µF</span></span>
                    <span class="small text-muted">Status = <span id="capStatus" class="fw-bold text-success">Charging...</span></span>
                </div>
            </div>`;

        let V=12, f=50, C1=100, C2=100, isAC=false, isSeries=true;
        let t=0;
        
        function updateCalcs() {
            let Ct = isSeries ? (1/(1/C1 + 1/C2)) : (C1 + C2);
            document.getElementById('ctTotal').innerText = Ct.toFixed(1) + ' µF';
            if(isAC) {
                let Xc = 1 / (2 * Math.PI * f * (Ct*1e-6));
                document.getElementById('capStatus').innerText = 'Xc = ' + Xc.toFixed(2) + ' Ω';
            } else {
                document.getElementById('capStatus').innerText = 'Charging / Discharging';
            }
        }
        
        document.getElementById('srcVolts').oninput = e => { V=+e.target.value; document.getElementById('srcVal').innerText = (isAC?'AC ':'DC ') + V + 'V'; t=0; };
        document.getElementById('acFreq').oninput = e => { f=+e.target.value; document.getElementById('freqVal').innerText = f; updateCalcs(); };
        document.getElementById('c1Range').oninput = e => { C1=+e.target.value; document.getElementById('c1Val').innerText = C1; t=0; updateCalcs(); };
        document.getElementById('c2Range').oninput = e => { C2=+e.target.value; document.getElementById('c2Val').innerText = C2; t=0; updateCalcs(); };
        
        document.getElementById('dcBtn').onclick = () => { isAC=false; t=0; document.getElementById('dcBtn').className='btn btn-sm btn-grad active'; document.getElementById('acBtn').className='btn btn-sm btn-outline-custom'; document.getElementById('acFreq').disabled=true; document.getElementById('freqVal').innerText = 0; document.getElementById('srcVal').innerText='DC '+V+'V'; updateCalcs(); };
        document.getElementById('acBtn').onclick = () => { isAC=true; document.getElementById('acBtn').className='btn btn-sm btn-grad active'; document.getElementById('dcBtn').className='btn btn-sm btn-outline-custom'; document.getElementById('acFreq').disabled=false; document.getElementById('freqVal').innerText = f; document.getElementById('srcVal').innerText='AC '+V+'V'; updateCalcs(); };
        
        document.getElementById('seriesBtn').onclick = () => { isSeries=true; t=0; document.getElementById('seriesBtn').className='btn btn-sm btn-grad active'; document.getElementById('parallelBtn').className='btn btn-sm btn-outline-custom'; updateCalcs(); };
        document.getElementById('parallelBtn').onclick = () => { isSeries=false; t=0; document.getElementById('parallelBtn').className='btn btn-sm btn-grad active'; document.getElementById('seriesBtn').className='btn btn-sm btn-outline-custom'; updateCalcs(); };
        
        updateCalcs();

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#10141a"; ctx.fillRect(0,0,canvas.width,canvas.height);
            
            t += isAC ? (f/50)*0.05 : 0.02;
            
            let Ct = isSeries ? (1/(1/C1 + 1/C2)) : (C1 + C2);
            let R = 50;
            let tau = R * (Ct * 1e-6) * 1000;
            let chargePct = isAC ? Math.sin(t*Math.PI*2) : (1 - Math.exp(-t/tau));
            if(chargePct > 0.99 && !isAC) chargePct = 1.0;
            
            const W=canvas.width, H=canvas.height;
            const mx=W/2, my=H/2;
            const wWidth = Math.min(400, W*0.8);
            const wHeight = Math.min(200, H*0.6);
            const x0 = mx - wWidth/2, y0 = my - wHeight/2;
            
            // Draw Main Circuit Loop
            ctx.strokeStyle="#445"; ctx.lineWidth=3;
            ctx.beginPath(); ctx.rect(x0, y0, wWidth, wHeight); ctx.stroke();
            
            // Source at left
            ctx.fillStyle="#10141a"; ctx.fillRect(x0-20, my-20, 40, 40);
            if(isAC) {
                ctx.strokeStyle="#fff"; ctx.lineWidth=2;
                ctx.beginPath(); ctx.arc(x0, my, 15, 0, Math.PI*2); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(x0-8, my); ctx.bezierCurveTo(x0-4, my-10, x0+4, my+10, x0+8, my); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText(V+"V AC", x0-18, my+30);
            } else {
                ctx.strokeStyle="#dc3545"; ctx.lineWidth=3;
                ctx.beginPath(); ctx.moveTo(x0-10, my-15); ctx.lineTo(x0+10, my-15); ctx.stroke();
                ctx.strokeStyle="#aaa"; ctx.lineWidth=5;
                ctx.beginPath(); ctx.moveTo(x0-15, my-5); ctx.lineTo(x0+15, my-5); ctx.stroke();
                ctx.strokeStyle="#dc3545"; ctx.lineWidth=3;
                ctx.beginPath(); ctx.moveTo(x0-10, my+5); ctx.lineTo(x0+10, my+5); ctx.stroke();
                ctx.strokeStyle="#aaa"; ctx.lineWidth=5;
                ctx.beginPath(); ctx.moveTo(x0-15, my+15); ctx.lineTo(x0+15, my+15); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText(V+"V DC", x0-18, my+35);
            }
            
            const cColor = "rgba(13,202,240,";
            
            if (isSeries) {
                let cx1 = x0 + wWidth*0.35, cx2 = x0 + wWidth*0.65;
                ctx.fillStyle="#10141a"; ctx.fillRect(cx1-15, y0-20, 30, 40); ctx.fillRect(cx2-15, y0-20, 30, 40);
                
                // Capacitor 1
                ctx.strokeStyle="#fff"; ctx.lineWidth=4;
                ctx.beginPath(); ctx.moveTo(cx1-5, y0-15); ctx.lineTo(cx1-5, y0+15); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(cx1+5, y0-15); ctx.lineTo(cx1+5, y0+15); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText("C1", cx1-6, y0-20);
                let ch1 = isAC ? chargePct : chargePct; 
                ctx.fillStyle = cColor + Math.abs(ch1) + ")"; ctx.fillRect(cx1-5, y0-15, 4, 30); ctx.fillStyle = cColor + Math.abs(ch1) + ")"; ctx.fillRect(cx1+1, y0-15, 4, 30);
                if(isAC) { ctx.fillStyle=ch1>0?"#dc3545":"#3a8aff"; ctx.fillText(ch1>0?"+":"-", cx1-15, y0-5); ctx.fillStyle=ch1>0?"#3a8aff":"#dc3545"; ctx.fillText(ch1>0?"-":"+", cx1+10, y0-5); }
                else { ctx.fillStyle="#dc3545"; ctx.fillText("+", cx1-15, y0-5); ctx.fillStyle="#3a8aff"; ctx.fillText("-", cx1+10, y0-5); }
                
                // Capacitor 2
                ctx.strokeStyle="#fff"; ctx.lineWidth=4;
                ctx.beginPath(); ctx.moveTo(cx2-5, y0-15); ctx.lineTo(cx2-5, y0+15); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(cx2+5, y0-15); ctx.lineTo(cx2+5, y0+15); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText("C2", cx2-6, y0-20);
                let ch2 = ch1;
                ctx.fillStyle = cColor + Math.abs(ch2) + ")"; ctx.fillRect(cx2-5, y0-15, 4, 30); ctx.fillStyle = cColor + Math.abs(ch2) + ")"; ctx.fillRect(cx2+1, y0-15, 4, 30);
                if(isAC) { ctx.fillStyle=ch2>0?"#dc3545":"#3a8aff"; ctx.fillText(ch2>0?"+":"-", cx2-15, y0-5); ctx.fillStyle=ch2>0?"#3a8aff":"#dc3545"; ctx.fillText(ch2>0?"-":"+", cx2+10, y0-5); }
                else { ctx.fillStyle="#dc3545"; ctx.fillText("+", cx2-15, y0-5); ctx.fillStyle="#3a8aff"; ctx.fillText("-", cx2+10, y0-5); }

            } else {
                let pRx = x0 + wWidth;
                ctx.fillStyle="#10141a"; ctx.fillRect(pRx-10, y0-10, 20, wHeight+20);
                
                let py1 = y0 + wHeight*0.25, py2 = y0 + wHeight*0.75;
                
                ctx.strokeStyle="#445"; ctx.lineWidth=3;
                ctx.beginPath(); ctx.moveTo(pRx, y0); ctx.lineTo(pRx-50, y0); ctx.lineTo(pRx-50, y0+wHeight); ctx.lineTo(pRx, y0+wHeight); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(pRx, y0); ctx.lineTo(pRx+50, y0); ctx.lineTo(pRx+50, y0+wHeight); ctx.lineTo(pRx, y0+wHeight); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(pRx-50, py1); ctx.lineTo(pRx+50, py1); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(pRx-50, py2); ctx.lineTo(pRx+50, py2); ctx.stroke();
                
                // Capacitor 1
                ctx.fillStyle="#10141a"; ctx.fillRect(pRx-20, py1-15, 40, 30);
                ctx.strokeStyle="#fff"; ctx.lineWidth=4;
                ctx.beginPath(); ctx.moveTo(pRx-15, py1-5); ctx.lineTo(pRx+15, py1-5); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(pRx-15, py1+5); ctx.lineTo(pRx+15, py1+5); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText("C1", pRx+20, py1-5);
                
                let ch1 = isAC ? chargePct : chargePct;
                ctx.fillStyle = cColor + Math.abs(ch1) + ")"; ctx.fillRect(pRx-15, py1-5, 30, 4); ctx.fillStyle = cColor + Math.abs(ch1) + ")"; ctx.fillRect(pRx-15, py1+1, 30, 4);
                if(isAC) { ctx.fillStyle=ch1>0?"#dc3545":"#3a8aff"; ctx.fillText(ch1>0?"+":"-", pRx-5, py1-10); ctx.fillStyle=ch1>0?"#3a8aff":"#dc3545"; ctx.fillText(ch1>0?"-":"+", pRx-5, py1+15); }
                else { ctx.fillStyle="#dc3545"; ctx.fillText("+", pRx-5, py1-10); ctx.fillStyle="#3a8aff"; ctx.fillText("-", pRx-5, py1+15); }
                
                // Capacitor 2
                ctx.fillStyle="#10141a"; ctx.fillRect(pRx-20, py2-15, 40, 30);
                ctx.strokeStyle="#fff"; ctx.lineWidth=4;
                ctx.beginPath(); ctx.moveTo(pRx-15, py2-5); ctx.lineTo(pRx+15, py2-5); ctx.stroke();
                ctx.beginPath(); ctx.moveTo(pRx-15, py2+5); ctx.lineTo(pRx+15, py2+5); ctx.stroke();
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText("C2", pRx+20, py2-5);
                
                let ch2 = isAC ? chargePct : chargePct;
                ctx.fillStyle = cColor + Math.abs(ch2) + ")"; ctx.fillRect(pRx-15, py2-5, 30, 4); ctx.fillStyle = cColor + Math.abs(ch2) + ")"; ctx.fillRect(pRx-15, py2+1, 30, 4);
                if(isAC) { ctx.fillStyle=ch2>0?"#dc3545":"#3a8aff"; ctx.fillText(ch2>0?"+":"-", pRx-5, py2-10); ctx.fillStyle=ch2>0?"#3a8aff":"#dc3545"; ctx.fillText(ch2>0?"-":"+", pRx-5, py2+15); }
                else { ctx.fillStyle="#dc3545"; ctx.fillText("+", pRx-5, py2-10); ctx.fillStyle="#3a8aff"; ctx.fillText("-", pRx-5, py2+15); }
            }
            
            // Electrons Flow
            let I = isAC ? Math.cos(t*Math.PI*2) : (Math.exp(-t/tau)); 
            if(!isAC && chargePct === 1.0) I = 0;
            
            if(Math.abs(I) > 0.01) {
                let currentSpeed = I * 5;
                ctx.fillStyle="rgba(255,255,255,0.6)"; ctx.beginPath(); ctx.arc(x0 + wWidth/2 + (t*50*currentSpeed % 100), y0+wHeight, 3, 0, Math.PI*2); ctx.fill();
                ctx.fillStyle="rgba(255,255,255,0.6)"; ctx.beginPath(); ctx.arc(x0 + wWidth/2 + (t*50*currentSpeed % 100) - 50, y0+wHeight, 3, 0, Math.PI*2); ctx.fill();
            }
            
            // Status overlay
            ctx.fillStyle="rgba(0,0,0,0.6)"; ctx.fillRect(10,10,210,65);
            ctx.fillStyle="#fff"; ctx.font="12px Outfit";
            if(isAC) {
                let Xc = 1 / (2 * Math.PI * f * (Ct*1e-6));
                ctx.fillText(`Mode: AC ${V}V, ${f}Hz`, 20, 30);
                ctx.fillText(`Total C: ${Ct.toFixed(1)} µF`, 20, 50);
                ctx.fillText(`Reactance (Xc): ${Xc.toFixed(2)} Ω`, 20, 70);
            } else {
                ctx.fillText(`Mode: DC ${V}V`, 20, 30);
                ctx.fillText(`Total C: ${Ct.toFixed(1)} µF`, 20, 50);
                ctx.fillText(`Charge Level: ${(chargePct*100).toFixed(1)}%`, 20, 70);
            }

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       6. MAGNETISM
    ========================================================= */
    function initMagnetismSimulator() {
        simTitle.innerText = "Magnetic Field Lines Simulator";
        simDesc.innerText = "Visualize the magnetic field around a bar magnet. Toggle poles and field strength.";
        theoryContainer.innerHTML = `
            <h5>Magnetic Field Theory</h5>
            <p>Magnetic field lines emerge from the <strong>North (N)</strong> pole and re-enter at the <strong>South (S)</strong> pole, forming closed loops.</p>
            <ul>
                <li>Field lines never cross each other.</li>
                <li>Closely spaced lines indicate a <strong>stronger</strong> field.</li>
                <li>Field strength decreases with distance: B ∝ 1/r²</li>
                <li>Inside the magnet, field lines flow S → N (south to north).</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Field Strength (<span id="bstrVal">5</span>)</label>
                <input type="range" class="form-range" id="bstrRange" min="1" max="10" value="5" step="1"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Field Lines (<span id="nlineVal">16</span>)</label>
                <input type="range" class="form-range" id="nlineRange" min="6" max="30" value="16" step="2"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad" id="flipBtn"><i class="bi bi-arrow-left-right me-1"></i>Flip Poles</button>
                <button class="btn btn-outline-custom" id="compassBtn"><i class="bi bi-compass me-1"></i>Toggle Compass</button>
            </div>`;

        let bStr=5, nLines=16, flipped=false, showCompass=false, compAngle=0;
        document.getElementById('bstrRange').oninput=e=>{bStr=+e.target.value;document.getElementById('bstrVal').innerText=bStr;};
        document.getElementById('nlineRange').oninput=e=>{nLines=+e.target.value;document.getElementById('nlineVal').innerText=nLines;};
        document.getElementById('flipBtn').onclick=()=>flipped=!flipped;
        document.getElementById('compassBtn').onclick=()=>showCompass=!showCompass;

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#080c10"; ctx.fillRect(0,0,canvas.width,canvas.height);

            const cx=canvas.width/2, cy=canvas.height/2;
            const mw=90, mh=36;

            // Draw field lines
            const N_col=flipped?"#3a8aff":"#dc3545", S_col=flipped?"#dc3545":"#3a8aff";
            const nx=cx-mw, sx=cx+mw;
            ctx.lineWidth=1.5;
            for(let i=0;i<nLines;i++){
                const t=(i/nLines)*Math.PI*2;
                const steps=120;
                ctx.beginPath();
                let px2=nx+18*Math.cos(t)*bStr*0.5;
                let py2=cy+18*Math.sin(t)*bStr*0.5;
                ctx.moveTo(px2,py2);
                const alpha=Math.max(0.15,1-Math.abs(Math.sin(t))*0.6);
                ctx.strokeStyle=`rgba(255,200,80,${alpha})`;
                for(let s=1;s<steps;s++){
                    const frac=s/steps;
                    const lx=nx*(1-frac)+sx*frac;
                    const ly=cy+Math.sin(t)*mh*(bStr*0.3)*Math.sin(Math.PI*frac);
                    ctx.lineTo(lx,ly);
                }
                ctx.stroke();
                // Arrowhead at midpoint
                const midFrac=0.5, lx2=nx*(1-midFrac)+sx*midFrac;
                const ly2=cy+Math.sin(t)*mh*(bStr*0.3)*Math.sin(Math.PI*midFrac);
                ctx.fillStyle="rgba(255,200,80,0.7)";
                ctx.beginPath(); ctx.arc(lx2,ly2,3,0,Math.PI*2); ctx.fill();
            }

            // Magnet body
            const gradient=ctx.createLinearGradient(cx-mw,cy-mh/2,cx+mw,cy+mh/2);
            gradient.addColorStop(0,flipped?"#1a3aff":"#cc1122");
            gradient.addColorStop(0.5,"#555");
            gradient.addColorStop(1,flipped?"#cc1122":"#1a3aff");
            ctx.fillStyle=gradient; ctx.fillRect(cx-mw,cy-mh/2,mw*2,mh);
            ctx.strokeStyle="#999"; ctx.lineWidth=2; ctx.strokeRect(cx-mw,cy-mh/2,mw*2,mh);
            // Labels
            ctx.font="bold 18px Outfit";
            ctx.fillStyle="#fff"; ctx.fillText(flipped?"S":"N",cx-mw+10,cy+7);
            ctx.fillStyle="#fff"; ctx.fillText(flipped?"N":"S",cx+mw-25,cy+7);
            // Divider
            ctx.strokeStyle="#666"; ctx.lineWidth=2;
            ctx.beginPath(); ctx.moveTo(cx,cy-mh/2); ctx.lineTo(cx,cy+mh/2); ctx.stroke();

            // Compass
            if(showCompass){
                compAngle+=0.02;
                ctx.save(); ctx.translate(cx+mw+60,cy);
                ctx.beginPath(); ctx.arc(0,0,18,0,Math.PI*2);
                ctx.strokeStyle="#aaa"; ctx.lineWidth=2; ctx.stroke();
                ctx.rotate(compAngle);
                ctx.fillStyle="#dc3545"; ctx.beginPath();
                ctx.moveTo(0,-16); ctx.lineTo(5,0); ctx.lineTo(-5,0); ctx.closePath(); ctx.fill();
                ctx.fillStyle="#aaa"; ctx.beginPath();
                ctx.moveTo(0,16); ctx.lineTo(5,0); ctx.lineTo(-5,0); ctx.closePath(); ctx.fill();
                ctx.restore();
                ctx.fillStyle="#aaa"; ctx.font="11px Outfit"; ctx.fillText("Compass",cx+mw+38,cy+35);
            }

            // Legend
            ctx.fillStyle="rgba(0,0,0,0.6)"; ctx.fillRect(10,10,160,45);
            ctx.fillStyle="#fff"; ctx.font="12px Outfit";
            ctx.fillText(`Field Strength: ${bStr}/10`,18,28);
            ctx.fillText(`Lines shown: ${nLines}`,18,48);

            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       7. WAVES
    ========================================================= */
    function initWavesSimulator() {
        simTitle.innerText = "Sound & Light Wave Simulator";
        simDesc.innerText = "Visualize transverse and longitudinal waves. Adjust amplitude, frequency, and wave speed.";
        theoryContainer.innerHTML = `
            <h5>Wave Theory</h5>
            <p>Waves transfer energy without transferring matter. Wave speed, frequency and wavelength are related:</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">v = f × λ &nbsp;|&nbsp; T = 1/f</div>
            <ul>
                <li><strong>Amplitude A:</strong> Max displacement from equilibrium. Determines loudness/brightness.</li>
                <li><strong>Frequency f:</strong> Cycles per second (Hz). Determines pitch/color.</li>
                <li><strong>Wavelength λ:</strong> Distance between two successive crests.</li>
                <li><strong>Transverse:</strong> Displacement ⊥ to propagation (light, water).</li>
                <li><strong>Longitudinal:</strong> Displacement ∥ to propagation (sound).</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-3"><label class="form-label fw-bold">Amplitude (A: <span id="ampVal">40</span>px)</label>
                <input type="range" class="form-range" id="ampRange" min="10" max="80" value="40"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Frequency (f: <span id="freqVal">2</span> Hz)</label>
                <input type="range" class="form-range" id="freqRange" min="1" max="8" value="2" step="0.5"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Wave Speed (<span id="speedWVal">3</span>)</label>
                <input type="range" class="form-range" id="speedWRange" min="1" max="8" value="3" step="0.5"></div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button class="btn btn-grad active" id="transBtn">Transverse</button>
                    <button class="btn btn-outline-custom" id="longBtn">Longitudinal</button>
                </div>
            </div>`;

        let A=40, f=2, spd=3, mode='transverse', t=0;
        document.getElementById('ampRange').oninput=e=>{A=+e.target.value;document.getElementById('ampVal').innerText=A;};
        document.getElementById('freqRange').oninput=e=>{f=+e.target.value;document.getElementById('freqVal').innerText=f;};
        document.getElementById('speedWRange').oninput=e=>{spd=+e.target.value;document.getElementById('speedWVal').innerText=spd;};
        document.getElementById('transBtn').onclick=()=>{mode='transverse';document.getElementById('transBtn').classList.add('active');document.getElementById('longBtn').classList.remove('active');};
        document.getElementById('longBtn').onclick=()=>{mode='longitudinal';document.getElementById('longBtn').classList.add('active');document.getElementById('transBtn').classList.remove('active');};

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#0a0a12"; ctx.fillRect(0,0,canvas.width,canvas.height);
            t+=0.03*spd;
            const cy2=canvas.height/2;
            if(mode==='transverse'){
                // Draw wave
                const wGrad=ctx.createLinearGradient(0,cy2-A,0,cy2+A);
                wGrad.addColorStop(0,'rgba(0,200,255,0.9)'); wGrad.addColorStop(0.5,'rgba(0,255,150,0.6)'); wGrad.addColorStop(1,'rgba(0,200,255,0.9)');
                ctx.strokeStyle=wGrad; ctx.lineWidth=3;
                ctx.beginPath();
                for(let x=0;x<canvas.width;x++){
                    const y=cy2+A*Math.sin(2*Math.PI*f*(x/canvas.width)-t);
                    x===0?ctx.moveTo(x,y):ctx.lineTo(x,y);
                }
                ctx.stroke();
                // Equilibrium line
                ctx.strokeStyle="rgba(255,255,255,0.15)"; ctx.lineWidth=1; ctx.setLineDash([5,5]);
                ctx.beginPath(); ctx.moveTo(0,cy2); ctx.lineTo(canvas.width,cy2); ctx.stroke(); ctx.setLineDash([]);
                // Wavelength marker
                const lambda=canvas.width/f;
                ctx.strokeStyle="rgba(255,200,0,0.5)"; ctx.lineWidth=1;
                ctx.beginPath();ctx.moveTo(lambda,cy2-A-15);ctx.lineTo(2*lambda>canvas.width?canvas.width:2*lambda,cy2-A-15);ctx.stroke();
                ctx.fillStyle="#ffc107"; ctx.font="11px Outfit"; ctx.fillText("λ (wavelength)",lambda+5,cy2-A-18);
            } else {
                // Longitudinal (sound) dots
                const nDots=50;
                for(let i=0;i<nDots;i++){
                    const baseX=(i/nDots)*canvas.width;
                    const displacement=A*0.3*Math.sin(2*Math.PI*f*(baseX/canvas.width)-t);
                    const ex=baseX+displacement;
                    const ey=cy2+20*Math.sin(i*0.3);
                    const brightness=Math.max(0.3,Math.min(1,(displacement+A*0.3)/(A*0.6)));
                    ctx.fillStyle=`rgba(0,${Math.floor(brightness*220)},255,${brightness})`;
                    ctx.beginPath(); ctx.arc(ex,ey,5,0,Math.PI*2); ctx.fill();
                }
                ctx.fillStyle="#aaa"; ctx.font="12px Outfit";
                ctx.fillText("Compressions (dense) → Rarefactions (sparse)",20,40);
            }
            // Stats
            const wavelength=(spd/f).toFixed(2);
            ctx.fillStyle="rgba(0,0,0,0.6)"; ctx.fillRect(10,10,200,55);
            ctx.fillStyle="#0dcaf0"; ctx.font="12px Outfit";
            ctx.fillText(`f = ${f} Hz | A = ${A}px`,18,30);
            ctx.fillText(`v = ${spd} | λ ≈ ${wavelength} units`,18,50);
            ctx.fillText(`T = ${(1/f).toFixed(2)} s`,18,68);
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       8. OPTICS
    ========================================================= */
    function initOpticsSimulator() {
        simTitle.innerText = "Lens & Optics Simulator";
        simDesc.innerText = "Toggle between convex and concave lenses. Move the object and observe real/virtual image formation.";
        theoryContainer.innerHTML = `
            <h5>Lens Formula</h5>
            <p>The thin lens equation relates object distance (u), image distance (v), and focal length (f):</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">1/f = 1/v - 1/u (real-is-positive convention)</div>
            <ul>
                <li><strong>Convex (converging):</strong> f > 0. Can form real inverted images.</li>
                <li><strong>Concave (diverging):</strong> f < 0. Always virtual, upright, diminished.</li>
                <li>Object beyond 2F → diminished real image.</li>
                <li>Object between F and lens → magnified virtual image.</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-3"><label class="form-label fw-bold">Focal Length (f: <span id="focalVal">80</span>px)</label>
                <input type="range" class="form-range" id="focalRange" min="30" max="150" value="80"></div>
            <div class="col-md-3"><label class="form-label fw-bold">Object Distance (u: <span id="objVal">-200</span>px)</label>
                <input type="range" class="form-range" id="objRange" min="60" max="350" value="200"></div>
            <div class="col-md-3 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button class="btn btn-grad active" id="convBtn">Convex</button>
                    <button class="btn btn-outline-custom" id="concBtn">Concave</button>
                </div>
            </div>
            <div class="col-md-3 d-flex flex-column justify-content-end">
                <div class="p-2 rounded" style="background:rgba(21,88,160,0.15);border:1px solid var(--primary-color);">
                    <div class="small text-muted">Image dist: <span id="imgDist" class="fw-bold text-success">—</span></div>
                    <div class="small text-muted">Magnification: <span id="magnif" class="fw-bold text-success">—</span></div>
                </div>
            </div>`;

        let focal=80, objDist=200, lensType='convex';
        document.getElementById('focalRange').oninput=e=>{focal=+e.target.value;document.getElementById('focalVal').innerText=focal;};
        document.getElementById('objRange').oninput=e=>{objDist=+e.target.value;document.getElementById('objVal').innerText=-objDist;};
        document.getElementById('convBtn').onclick=()=>{lensType='convex';document.getElementById('convBtn').classList.add('active');document.getElementById('concBtn').classList.remove('active');};
        document.getElementById('concBtn').onclick=()=>{lensType='concave';document.getElementById('concBtn').classList.add('active');document.getElementById('convBtn').classList.remove('active');};

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            ctx.fillStyle="#060810"; ctx.fillRect(0,0,canvas.width,canvas.height);
            const lx=canvas.width/2, cy3=canvas.height/2;
            const u=-objDist, f2=lensType==='convex'?focal:-focal;
            const v=1/(1/f2 - 1/u);
            const m=-v/u;
            document.getElementById('imgDist').innerText=isFinite(v)?v.toFixed(1)+'px':'∞';
            document.getElementById('magnif').innerText=isFinite(m)?m.toFixed(3):'∞';

            // Optical axis
            ctx.strokeStyle="rgba(255,255,255,0.2)"; ctx.lineWidth=1; ctx.setLineDash([5,5]);
            ctx.beginPath();ctx.moveTo(0,cy3);ctx.lineTo(canvas.width,cy3);ctx.stroke();ctx.setLineDash([]);

            // Focal point markers
            [[f2,'#ffc10740'],[-f2,'#ffc10740']].forEach(([df,c])=>{
                ctx.fillStyle=c; ctx.beginPath(); ctx.arc(lx+df,cy3,6,0,Math.PI*2); ctx.fill();
                ctx.fillStyle="#ffc107"; ctx.font="11px Outfit"; ctx.fillText("F",lx+df-5,cy3-12);
            });

            // Lens
            ctx.strokeStyle="#0dcaf0"; ctx.lineWidth=4;
            if(lensType==='convex'){
                ctx.beginPath(); ctx.moveTo(lx,cy3-canvas.height*0.4);
                ctx.bezierCurveTo(lx+30,cy3,lx+30,cy3,lx,cy3+canvas.height*0.4);
                ctx.bezierCurveTo(lx-30,cy3,lx-30,cy3,lx,cy3-canvas.height*0.4);
                ctx.stroke();
            } else {
                ctx.beginPath(); ctx.moveTo(lx,cy3-canvas.height*0.4);
                ctx.bezierCurveTo(lx-25,cy3,lx-25,cy3,lx,cy3+canvas.height*0.4);
                ctx.bezierCurveTo(lx+25,cy3,lx+25,cy3,lx,cy3-canvas.height*0.4);
                ctx.stroke();
            }

            // Object arrow
            const objH=50;
            const oxPos=lx+u;
            ctx.strokeStyle="#00cc44"; ctx.lineWidth=3;
            ctx.beginPath(); ctx.moveTo(oxPos,cy3); ctx.lineTo(oxPos,cy3-objH); ctx.stroke();
            ctx.fillStyle="#00cc44";
            ctx.beginPath(); ctx.moveTo(oxPos,cy3-objH); ctx.lineTo(oxPos-6,cy3-objH+12); ctx.lineTo(oxPos+6,cy3-objH+12); ctx.closePath(); ctx.fill();
            ctx.fillStyle="#00cc44"; ctx.font="12px Outfit"; ctx.fillText("Object",oxPos+5,cy3-objH/2);

            // Image arrow
            if(isFinite(v) && Math.abs(v)<canvas.width){
                const ivPos=lx+v;
                const imgH=-objH*m;
                const imgColor=v>0?"#ff6b6b":"#aaaaff";
                ctx.strokeStyle=imgColor; ctx.lineWidth=2; ctx.setLineDash(v>0?[]:[4,4]);
                ctx.beginPath(); ctx.moveTo(ivPos,cy3); ctx.lineTo(ivPos,cy3-imgH); ctx.stroke();
                ctx.fillStyle=imgColor;
                ctx.beginPath(); ctx.moveTo(ivPos,cy3-imgH); ctx.lineTo(ivPos-5,cy3-imgH+(imgH>0?12:-12)); ctx.lineTo(ivPos+5,cy3-imgH+(imgH>0?12:-12)); ctx.closePath(); ctx.fill();
                ctx.font="11px Outfit"; ctx.fillText(v>0?"Real Image":"Virtual Image",ivPos+5,cy3-imgH/2);
                ctx.setLineDash([]);
                // Ray 1: parallel → focal
                ctx.strokeStyle="rgba(255,200,0,0.6)"; ctx.lineWidth=1.5;
                ctx.beginPath(); ctx.moveTo(oxPos,cy3-objH); ctx.lineTo(lx,cy3-objH); ctx.lineTo(ivPos,cy3-imgH); ctx.stroke();
            }

            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       9. THERMODYNAMICS
    ========================================================= */
    function initThermodynamicsSimulator() {
        simTitle.innerText = "Heat & Thermodynamics Simulator";
        simDesc.innerText = "Observe conduction, particle motion and temperature distribution across conductors.";
        theoryContainer.innerHTML = `
            <h5>Thermodynamics Laws</h5>
            <p>Heat flows from high temperature regions to low temperature regions until thermal equilibrium is reached.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Q = m × c × ΔT &nbsp;|&nbsp; Rate of conduction ∝ ΔT</div>
            <ul>
                <li><strong>Conduction:</strong> Heat transfers through direct contact (solids).</li>
                <li><strong>Convection:</strong> Heat transfers through fluid/gas movement.</li>
                <li><strong>Radiation:</strong> Heat transfers as electromagnetic waves (no medium needed).</li>
                <li><strong>Specific Heat Capacity (c):</strong> Energy needed to raise 1 kg by 1°C.</li>
            </ul>`;
        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Hot End Temp (T₁: <span id="hotVal">200</span>°C)</label>
                <input type="range" class="form-range" id="hotRange" min="50" max="400" value="200" step="10"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Cold End Temp (T₂: <span id="coldVal">20</span>°C)</label>
                <input type="range" class="form-range" id="coldRange" min="0" max="100" value="20" step="5"></div>
            <div class="col-md-4 d-flex align-items-end">
                <div class="btn-group w-100">
                    <button class="btn btn-grad active" id="condBtn">Conduction</button>
                    <button class="btn btn-outline-custom" id="convBtn2">Convection</button>
                </div>
            </div>`;

        let T1=200, T2=20, mode2='conduction';
        document.getElementById('hotRange').oninput=e=>{T1=+e.target.value;document.getElementById('hotVal').innerText=T1;};
        document.getElementById('coldRange').oninput=e=>{T2=+e.target.value;document.getElementById('coldVal').innerText=T2;};
        document.getElementById('condBtn').onclick=()=>{mode2='conduction';document.getElementById('condBtn').classList.add('active');document.getElementById('convBtn2').classList.remove('active');};
        document.getElementById('convBtn2').onclick=()=>{mode2='convection';document.getElementById('convBtn2').classList.add('active');document.getElementById('condBtn').classList.remove('active');};

        let particles=[];
        for(let i=0;i<60;i++) particles.push({x:Math.random()*canvas.width,y:Math.random()*canvas.height,vx:(Math.random()-0.5)*2,vy:(Math.random()-0.5)*2});

        function tempToColor(t){
            const r=Math.min(255,Math.floor(t*0.9));
            const b=Math.max(0,Math.floor(255-t*0.9));
            return `rgb(${r},${Math.floor(r*0.3)},${b})`;
        }

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            if(mode2==='conduction'){
                // Gradient rod
                const W=canvas.width, H=canvas.height;
                const rodY=H*0.4, rodH=H*0.2;
                const rod=ctx.createLinearGradient(50,0,W-50,0);
                rod.addColorStop(0,tempToColor(T1)); rod.addColorStop(1,tempToColor(T2));
                ctx.fillStyle=rod; ctx.fillRect(50,rodY,W-100,rodH);
                ctx.strokeStyle="#555"; ctx.lineWidth=2; ctx.strokeRect(50,rodY,W-100,rodH);
                // Heat particles moving
                particles.forEach(p=>{
                    const xFrac=(p.x-50)/(W-100);
                    const localT=T1+(T2-T1)*xFrac;
                    const spd2=localT/60;
                    p.x+=p.vx*spd2*0.8; p.y+=p.vy*spd2*0.3;
                    if(p.x<50) p.x=W-50; if(p.x>W-50) p.x=50;
                    if(p.y<rodY) p.y=rodY+rodH; if(p.y>rodY+rodH) p.y=rodY;
                    ctx.fillStyle=tempToColor(localT)+'aa';
                    ctx.beginPath(); ctx.arc(p.x,p.y,4,0,Math.PI*2); ctx.fill();
                });
                // Labels
                ctx.font="bold 14px Outfit"; ctx.fillStyle=tempToColor(T1); ctx.fillText(`${T1}°C (HOT)`,55,rodY-10);
                ctx.fillStyle=tempToColor(T2); ctx.fillText(`${T2}°C (COLD)`,W-105,rodY-10);
                // Temp at midpoint
                ctx.fillStyle="#fff"; ctx.font="12px Outfit"; ctx.fillText(`Mid: ${Math.floor((T1+T2)/2)}°C`,W/2-25,rodY+rodH+20);
            } else {
                // Convection simulation
                particles.forEach(p=>{
                    const heat=(canvas.height-p.y)/canvas.height;
                    p.vy-=heat*0.08*(T1/100);
                    p.vx+=(Math.random()-0.5)*0.3;
                    p.vy*=0.98; p.vx*=0.99;
                    p.x+=p.vx; p.y+=p.vy;
                    if(p.x<0)p.x=canvas.width; if(p.x>canvas.width)p.x=0;
                    if(p.y<0){p.y=canvas.height;p.vx=(Math.random()-0.5)*2;p.vy=-1;}
                    if(p.y>canvas.height) p.y=canvas.height;
                    const htcol=Math.min(1,(canvas.height-p.y)/canvas.height);
                    ctx.fillStyle=`rgba(${Math.floor(htcol*255)},${Math.floor(htcol*100)},30,0.8)`;
                    ctx.beginPath(); ctx.arc(p.x,p.y,5,0,Math.PI*2); ctx.fill();
                });
                ctx.fillStyle=tempToColor(T1); ctx.fillRect(0,canvas.height-8,canvas.width,8);
                ctx.fillStyle="#fff"; ctx.font="13px Outfit"; ctx.fillText(`Heat Source: ${T1}°C`,10,canvas.height-15);
                ctx.fillStyle=tempToColor(T2); ctx.fillStyle="#aaa"; ctx.fillText(`Cool Top: ${T2}°C`,10,20);
            }
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }   // ← end of initThermodynamicsSimulator()

    /* =========================================================
       10. INTERACTIVE CIRCUIT BUILDER
    ========================================================= */
    function initCircuitBuilder() {
        stopAnimation();

        simTitle.innerText = "⚡ Interactive Circuit Builder";
        simDesc.innerText = "Drag components from the palette. Connect terminals with wires. Toggle switches, then press Run to analyse your circuit!";

        theoryContainer.innerHTML = `
            <h5>How to Build a Circuit</h5>
            <ol>
                <li><strong>Pick</strong> a component from the left palette.</li>
                <li><strong>Click on the grid</strong> to place it (auto-snaps to grid).</li>
                <li>Switch to <strong>Wire mode</strong> then click two terminal dots to connect them.</li>
                <li><strong>Click a Switch</strong> to toggle it open/closed.</li>
                <li>Press <strong>▶ Run</strong> to analyse the circuit live.</li>
                <li>Use <strong>Delete mode</strong> to remove components or wires.</li>
            </ol>
            <ul>
                <li>🔋 <strong>Battery</strong> — Voltage source</li>
                <li>💡 <strong>Lamp</strong> — Glows brighter with more current</li>
                <li>⚙️ <strong>Resistor</strong> — Resists current flow (Ohms)</li>
                <li>🔌 <strong>Switch</strong> — Open = break, Closed = allow current</li>
                <li>🔵 <strong>Ammeter</strong> — Measures current (A)</li>
                <li>🟡 <strong>Voltmeter</strong> — Measures voltage (V)</li>
            </ul>`;

        controlsContainer.innerHTML = '';

        // Hide canvas wrap, inject custom builder UI
        const canvasWrap = document.getElementById('canvas-wrap');
        canvasWrap.style.display = 'none';

        // Remove previous builder if any
        const prevSim = document.getElementById('cb-sim-area');
        if(prevSim) prevSim.remove();

        const simArea = document.createElement('div');
        simArea.id = 'cb-sim-area';
        simArea.style.cssText = 'display:flex;gap:0;border-radius:12px;overflow:hidden;border:1.5px solid #263760;background:#0d1117;min-height:520px;';
        canvasWrap.parentNode.insertBefore(simArea, canvasWrap.nextSibling);

        // --- Palette ---
        const palette = document.createElement('div');
        palette.style.cssText = 'width:110px;min-width:110px;background:linear-gradient(180deg,#111a11,#0a1024);border-right:1.5px solid #263760;padding:10px 6px;display:flex;flex-direction:column;gap:6px;overflow-y:auto;';
        const paletteItems = [
            {type:'battery',  icon:'🔋', label:'Battery'},
            {type:'lamp',     icon:'💡', label:'Lamp'},
            {type:'resistor', icon:'⚙️', label:'Resistor'},
            {type:'switch',   icon:'🔌', label:'Switch'},
            {type:'ammeter',  icon:'🔵', label:'Ammeter'},
            {type:'voltmeter',icon:'🟡', label:'Voltmeter'},
        ];
        palette.innerHTML = `<div style="color:#1558A0;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;text-align:center;padding:4px 0 6px;border-bottom:1px solid #263760;margin-bottom:4px;">Components</div>`;
        paletteItems.forEach(pi => {
            const d = document.createElement('div');
            d.className='cb-item'; d.dataset.type=pi.type;
            d.style.cssText='background:#141d38;border:1.5px solid #1558A022;border-radius:8px;padding:8px 4px;text-align:center;cursor:pointer;transition:all .2s;';
            d.innerHTML=`<div style="font-size:22px;">${pi.icon}</div><div style="color:#aaa;font-size:10px;margin-top:4px;">${pi.label}</div>`;
            palette.appendChild(d);
        });
        const sep = document.createElement('div');
        sep.style.cssText='border-top:1px solid #263760;margin-top:4px;';
        palette.appendChild(sep);
        const wireBtn = document.createElement('div');
        wireBtn.className='cb-item'; wireBtn.id='cb-wire-btn'; wireBtn.dataset.type='wire';
        wireBtn.style.cssText='background:#1a1a2a;border:1.5px solid #3a8aff33;border-radius:8px;padding:8px 4px;text-align:center;cursor:pointer;transition:all .2s;';
        wireBtn.innerHTML=`<div style="font-size:22px;">〰️</div><div style="color:#3a8aff;font-size:10px;margin-top:4px;">Wire</div>`;
        palette.appendChild(wireBtn);
        const delBtn = document.createElement('div');
        delBtn.className='cb-item'; delBtn.id='cb-delete-btn'; delBtn.dataset.type='delete';
        delBtn.style.cssText='background:#2a1a1a;border:1.5px solid #dc354533;border-radius:8px;padding:8px 4px;text-align:center;cursor:pointer;transition:all .2s;';
        delBtn.innerHTML=`<div style="font-size:22px;">🗑️</div><div style="color:#dc3545;font-size:10px;margin-top:4px;">Delete</div>`;
        palette.appendChild(delBtn);

        // --- Right side ---
        const right = document.createElement('div');
        right.style.cssText='flex:1;display:flex;flex-direction:column;min-width:0;';

        const toolbar = document.createElement('div');
        toolbar.style.cssText='background:#0d1117;border-bottom:1px solid #263760;padding:8px 12px;display:flex;align-items:center;gap:8px;flex-wrap:wrap;';
        toolbar.innerHTML=`
            <button id="cb-run"     style="background:linear-gradient(135deg,#1558A0,#3b82f6);color:#fff;border:none;border-radius:6px;padding:6px 14px;font-weight:700;cursor:pointer;font-size:13px;">▶ Run Circuit</button>
            <button id="cb-clear"   style="background:#2a1a1a;color:#dc3545;border:1px solid #dc354533;border-radius:6px;padding:6px 14px;cursor:pointer;font-size:13px;">🗑 Clear All</button>
            <button id="cb-example" style="background:#1a1a2a;color:#3a8aff;border:1px solid #3a8aff33;border-radius:6px;padding:6px 14px;cursor:pointer;font-size:13px;">📋 Load Example</button>
            <div id="cb-status" style="margin-left:auto;background:#0a1024;border:1px solid #1558A044;border-radius:6px;padding:4px 12px;color:#1558A0;font-size:12px;font-weight:600;">Select a component to place</div>`;

        const gc = document.createElement('canvas');
        gc.id='cb-canvas';
        gc.style.cssText='flex:1;cursor:crosshair;display:block;width:100%;';

        const infoBar = document.createElement('div');
        infoBar.id='cb-info';
        infoBar.style.cssText='background:#0a1024;border-top:1px solid #263760;padding:8px 16px;color:#aaa;font-size:12px;display:flex;gap:24px;flex-wrap:wrap;min-height:36px;align-items:center;';
        infoBar.innerHTML='<span>Build a circuit and press ▶ Run to analyse it.</span>';

        right.appendChild(toolbar);
        right.appendChild(gc);
        right.appendChild(infoBar);
        simArea.appendChild(palette);
        simArea.appendChild(right);

        const gctx = gc.getContext('2d');
        const GRID = 52;

        function resizeCB() {
            gc.width  = right.clientWidth  || 700;
            gc.height = Math.max(350, (right.clientHeight||480) - toolbar.offsetHeight - infoBar.offsetHeight - 4);
            draw();
        }
        setTimeout(resizeCB, 80);
        window.addEventListener('resize', resizeCB);

        // ---- State ----
        const COMP_DEFS = {
            battery:   {label:'Battery',   color:'#2ecc71', defaultRes:0,   defaultV:9,  w:76, h:36},
            lamp:      {label:'Lamp',      color:'#ffc107', defaultRes:100, defaultV:0,  w:54, h:54},
            resistor:  {label:'Resistor',  color:'#ff6b6b', defaultRes:100, defaultV:0,  w:76, h:28},
            switch:    {label:'Switch',    color:'#a020f0', defaultRes:0,   defaultV:0,  w:68, h:28},
            ammeter:   {label:'Ammeter',   color:'#0dcaf0', defaultRes:0,   defaultV:0,  w:46, h:46},
            voltmeter: {label:'Voltmeter', color:'#ffea00', defaultRes:1e6, defaultV:0,  w:46, h:46},
        };

        let components=[], wires=[], nextId=1;
        let selectedType=null, deleteMode=false, wireMode=false;
        let wireStart=null, dragging=null, dragOffX=0, dragOffY=0;
        let hoverComp=null, mouseX=0, mouseY=0;

        function snap(v){ return Math.round(v/GRID)*GRID; }

        function mkComp(type,x,y){
            const d=COMP_DEFS[type];
            return {id:nextId++,type,x,y,w:d.w,h:d.h,label:d.label,color:d.color,
                    res:d.defaultRes, voltage:d.defaultV,
                    closed:(type==='switch'?false:true),
                    current:0,brightness:0,measuredI:0,measuredV:0};
        }

        function terminals(c){
            return [{x:c.x-c.w/2,y:c.y,id:'L'},{x:c.x+c.w/2,y:c.y,id:'R'}];
        }

        function hitTerminal(mx,my,r=20){
            for(const c of components)
                for(const t of terminals(c))
                    if(Math.hypot(t.x-mx,t.y-my)<r) return {comp:c,term:t};
            return null;
        }

        function hitComp(mx,my){
            for(const c of [...components].reverse())
                if(mx>c.x-c.w/2-8&&mx<c.x+c.w/2+8&&my>c.y-c.h/2-8&&my<c.y+c.h/2+8) return c;
            return null;
        }

        function hitWire(mx,my){
            for(const w of wires){
                const segs=[[w.x1,w.y1,w.x2,w.y1],[w.x2,w.y1,w.x2,w.y2]];
                for(const [ax,ay,bx,by] of segs){
                    const dx=bx-ax,dy=by-ay,len2=dx*dx+dy*dy;
                    if(len2===0)continue;
                    const t=Math.max(0,Math.min(1,((mx-ax)*dx+(my-ay)*dy)/len2));
                    if(Math.hypot(mx-ax-t*dx,my-ay-t*dy)<10) return w;
                }
            }
            return null;
        }

        function setStatus(msg){ document.getElementById('cb-status').innerHTML=msg; }

        // ---- Draw ----
        function draw(){
            const W=gc.width,H=gc.height;
            gctx.clearRect(0,0,W,H);
            gctx.fillStyle='#0d1117'; gctx.fillRect(0,0,W,H);
            // Grid
            gctx.fillStyle='rgba(255,255,255,0.05)';
            for(let x=GRID/2;x<W;x+=GRID)
                for(let y=GRID/2;y<H;y+=GRID){
                    gctx.beginPath(); gctx.arc(x,y,2,0,Math.PI*2); gctx.fill();
                }
            // Wires
            wires.forEach(w=>{
                const live=Math.abs(w.current||0)>0.00001;
                gctx.strokeStyle=live?`rgba(255,200,50,${Math.min(1,0.5+Math.abs(w.current)*3)})`:'#3a5a3a';
                gctx.lineWidth=live?3.5:2.5;
                gctx.lineCap='round'; gctx.lineJoin='round';
                gctx.beginPath();
                gctx.moveTo(w.x1,w.y1);
                gctx.lineTo(w.x2,w.y1);
                gctx.lineTo(w.x2,w.y2);
                gctx.stroke();
            });
            // Components
            components.forEach(c=>drawComp(c));
            // Ghost wire
            if(wireMode&&wireStart){
                gctx.setLineDash([6,4]);
                gctx.strokeStyle='rgba(58,255,138,0.7)'; gctx.lineWidth=2;
                gctx.beginPath();
                gctx.moveTo(wireStart.term.x,wireStart.term.y);
                gctx.lineTo(mouseX,wireStart.term.y);
                gctx.lineTo(mouseX,mouseY);
                gctx.stroke(); gctx.setLineDash([]);
            }
        }

        function drawComp(c){
            const isHov=(hoverComp===c);
            gctx.save(); gctx.translate(c.x,c.y);
            const hw=c.w/2,hh=c.h/2;
            if(isHov){gctx.shadowColor=c.color;gctx.shadowBlur=18;}
            gctx.fillStyle=c.color+'22'; gctx.strokeStyle=c.color; gctx.lineWidth=2;
            // Rounded rect (compatible with all browsers)
            gctx.beginPath();
            const r8=8, bx2=-hw, by2=-hh, bw=c.w, bh=c.h;
            gctx.moveTo(bx2+r8,by2); gctx.lineTo(bx2+bw-r8,by2); gctx.quadraticCurveTo(bx2+bw,by2,bx2+bw,by2+r8);
            gctx.lineTo(bx2+bw,by2+bh-r8); gctx.quadraticCurveTo(bx2+bw,by2+bh,bx2+bw-r8,by2+bh);
            gctx.lineTo(bx2+r8,by2+bh); gctx.quadraticCurveTo(bx2,by2+bh,bx2,by2+bh-r8);
            gctx.lineTo(bx2,by2+r8); gctx.quadraticCurveTo(bx2,by2,bx2+r8,by2); gctx.closePath();
            gctx.fill(); gctx.stroke();
            gctx.shadowBlur=0;

            if(c.type==='battery'){
                [[-18,20,'#2ecc71',4],[-9,14,'#aaa',2],[2,20,'#2ecc71',4],[11,14,'#aaa',2]].forEach(([ox,lh,sc,lw])=>{
                    gctx.strokeStyle=sc;gctx.lineWidth=lw;
                    gctx.beginPath();gctx.moveTo(ox,-lh/2);gctx.lineTo(ox,lh/2);gctx.stroke();
                });
                gctx.fillStyle='#2ecc71';gctx.font='bold 10px Outfit'; gctx.textAlign='center';
                gctx.fillText(`${c.voltage}V`,0,hh+14);
                gctx.fillStyle='#fff';gctx.font='10px Outfit';
                gctx.fillText('+',-25,4); gctx.fillText('−',20,4);
            } else if(c.type==='lamp'){
                const br=c.brightness||0;
                if(br>0.05){gctx.shadowColor='#ffc107';gctx.shadowBlur=10+br*35;}
                gctx.strokeStyle=`hsl(${45},100%,${50+br*30}%)`; gctx.lineWidth=2.5;
                gctx.beginPath(); gctx.arc(0,-2,14,0,Math.PI*2); gctx.stroke();
                if(br>0.05){gctx.fillStyle=`rgba(255,220,100,${br*0.5})`;gctx.fill();}
                gctx.beginPath(); gctx.moveTo(-9,-11);gctx.lineTo(9,7); gctx.stroke();
                gctx.beginPath(); gctx.moveTo(9,-11); gctx.lineTo(-9,7); gctx.stroke();
                gctx.shadowBlur=0;
                gctx.fillStyle=c.color; gctx.font='9px Outfit'; gctx.textAlign='center';
                gctx.fillText(`${c.res}Ω`,0,hh+14);
                if(br>0.05){gctx.fillStyle='#fff'; gctx.fillText(`${(br*100).toFixed(0)}%`,0,hh+24);}
            } else if(c.type==='resistor'){
                gctx.strokeStyle=c.color; gctx.lineWidth=2;
                gctx.beginPath(); gctx.moveTo(-hw+4,0);
                for(let i=0;i<7;i++) gctx.lineTo(-hw+4+7*(i+1),(i%2===0?-8:8));
                gctx.lineTo(hw-4,0); gctx.stroke();
                gctx.fillStyle=c.color; gctx.font='9px Outfit'; gctx.textAlign='center';
                gctx.fillText(`${c.res}Ω`,0,hh+14);
            } else if(c.type==='switch'){
                gctx.strokeStyle=c.color; gctx.lineWidth=2.5;
                gctx.beginPath(); gctx.arc(-hw+8,0,4,0,Math.PI*2); gctx.fillStyle=c.color; gctx.fill();
                gctx.beginPath(); gctx.arc(hw-8,0,4,0,Math.PI*2); gctx.fill();
                gctx.beginPath(); gctx.moveTo(-hw+8,0);
                gctx.lineTo(c.closed?hw-8:hw-14, c.closed?0:16); gctx.stroke();
                gctx.fillStyle=c.color; gctx.font='bold 8px Outfit'; gctx.textAlign='center';
                gctx.fillText(c.closed?'CLOSED':'OPEN',0,hh+14);
            } else if(c.type==='ammeter'){
                gctx.strokeStyle=c.color; gctx.lineWidth=2.5;
                gctx.beginPath(); gctx.arc(0,0,16,0,Math.PI*2); gctx.stroke();
                gctx.fillStyle=c.color; gctx.font='bold 13px Outfit'; gctx.textAlign='center'; gctx.fillText('A',0,5);
                if(c.measuredI){ gctx.fillStyle='#fff';gctx.font='8px Outfit';gctx.fillText(`${c.measuredI.toFixed(3)}A`,0,hh+14); }
            } else if(c.type==='voltmeter'){
                gctx.strokeStyle=c.color; gctx.lineWidth=2.5;
                gctx.beginPath(); gctx.arc(0,0,16,0,Math.PI*2); gctx.stroke();
                gctx.fillStyle=c.color; gctx.font='bold 13px Outfit'; gctx.textAlign='center'; gctx.fillText('V',0,5);
                if(c.measuredV){ gctx.fillStyle='#fff';gctx.font='8px Outfit';gctx.fillText(`${c.measuredV.toFixed(2)}V`,0,hh+14); }
            }

            // Terminals
            terminals(c).forEach(t=>{
                gctx.beginPath();
                gctx.arc(t.x-c.x,t.y-c.y,wireMode?7:4,0,Math.PI*2);
                gctx.fillStyle=wireMode?'#3aff8a':c.color; gctx.fill();
            });
            gctx.restore();
        }

        // ---- Events ----
        gc.addEventListener('mousedown', e=>{
            const rect=gc.getBoundingClientRect();
            const mx=e.clientX-rect.left, my=e.clientY-rect.top;

            if(wireMode){
                const hit=hitTerminal(mx,my);
                if(!hit) return;
                if(!wireStart){ wireStart=hit; setStatus(`Wire from ${hit.comp.label} [${hit.term.id}] — click another terminal.`); }
                else {
                    if(hit.comp!==wireStart.comp){
                        wires.push({id:nextId++,c1:wireStart.comp.id,t1:wireStart.term.id,
                            c2:hit.comp.id,t2:hit.term.id,
                            x1:wireStart.term.x,y1:wireStart.term.y,
                            x2:hit.term.x,y2:hit.term.y,current:0});
                        setStatus(`✓ Connected ${wireStart.comp.label} → ${hit.comp.label}`);
                    }
                    wireStart=null;
                }
                draw(); return;
            }

            if(deleteMode){
                const c=hitComp(mx,my);
                if(c){ wires=wires.filter(w=>w.c1!==c.id&&w.c2!==c.id); components=components.filter(x=>x!==c); setStatus(`Deleted ${c.label}.`); draw(); return; }
                const w=hitWire(mx,my);
                if(w){ wires=wires.filter(x=>x!==w); setStatus('Wire deleted.'); draw(); return; }
                return;
            }

            if(selectedType&&COMP_DEFS[selectedType]){
                const sx=snap(mx),sy=snap(my);
                components.push(mkComp(selectedType,sx,sy));
                setStatus(`Placed ${COMP_DEFS[selectedType].label}. Keep placing or switch to Wire mode to connect.`);
                draw(); return;
            }

            const c=hitComp(mx,my);
            if(c&&c.type==='switch'){ c.closed=!c.closed; setStatus(`Switch ${c.closed?'CLOSED ✓':'OPEN ✗'}`); draw(); return; }
            if(c){ dragging=c; dragOffX=mx-c.x; dragOffY=my-c.y; }
        });

        gc.addEventListener('mousemove', e=>{
            const rect=gc.getBoundingClientRect();
            mouseX=e.clientX-rect.left; mouseY=e.clientY-rect.top;
            hoverComp=hitComp(mouseX,mouseY);
            if(dragging){
                dragging.x=snap(mouseX-dragOffX+GRID/2);
                dragging.y=snap(mouseY-dragOffY+GRID/2);
                wires.forEach(w=>{
                    if(w.c1===dragging.id){const t=terminals(dragging).find(t=>t.id===w.t1);if(t){w.x1=t.x;w.y1=t.y;}}
                    if(w.c2===dragging.id){const t=terminals(dragging).find(t=>t.id===w.t2);if(t){w.x2=t.x;w.y2=t.y;}}
                });
            }
            draw();
        });

        gc.addEventListener('mouseup',()=>{ dragging=null; });
        gc.addEventListener('mouseleave',()=>{ dragging=null; mouseX=0; mouseY=0; draw(); });

        // ---- Circuit analysis ----
        function runCircuit(){
            wires.forEach(w=>w.current=0);
            components.forEach(c=>{c.current=0;c.brightness=0;c.measuredI=0;c.measuredV=0;});

            const batteries=components.filter(c=>c.type==='battery');
            if(!batteries.length){ setStatus('⚠️ No battery found!'); return; }

            const cMap={};
            components.forEach(c=>cMap[c.id]=c);

            // Build adjacency graph
            const adj={};
            const edge=(a,b)=>{if(!adj[a])adj[a]=[];adj[a].push(b);};

            components.forEach(c=>{
                if(c.type==='switch'&&!c.closed) return;
                edge(`${c.id}_L`,`${c.id}_R`);
                edge(`${c.id}_R`,`${c.id}_L`);
            });
            wires.forEach(w=>{
                edge(`${w.c1}_${w.t1}`,`${w.c2}_${w.t2}`);
                edge(`${w.c2}_${w.t2}`,`${w.c1}_${w.t1}`);
            });

            let anyLive=false;
            batteries.forEach(bat=>{
                const start=`${bat.id}_R`, end=`${bat.id}_L`;
                const visited=new Set([start]);
                const queue=[[start,[]]];
                let path=null;
                while(queue.length&&!path){
                    const [node,p]=queue.shift();
                    for(const nb of (adj[node]||[])){
                        if(nb===end&&p.length>0){path=[...p,nb];break;}
                        if(!visited.has(nb)){visited.add(nb);queue.push([nb,[...p,nb]]);}
                    }
                }
                if(!path){ setStatus('⚠️ Open circuit — check connections and switch states.'); return; }
                anyLive=true;

                const compIds=new Set(path.map(n=>parseInt(n.split('_')[0])).filter(id=>id!==bat.id));
                let totalR=0;
                compIds.forEach(id=>{
                    const c=cMap[id];
                    if(c) totalR+=(c.res||0.001);
                });
                if(totalR<=0) totalR=0.001;
                const I=bat.voltage/totalR, P=bat.voltage*I;

                compIds.forEach(id=>{
                    const c=cMap[id]; if(!c)return;
                    c.current=I; c.measuredI=I;
                    c.measuredV=I*(c.res||0.001);
                    if(c.type==='lamp'){ const maxP=(bat.voltage*bat.voltage)/(c.res||100); c.brightness=Math.min(1,I*I*(c.res||100)/maxP); }
                });
                wires.forEach(w=>{
                    const n1=`${w.c1}_${w.t1}`, n2=`${w.c2}_${w.t2}`;
                    if(path.includes(n1)||path.includes(n2)) w.current=I;
                });

                setStatus(`✅ Circuit LIVE!`);
                infoBar.innerHTML=`
                    <span>🔋 V = <b style="color:#2ecc71">${bat.voltage}V</b></span>
                    <span>⚡ I = <b style="color:#0dcaf0">${I.toFixed(4)} A</b></span>
                    <span>⚙️ R = <b style="color:#ff6b6b">${totalR.toFixed(1)} Ω</b></span>
                    <span>⚡ P = <b style="color:#ffc107">${P.toFixed(3)} W</b></span>
                    ${Array.from(compIds).filter(id=>cMap[id]?.type==='lamp').map(id=>{const l=cMap[id];return `<span>💡 Lamp: <b style="color:#ffc107">${(l.brightness*100).toFixed(0)}%</b></span>`;}).join('')}
                    ${Array.from(compIds).filter(id=>cMap[id]?.type==='ammeter').map(id=>{const a=cMap[id];return `<span>🔵 A: <b style="color:#0dcaf0">${a.measuredI.toFixed(4)} A</b></span>`;}).join('')}`;
            });
            if(!anyLive) setStatus('⚠️ Open circuit — add a wire to complete the loop.');
            draw();
        }

        // ---- Toolbar ----
        document.getElementById('cb-run').onclick=runCircuit;

        document.getElementById('cb-clear').onclick=()=>{
            components=[];wires=[];wireStart=null;
            infoBar.innerHTML='<span>Build a circuit and press ▶ Run to analyse it.</span>';
            setStatus('Canvas cleared.');draw();
        };

        document.getElementById('cb-example').onclick=()=>{
            components=[];wires=[];nextId=1;
            const bat=mkComp('battery',  GRID*2,GRID*3); bat.voltage=9;
            const sw =mkComp('switch',   GRID*4,GRID*2); sw.closed=true;
            const r1 =mkComp('resistor', GRID*6,GRID*2); r1.res=47;
            const lmp=mkComp('lamp',     GRID*6,GRID*4); lmp.res=68;
            const am =mkComp('ammeter',  GRID*4,GRID*4);
            components.push(bat,sw,r1,lmp,am);
            const mkW=(a,ta,b,tb)=>{
                const tA=terminals(a).find(t=>t.id===ta), tB=terminals(b).find(t=>t.id===tb);
                wires.push({id:nextId++,c1:a.id,t1:ta,c2:b.id,t2:tb,x1:tA.x,y1:tA.y,x2:tB.x,y2:tB.y,current:0});
            };
            mkW(bat,'R',sw,'L'); mkW(sw,'R',r1,'L'); mkW(r1,'R',lmp,'R'); mkW(lmp,'L',am,'R'); mkW(am,'L',bat,'L');
            setStatus('📋 Example loaded! Press ▶ Run.');
            infoBar.innerHTML='<span>Build a circuit and press ▶ Run to analyse it.</span>';
            draw();
        };

        // ---- Palette clicks ----
        simArea.querySelectorAll('.cb-item').forEach(item=>{
            item.addEventListener('click',()=>{
                const type=item.dataset.type;
                simArea.querySelectorAll('.cb-item').forEach(i=>i.style.borderColor='#1558A022');
                if(type==='delete'){
                    deleteMode=!deleteMode;wireMode=false;wireStart=null;selectedType=null;
                    item.style.borderColor=deleteMode?'#dc3545':'#1558A022';
                    gc.style.cursor=deleteMode?'not-allowed':'crosshair';
                    setStatus(deleteMode?'🗑 Delete mode: click component or wire to remove.':'Select a component.');
                } else if(type==='wire'){
                    wireMode=!wireMode;deleteMode=false;wireStart=null;selectedType=null;
                    item.style.borderColor=wireMode?'#3a8aff':'#1a1a2a33';
                    gc.style.cursor=wireMode?'cell':'crosshair';
                    setStatus(wireMode?'〰️ Wire mode: click two terminal dots to connect.':'Select a component.');
                } else {
                    deleteMode=false;wireMode=false;wireStart=null;selectedType=type;
                    item.style.borderColor=COMP_DEFS[type].color;
                    gc.style.cursor='crosshair';
                    setStatus(`📍 Click on the grid to place a ${COMP_DEFS[type].label}.`);
                }
            });
        });

        // Voltage control for battery (double-click)
        gc.addEventListener('dblclick', e=>{
            const rect=gc.getBoundingClientRect();
            const c=hitComp(e.clientX-rect.left,e.clientY-rect.top);
            if(!c) return;
            if(c.type==='battery'){
                const v=parseFloat(prompt(`Set battery voltage (1.5–24 V):`, c.voltage));
                if(!isNaN(v)&&v>=1.5&&v<=24){c.voltage=+v.toFixed(1); draw();}
            } else if(c.type==='resistor'||c.type==='lamp'){
                const r=parseFloat(prompt(`Set resistance (Ω):`,c.res));
                if(!isNaN(r)&&r>0){c.res=+r.toFixed(0); draw();}
            }
        });

        // Animation
        function animate(){
            draw();
            animationId=requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 1: DENSITY OF AN IRREGULAR BODY
    ========================================================= */
    function initDensityIrregularSimulator() {
        simTitle.innerText = "Form 1: Density of an Irregular Body";
        simDesc.innerText = "Determine the mass of a pebble using an electronic balance, then measure its volume via water displacement in a measuring cylinder to calculate density.";
        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Density of an Irregular Solid</h5>
            <p><strong>Aim:</strong> To determine the density of an irregular solid (e.g., a pebble).</p>
            <p><strong>Apparatus:</strong> Measuring cylinder, balance, water, pebble, thread.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Density (ρ) = Mass (m) ÷ Volume (V)</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Measure the mass of the pebble on the electronic balance.</li>
                <li>Fill the measuring cylinder with water and record the initial volume (V₁).</li>
                <li>Tie the pebble with a fine thread and submerge it into the cylinder.</li>
                <li>Record the new water level (V₂). Displaced Volume V = V₂ - V₁.</li>
                <li>Calculate Density = Mass ÷ Displaced Volume.</li>
            </ol>
            <p><strong>Conclusion:</strong> Density is the ratio of mass to volume and can be determined for irregular objects using the displacement method.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Pebble Mass (m: <span id="massVal">45</span> g)</label>
                <input type="range" class="form-range" id="massRange" min="10" max="200" step="1" value="45"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Initial Water Level (V₁: <span id="v1Val">50</span> mL)</label>
                <input type="range" class="form-range" id="v1Range" min="20" max="80" step="1" value="50"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-50" id="submergeBtn"><i class="bi bi-arrow-down-square me-1"></i>Submerge</button>
                <button class="btn btn-outline-secondary w-50" id="resetDensityBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>`;

        let mass = 45;
        let V1 = 50;
        let isSubmerged = false;
        let pebbleY = 0;

        document.getElementById('massRange').oninput = e => {
            mass = +e.target.value;
            document.getElementById('massVal').innerText = mass;
        };
        document.getElementById('v1Range').oninput = e => {
            V1 = +e.target.value;
            document.getElementById('v1Val').innerText = V1;
        };
        document.getElementById('submergeBtn').onclick = () => {
            isSubmerged = !isSubmerged;
            document.getElementById('submergeBtn').innerHTML = isSubmerged ? 
                '<i class="bi bi-arrow-up-square me-1"></i>Lift Out' : 
                '<i class="bi bi-arrow-down-square me-1"></i>Submerge';
        };
        document.getElementById('resetDensityBtn').onclick = () => {
            mass = 45; V1 = 50; isSubmerged = false; pebbleY = 0;
            document.getElementById('massRange').value = 45; document.getElementById('massVal').innerText = 45;
            document.getElementById('v1Range').value = 50; document.getElementById('v1Val').innerText = 50;
            document.getElementById('submergeBtn').innerHTML = '<i class="bi bi-arrow-down-square me-1"></i>Submerge';
        };

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            const pebbleVolume = mass / 2.5; // cm3 (mL)
            const V2 = V1 + (isSubmerged ? pebbleVolume : 0);
            const currentVolumeDisplay = isSubmerged ? V2 : V1;

            const targetPebbleY = isSubmerged ? 1 : 0;
            pebbleY += (targetPebbleY - pebbleY) * 0.1;

            const W = canvas.width, H = canvas.height;

            // Background table
            ctx.fillStyle = "#1e222a";
            ctx.fillRect(0, 0, W, H);
            ctx.fillStyle = "#2a303c";
            ctx.fillRect(0, H - 40, W, 40);

            // ---- LEFT SIDE: Electronic Balance ----
            const balX = W * 0.25, balY = H - 100, balW = 160, balH = 60;
            ctx.fillStyle = "#343a40";
            ctx.fillRect(balX - balW/2, balY, balW, balH);
            ctx.strokeStyle = "#495057"; ctx.lineWidth = 2;
            ctx.strokeRect(balX - balW/2, balY, balW, balH);

            ctx.fillStyle = "#adb5bd";
            ctx.fillRect(balX - balW/2 + 10, balY - 10, balW - 20, 10);

            ctx.fillStyle = "#0f2b1d";
            ctx.fillRect(balX - 50, balY + 15, 100, 30);
            ctx.fillStyle = "#00ff66";
            ctx.font = "bold 18px monospace";
            ctx.textAlign = "center";
            ctx.fillText(`${(isSubmerged ? 0 : mass).toFixed(1)} g`, balX, balY + 37);

            if (pebbleY < 0.95) {
                const alpha = 1 - pebbleY;
                ctx.save();
                ctx.globalAlpha = alpha;
                ctx.fillStyle = "#6c757d";
                ctx.beginPath();
                ctx.ellipse(balX, balY - 20, 22, 14, 0.2, 0, Math.PI * 2);
                ctx.fill();
                ctx.strokeStyle = "#fff"; ctx.lineWidth = 1.5; ctx.stroke();
                ctx.fillStyle = "#e0e0e0";
                ctx.font = "bold 11px Outfit";
                ctx.fillText("Pebble", balX, balY - 25);
                ctx.restore();
            }

            // ---- RIGHT SIDE: Graduated Measuring Cylinder ----
            const cylX = W * 0.7, cylY = H - 300, cylW = 75, cylH = 240;

            ctx.fillStyle = "rgba(255,255,255,0.08)";
            ctx.fillRect(cylX - cylW/2, cylY, cylW, cylH);
            ctx.strokeStyle = "rgba(255,255,255,0.6)"; ctx.lineWidth = 3;
            ctx.strokeRect(cylX - cylW/2, cylY, cylW, cylH);

            ctx.fillStyle = "#495057";
            ctx.fillRect(cylX - cylW/2 - 15, cylY + cylH, cylW + 30, 15);

            const waterHeightPx = (currentVolumeDisplay / 100) * (cylH - 30);
            const waterTopY = (cylY + cylH) - waterHeightPx;

            const waterGrad = ctx.createLinearGradient(cylX, waterTopY, cylX, cylY + cylH);
            waterGrad.addColorStop(0, "rgba(13, 202, 240, 0.7)");
            waterGrad.addColorStop(1, "rgba(13, 110, 253, 0.85)");
            ctx.fillStyle = waterGrad;
            ctx.fillRect(cylX - cylW/2 + 2, waterTopY, cylW - 4, (cylY + cylH) - waterTopY);

            ctx.strokeStyle = "#0dcaf0"; ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(cylX - cylW/2 + 2, waterTopY);
            ctx.quadraticCurveTo(cylX, waterTopY + 4, cylX + cylW/2 - 2, waterTopY);
            ctx.stroke();

            ctx.fillStyle = "#fff"; ctx.font = "10px Outfit"; ctx.textAlign = "left";
            for (let v = 0; v <= 100; v += 10) {
                const markY = (cylY + cylH) - (v / 100) * (cylH - 30);
                ctx.strokeStyle = "rgba(255,255,255,0.5)"; ctx.lineWidth = (v % 20 === 0) ? 2 : 1;
                ctx.beginPath();
                ctx.moveTo(cylX - cylW/2 + 2, markY);
                ctx.lineTo(cylX - cylW/2 + (v % 20 === 0 ? 16 : 10), markY);
                ctx.stroke();
                if (v % 20 === 0) {
                    ctx.fillText(`${v}mL`, cylX - cylW/2 + 18, markY + 3);
                }
            }

            if (pebbleY > 0.05) {
                ctx.save();
                ctx.globalAlpha = pebbleY;
                const subPebbleY = (cylY + cylH) - 30;

                ctx.strokeStyle = "#ffc107"; ctx.lineWidth = 1.5;
                ctx.beginPath();
                ctx.moveTo(cylX, cylY - 40);
                ctx.lineTo(cylX, subPebbleY);
                ctx.stroke();

                ctx.fillStyle = "#6c757d";
                ctx.beginPath();
                ctx.ellipse(cylX, subPebbleY, 20, 13, 0.1, 0, Math.PI * 2);
                ctx.fill();
                ctx.strokeStyle = "#fff"; ctx.lineWidth = 1.5; ctx.stroke();
                ctx.restore();
            }

            // Dashboard
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 280, 165);
            ctx.strokeStyle = "rgba(0,255,102,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 280, 165);

            ctx.fillStyle = "#00ff66"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Displacement Measurement", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Pebble Mass (m) = ${mass.toFixed(1)} g`, 35, 70);
            ctx.fillText(`Initial Water Vol (V₁) = ${V1.toFixed(1)} mL`, 35, 90);
            ctx.fillText(`Final Water Vol (V₂) = ${V2.toFixed(1)} mL`, 35, 110);
            ctx.fillText(`Displaced Vol (V = V₂-V₁) = ${(V2 - V1).toFixed(1)} cm³`, 35, 130);

            const calculatedDensity = (V2 > V1) ? (mass / (V2 - V1)).toFixed(2) : "---";
            ctx.fillStyle = "#ffc107"; ctx.font = "bold 14px Outfit";
            ctx.fillText(`Density (ρ) = ${calculatedDensity} g/cm³`, 35, 160);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 2: DEMONSTRATING MAGNETIC FORCE
    ========================================================= */
    function initMagneticForceSimulator() {
        simTitle.innerText = "Form 1: Demonstrating Magnetic Force";
        simDesc.innerText = "Observe attractive forces exerted by a magnet on iron paper clips and visualize magnetic field lines using iron filings.";
        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Demonstrating Magnetic Force</h5>
            <p><strong>Aim:</strong> To show that magnets exert a force on magnetic materials.</p>
            <p><strong>Apparatus:</strong> Magnet, iron filings, iron nails or paper clips.</p>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Bring a magnet close to iron objects and observe the attraction force.</li>
                <li>Vary the distance to see how magnetic force weakens with distance.</li>
                <li>Sprinkle iron filings around a magnet to observe the magnetic field lines.</li>
            </ol>
            <p><strong>Conclusion:</strong> Magnets exert attractive forces on magnetic materials and produce magnetic fields.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Magnet Distance (d: <span id="distVal">8</span> cm)</label>
                <input type="range" class="form-range" id="distRange" min="1" max="15" step="0.5" value="8"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Magnet Strength</label>
                <input type="range" class="form-range" id="strengthRange" min="1" max="5" step="1" value="3"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-50" id="filingsBtn"><i class="bi bi-eye me-1"></i>Toggle Filings</button>
                <button class="btn btn-outline-secondary w-50" id="resetMagBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>`;

        let dist = 8;
        let strength = 3;
        let showFilings = true;

        document.getElementById('distRange').oninput = e => {
            dist = +e.target.value;
            document.getElementById('distVal').innerText = dist;
        };
        document.getElementById('strengthRange').oninput = e => strength = +e.target.value;
        document.getElementById('filingsBtn').onclick = () => showFilings = !showFilings;
        document.getElementById('resetMagBtn').onclick = () => {
            dist = 8; strength = 3; showFilings = true;
            document.getElementById('distRange').value = 8; document.getElementById('distVal').innerText = 8;
            document.getElementById('strengthRange').value = 3;
        };

        const filings = [];
        for (let i = 0; i < 350; i++) {
            filings.push({
                x: (Math.random() - 0.5) * 500,
                y: (Math.random() - 0.5) * 260,
                len: 4 + Math.random() * 6
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#12161f";
            ctx.fillRect(0, 0, W, H);

            const magW = 160, magH = 50;
            const magX = W * 0.35 - magW/2, magY = H/2 - magH/2;

            ctx.fillStyle = "#dc3545";
            ctx.fillRect(magX, magY, magW/2, magH);
            ctx.fillStyle = "#fff"; ctx.font = "bold 20px Outfit"; ctx.textAlign = "center";
            ctx.fillText("N", magX + magW/4, magY + 32);

            ctx.fillStyle = "#0d6efd";
            ctx.fillRect(magX + magW/2, magY, magW/2, magH);
            ctx.fillStyle = "#fff";
            ctx.fillText("S", magX + 3*magW/4, magY + 32);

            ctx.strokeStyle = "#ffffff"; ctx.lineWidth = 2;
            ctx.strokeRect(magX, magY, magW, magH);

            if (showFilings) {
                ctx.lineWidth = 1;
                filings.forEach(f => {
                    const fx = magX + magW/2 + f.x;
                    const fy = magY + magH/2 + f.y;

                    const nX = magX + magW/4, nY = magY + magH/2;
                    const sX = magX + 3*magW/4, sY = magY + magH/2;

                    const r1x = fx - nX, r1y = fy - nY;
                    const r1 = Math.sqrt(r1x*r1x + r1y*r1y) || 1;
                    const r2x = fx - sX, r2y = fy - sY;
                    const r2 = Math.sqrt(r2x*r2x + r2y*r2y) || 1;

                    const Bx = (r1x / (r1*r1*r1)) - (r2x / (r2*r2*r2));
                    const By = (r1y / (r1*r1*r1)) - (r2y / (r2*r2*r2));
                    const angle = Math.atan2(By, Bx);

                    const alpha = Math.min(1, Math.max(0.15, (strength * 200) / (r1 + r2)));
                    ctx.strokeStyle = `rgba(200, 210, 225, ${alpha})`;
                    ctx.beginPath();
                    ctx.moveTo(fx - Math.cos(angle)*f.len, fy - Math.sin(angle)*f.len);
                    ctx.lineTo(fx + Math.cos(angle)*f.len, fy + Math.sin(angle)*f.len);
                    ctx.stroke();
                });
            }

            const distPx = dist * 25;
            const clipTargetX = magX + magW + distPx;

            const maxForceDistance = 6;
            const forceStrength = (strength * 20) / (dist * dist);
            const isAttracted = dist <= maxForceDistance;

            const clipX = isAttracted ? magX + magW + 5 : clipTargetX;

            for (let i = 0; i < 4; i++) {
                const cy = magY + 5 + i * 12;
                ctx.strokeStyle = isAttracted ? "#ffc107" : "#adb5bd";
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.arc(clipX + (i % 2 === 0 ? 0 : 5), cy, 8, 0, Math.PI * 2);
                ctx.stroke();
            }

            if (isAttracted) {
                ctx.strokeStyle = "#00ff66"; ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.moveTo(clipTargetX, magY + magH/2);
                ctx.lineTo(magX + magW + 15, magY + magH/2);
                ctx.stroke();
                ctx.fillStyle = "#00ff66";
                ctx.beginPath();
                ctx.moveTo(magX + magW + 10, magY + magH/2);
                ctx.lineTo(magX + magW + 25, magY + magH/2 - 7);
                ctx.lineTo(magX + magW + 25, magY + magH/2 + 7);
                ctx.closePath();
                ctx.fill();
            }

            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 280, 120);
            ctx.strokeStyle = "rgba(13,202,240,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 280, 120);

            ctx.fillStyle = "#0dcaf0"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Magnetic Force Analysis", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Separation Distance: ${dist.toFixed(1)} cm`, 35, 70);
            ctx.fillText(`Relative Field Force: ${forceStrength.toFixed(2)} N`, 35, 90);

            ctx.fillStyle = isAttracted ? "#00ff66" : "#ffc107"; ctx.font = "bold 13px Outfit";
            ctx.fillText(`Status: ${isAttracted ? "MAGNETIC ATTRACTION ACTING!" : "Weak field range"}`, 35, 115);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 3: DEMONSTRATING ELECTROSTATIC FORCE
    ========================================================= */
    function initElectrostaticForceSimulator() {
        simTitle.innerText = "Form 1: Demonstrating Electrostatic Force";
        simDesc.innerText = "Rub a plastic ruler with dry hair or cloth to accumulate static charge, then bring it near small paper pieces to observe electrostatic attraction.";
        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Demonstrating Electrostatic Force</h5>
            <p><strong>Aim:</strong> To demonstrate electrostatic attraction.</p>
            <p><strong>Apparatus:</strong> Plastic ruler or pen, dry hair or cloth, small pieces of paper.</p>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Place small paper scraps on a flat surface.</li>
                <li>Rub the plastic ruler with dry hair/cloth to generate static electricity.</li>
                <li>Bring the charged ruler near the paper bits without touching them.</li>
            </ol>
            <p><strong>Conclusion:</strong> A charged object attracts light objects due to electrostatic force.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-warning w-100 fw-bold" id="rubBtn"><i class="bi bi-lightning-fill me-1"></i>Rub Ruler (Charge Up)</button>
            </div>
            <div class="col-md-4"><label class="form-label fw-bold">Ruler Height (h: <span id="hVal">8</span> cm)</label>
                <input type="range" class="form-range" id="hRange" min="1" max="12" step="0.5" value="8"></div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="resetElecBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Discharge / Reset</button>
            </div>`;

        let charge = 0;
        let heightCm = 8;

        document.getElementById('rubBtn').onclick = () => {
            charge = Math.min(100, charge + 25);
        };
        document.getElementById('hRange').oninput = e => {
            heightCm = +e.target.value;
            document.getElementById('hVal').innerText = heightCm;
        };
        document.getElementById('resetElecBtn').onclick = () => {
            charge = 0; heightCm = 8;
            document.getElementById('hRange').value = 8; document.getElementById('hVal').innerText = 8;
        };

        const paperBits = [];
        for (let i = 0; i < 25; i++) {
            paperBits.push({
                x: 180 + Math.random() * 240,
                baseY: 280,
                currentY: 280,
                size: 6 + Math.random() * 6,
                angle: Math.random() * Math.PI,
                stuck: false
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#1b1e27";
            ctx.fillRect(0, 0, W, H);
            ctx.fillStyle = "#2b303d";
            ctx.fillRect(0, 280, W, H - 280);

            const rulerY = 280 - (heightCm * 18);

            const rulerX = 140, rulerW = 320, rulerH = 35;
            ctx.fillStyle = "rgba(13, 202, 240, 0.45)";
            ctx.fillRect(rulerX, rulerY, rulerW, rulerH);
            ctx.strokeStyle = "#0dcaf0"; ctx.lineWidth = 2;
            ctx.strokeRect(rulerX, rulerY, rulerW, rulerH);

            ctx.fillStyle = "#ffffff"; ctx.font = "9px Outfit";
            for (let cm = 0; cm <= 30; cm++) {
                const mx = rulerX + (cm / 30) * rulerW;
                ctx.strokeStyle = "#ffffff"; ctx.lineWidth = cm % 5 === 0 ? 2 : 1;
                ctx.beginPath();
                ctx.moveTo(mx, rulerY);
                ctx.lineTo(mx, rulerY + (cm % 5 === 0 ? 12 : 6));
                ctx.stroke();
            }

            if (charge > 0) {
                ctx.fillStyle = "#ffc107"; ctx.font = "bold 13px Outfit";
                const numMinus = Math.floor(charge / 5);
                for (let i = 0; i < numMinus; i++) {
                    const cx = rulerX + 15 + (i * (rulerW - 30) / numMinus);
                    ctx.fillText("-", cx, rulerY + 28);
                }
            }

            const attractForce = (charge * 2.5) / (heightCm * heightCm);
            const canAttract = attractForce > 0.8;

            paperBits.forEach(p => {
                if (canAttract) {
                    const targetY = rulerY + rulerH + 2;
                    p.currentY += (targetY - p.currentY) * 0.15;
                    p.stuck = Math.abs(p.currentY - targetY) < 5;
                } else {
                    p.currentY += (p.baseY - p.currentY) * 0.2;
                    p.stuck = false;
                }

                ctx.save();
                ctx.translate(p.x, p.currentY);
                ctx.rotate(p.angle);
                ctx.fillStyle = "#f8f9fa";
                ctx.fillRect(-p.size/2, -p.size/2, p.size, p.size);
                ctx.strokeStyle = "#adb5bd"; ctx.lineWidth = 1;
                ctx.strokeRect(-p.size/2, -p.size/2, p.size, p.size);
                ctx.restore();
            });

            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 290, 125);
            ctx.strokeStyle = "rgba(255,193,7,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 290, 125);

            ctx.fillStyle = "#ffc107"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Electrostatic Field Monitor", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Accumulated Charge: ${charge}%`, 35, 70);
            ctx.fillText(`Ruler Distance: ${heightCm.toFixed(1)} cm`, 35, 90);

            ctx.fillStyle = canAttract ? "#00ff66" : "#0dcaf0"; ctx.font = "bold 13px Outfit";
            ctx.fillText(`Attraction: ${canAttract ? "FORCE OVERCOMES GRAVITY!" : "Rub ruler to increase charge"}`, 35, 118);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 4: INVESTIGATING HOOKE'S LAW
    ========================================================= */
    function initHookesLawSimulator() {
        simTitle.innerText = "Form 1: Investigating Hooke's Law";
        simDesc.innerText = "Suspend slotted masses from a spring, measure the extension, and observe the linear relationship F = k × x on a live graph.";
        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Investigating Hooke's Law</h5>
            <p><strong>Aim:</strong> To investigate the relationship between force and extension.</p>
            <p><strong>Apparatus:</strong> Spring, stand, masses, ruler.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Force (F) = Spring Constant (k) × Extension (x)</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Suspend the spring vertically from a stand clamp and note initial length.</li>
                <li>Add masses one at a time and measure extension after each addition.</li>
                <li>Plot Force vs Extension to determine spring constant k.</li>
            </ol>
            <p><strong>Conclusion:</strong> The extension of a spring is directly proportional to the applied force within its elastic limit.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Added Mass (m: <span id="hookeMassVal">200</span> g)</label>
                <input type="range" class="form-range" id="hookeMassRange" min="0" max="500" step="50" value="200"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Spring Stiffness (k: <span id="kVal">25</span> N/m)</label>
                <input type="range" class="form-range" id="kRange" min="10" max="50" step="5" value="25"></div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="resetHookeBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>`;

        let massG = 200;
        let kNm = 25;

        document.getElementById('hookeMassRange').oninput = e => {
            massG = +e.target.value;
            document.getElementById('hookeMassVal').innerText = massG;
        };
        document.getElementById('kRange').oninput = e => {
            kNm = +e.target.value;
            document.getElementById('kVal').innerText = kNm;
        };
        document.getElementById('resetHookeBtn').onclick = () => {
            massG = 200; kNm = 25;
            document.getElementById('hookeMassRange').value = 200; document.getElementById('hookeMassVal').innerText = 200;
            document.getElementById('kRange').value = 25; document.getElementById('kVal').innerText = 25;
        };

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#181b22";
            ctx.fillRect(0, 0, W, H);

            const forceN = (massG / 1000) * 9.8;
            const extM = forceN / kNm;
            const extCm = extM * 100;
            const extPx = extM * 400;

            const standX = 140, standY = 40, standH = H - 60;
            ctx.fillStyle = "#495057";
            ctx.fillRect(standX - 60, H - 20, 120, 15);
            ctx.fillRect(standX - 5, standY, 10, standH);
            ctx.fillRect(standX - 5, standY, 80, 12);

            const rulerX = standX + 85, rulerY = standY + 20, rulerH = 260;
            ctx.fillStyle = "#f8f9fa";
            ctx.fillRect(rulerX, rulerY, 25, rulerH);
            ctx.strokeStyle = "#343a40"; ctx.lineWidth = 1;
            ctx.strokeRect(rulerX, rulerY, 25, rulerH);

            ctx.fillStyle = "#000"; ctx.font = "8px Outfit"; ctx.textAlign = "left";
            for (let cm = 0; cm <= 25; cm += 1) {
                const ry = rulerY + (cm / 25) * (rulerH - 10);
                ctx.beginPath();
                ctx.moveTo(rulerX, ry);
                ctx.lineTo(rulerX + (cm % 5 === 0 ? 10 : 5), ry);
                ctx.stroke();
                if (cm % 5 === 0) {
                    ctx.fillText(`${cm}`, rulerX + 12, ry + 3);
                }
            }

            const springX = standX + 50;
            const initialSpringLen = 70;
            const totalSpringLen = initialSpringLen + extPx;
            const coils = 14;

            ctx.strokeStyle = "#00ff66"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(springX, standY + 12);

            for (let i = 0; i <= coils; i++) {
                const cy = standY + 12 + (i / coils) * totalSpringLen;
                const cx = springX + (i % 2 === 0 ? -12 : 12);
                ctx.lineTo(cx, cy);
            }
            ctx.lineTo(springX, standY + 12 + totalSpringLen);
            ctx.stroke();

            const massY = standY + 12 + totalSpringLen;
            if (massG > 0) {
                const massH = Math.min(60, 15 + (massG / 500) * 45);
                ctx.fillStyle = "#ffc107";
                ctx.fillRect(springX - 18, massY, 36, massH);
                ctx.strokeStyle = "#fff"; ctx.lineWidth = 2;
                ctx.strokeRect(springX - 18, massY, 36, massH);

                ctx.fillStyle = "#000"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
                ctx.fillText(`${massG}g`, springX, massY + massH/2 + 4);
            }

            ctx.strokeStyle = "#dc3545"; ctx.lineWidth = 2;
            ctx.setLineDash([3, 3]);
            ctx.beginPath();
            ctx.moveTo(springX, massY);
            ctx.lineTo(rulerX, massY);
            ctx.stroke();
            ctx.setLineDash([]);

            const gX = W * 0.55, gY = 50, gW = W * 0.38, gH = 180;
            ctx.fillStyle = "rgba(0,0,0,0.5)";
            ctx.fillRect(gX, gY, gW, gH);
            ctx.strokeStyle = "rgba(255,255,255,0.2)"; ctx.lineWidth = 1;
            ctx.strokeRect(gX, gY, gW, gH);

            ctx.strokeStyle = "#fff"; ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(gX + 35, gY + 10);
            ctx.lineTo(gX + 35, gY + gH - 25);
            ctx.lineTo(gX + gW - 10, gY + gH - 25);
            ctx.stroke();

            ctx.fillStyle = "#fff"; ctx.font = "10px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Extension x (cm)", gX + gW/2 + 10, gY + gH - 8);
            ctx.save();
            ctx.translate(gX + 12, gY + gH/2);
            ctx.rotate(-Math.PI/2);
            ctx.fillText("Force F (N)", 0, 0);
            ctx.restore();

            ctx.strokeStyle = "#0dcaf0"; ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(gX + 35, gY + gH - 25);
            const lineMaxExtCm = 20;
            const lineMaxForceN = (lineMaxExtCm / 100) * kNm;
            const endPlotX = gX + 35 + (gW - 50);
            const endPlotY = (gY + gH - 25) - Math.min(gH - 40, (lineMaxForceN / 5) * (gH - 40));
            ctx.lineTo(endPlotX, endPlotY);
            ctx.stroke();

            const currPlotX = gX + 35 + Math.min(gW - 50, (extCm / lineMaxExtCm) * (gW - 50));
            const currPlotY = (gY + gH - 25) - Math.min(gH - 40, (forceN / 5) * (gH - 40));
            ctx.fillStyle = "#ffc107";
            ctx.beginPath();
            ctx.arc(currPlotX, currPlotY, 6, 0, Math.PI * 2);
            ctx.fill();

            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(gX, gY + gH + 10, gW, 80);
            ctx.strokeStyle = "rgba(0,255,102,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(gX, gY + gH + 10, gW, 80);

            ctx.fillStyle = "#00ff66"; ctx.font = "bold 13px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Hooke's Law Calculations", gX + 15, gY + gH + 30);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Applied Force (F) = ${forceN.toFixed(2)} N`, gX + 15, gY + gH + 50);
            ctx.fillText(`Measured Extension (x) = ${extCm.toFixed(1)} cm (${extM.toFixed(3)} m)`, gX + 15, gY + gH + 70);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 5: ENERGY TRANSFORMATION
    ========================================================= */
    function initEnergyTransformationSimulator() {
        simTitle.innerText = "Form 1: Energy Transformation";
        simDesc.innerHTML = "Step through the experiment: watch Electrical → Mechanical energy conversion in a DC motor with a live Sankey chart, efficiency meter, and self-test quiz.";

        theoryContainer.innerHTML = `
            <h5>⚡ Theory: Energy Transformation</h5>
            <p><strong>Energy cannot be created or destroyed</strong> (Law of Conservation of Energy). It can only be <em>converted</em> from one form to another.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3 text-center" style="font-size:0.95rem">
                Electrical Energy → Mechanical Energy + Heat (lost)
            </div>
            <table class="table table-sm table-dark table-bordered mb-2">
                <thead><tr><th>Energy Form</th><th>In This Experiment</th><th>Example</th></tr></thead>
                <tbody>
                    <tr><td>⚡ Electrical</td><td>From battery (V × I)</td><td>Wall socket → lamp</td></tr>
                    <tr><td>⚙️ Mechanical</td><td>Rotor spins → lifts load</td><td>Motor → fan</td></tr>
                    <tr><td>🔥 Heat (waste)</td><td>Coil resistance</td><td>Phone charger warmth</td></tr>
                </tbody>
            </table>
            <p class="mb-1"><strong>Key Formula:</strong> Efficiency = (Useful Output Energy / Total Input Energy) × 100%</p>
            <p><strong>Aim:</strong> Investigate how electrical energy from a battery is converted to mechanical energy by an electric motor lifting a load.</p>
            <hr>
            <div id="quiz-area" class="mt-2"></div>
        `;

        controlsContainer.innerHTML = `
            <div class="col-md-3">
                <label class="form-label fw-bold">Voltage (V: <span id="eVoltVal">9.0</span> V)</label>
                <input type="range" class="form-range" id="eVoltRange" min="0" max="12" step="0.5" value="9.0">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold">Load Mass (<span id="eLoadVal">200</span> g)</label>
                <input type="range" class="form-range" id="eLoadRange" min="50" max="500" step="25" value="200">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-grad w-100" id="ePowerBtn"><i class="bi bi-power me-1"></i>Power ON</button>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="eResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-outline-warning w-100" onclick="showQuiz()"><i class="bi bi-patch-question me-1"></i>Self-Test</button>
            </div>
            <div class="col-12 mt-2">
                <div class="d-flex gap-2 flex-wrap" id="step-badges">
                    <span class="badge bg-primary" id="step-1">Step 1: Set Voltage</span>
                    <span class="badge bg-secondary" id="step-2">Step 2: Set Load</span>
                    <span class="badge bg-secondary" id="step-3">Step 3: Power ON</span>
                    <span class="badge bg-secondary" id="step-4">Step 4: Watch Energy Flow</span>
                    <span class="badge bg-secondary" id="step-5">Step 5: Self-Test ✓</span>
                </div>
            </div>
        `;

        let voltage = 9.0, loadG = 200, isOn = true;
        let angleRotor = 0, loadHeightPx = 0;
        let step = 1;

        function advanceStep(n) {
            if (n > step) {
                step = n;
                document.querySelectorAll('#step-badges .badge').forEach((b, i) => {
                    if (i < step) { b.className = 'badge bg-success'; }
                    else if (i === step) { b.className = 'badge bg-primary'; }
                    else { b.className = 'badge bg-secondary'; }
                });
            }
        }

        document.getElementById('eVoltRange').oninput = e => {
            voltage = +e.target.value;
            document.getElementById('eVoltVal').innerText = voltage.toFixed(1);
            advanceStep(1);
        };
        document.getElementById('eLoadRange').oninput = e => {
            loadG = +e.target.value;
            document.getElementById('eLoadVal').innerText = loadG;
            advanceStep(2);
        };
        document.getElementById('ePowerBtn').onclick = () => {
            isOn = !isOn;
            document.getElementById('ePowerBtn').innerHTML = isOn
                ? '<i class="bi bi-power me-1"></i>Power ON'
                : '<i class="bi bi-power me-1"></i>Power OFF';
            document.getElementById('ePowerBtn').className = isOn ? 'btn btn-grad w-100' : 'btn btn-danger w-100';
            advanceStep(3);
        };
        document.getElementById('eResetBtn').onclick = () => {
            voltage = 9.0; loadG = 200; isOn = true; loadHeightPx = 0; step = 0;
            document.getElementById('eVoltRange').value = 9.0; document.getElementById('eVoltVal').innerText = '9.0';
            document.getElementById('eLoadRange').value = 200; document.getElementById('eLoadVal').innerText = 200;
            document.getElementById('ePowerBtn').innerHTML = '<i class="bi bi-power me-1"></i>Power ON';
            document.getElementById('ePowerBtn').className = 'btn btn-grad w-100';
            advanceStep(0);
        };

        window.showQuiz = function() {
            advanceStep(5);
            const qa = document.getElementById('quiz-area');
            qa.innerHTML = `
                <div class="card bg-dark border-warning mt-2 p-3">
                    <h6 class="text-warning">🧠 Self-Test Quiz</h6>
                    <div class="mb-2">
                        <p class="mb-1"><strong>Q1.</strong> What energy conversion happens in an electric motor?</p>
                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">A. Chemical → Electrical</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'correct')">B. Electrical → Mechanical</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">C. Light → Heat</button>
                        </div>
                    </div>
                    <div class="mb-2">
                        <p class="mb-1"><strong>Q2.</strong> What happens to the energy that is "lost" in a motor?</p>
                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">A. It disappears</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'correct')">B. It converts to heat</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">C. It becomes light</button>
                        </div>
                    </div>
                    <div class="mb-2">
                        <p class="mb-1"><strong>Q3.</strong> If input = 100 J and useful output = 75 J, what is the efficiency?</p>
                        <div class="d-flex flex-column gap-1">
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">A. 25%</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'correct')">B. 75%</button>
                            <button class="btn btn-sm btn-outline-light quiz-opt" onclick="quizAnswer(this,'wrong')">C. 100%</button>
                        </div>
                    </div>
                    <div id="quiz-feedback" class="mt-2"></div>
                </div>`;
        };

        window.quizAnswer = function(btn, result) {
            btn.className = result === 'correct'
                ? 'btn btn-sm btn-success quiz-opt'
                : 'btn btn-sm btn-danger quiz-opt';
            const fb = document.getElementById('quiz-feedback');
            if (result === 'correct') {
                fb.innerHTML = '<div class="alert alert-success py-1 mb-0">✅ Correct! Well done!</div>';
            } else {
                fb.innerHTML = '<div class="alert alert-danger py-1 mb-0">❌ Not quite — try again! Read the theory above.</div>';
            }
        };

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            // Background
            ctx.fillStyle = "#0f111a";
            ctx.fillRect(0, 0, W, H);

            const speed = isOn ? (voltage / 12) * Math.max(0.05, 1 - (loadG / 800)) * 0.32 : 0;
            angleRotor += speed;
            if (isOn && voltage > 0) {
                loadHeightPx = Math.min(H * 0.45, loadHeightPx + speed * 14);
                if (loadHeightPx >= H * 0.44) advanceStep(4);
            }

            const inputPower = isOn ? (voltage * voltage) / 10 : 0;
            const mechWork = (loadG / 1000) * 9.8 * (loadHeightPx / 380);
            const heatWaste = inputPower * 0.15;
            const efficiency = inputPower > 0 ? Math.min(100, ((mechWork * 10) / (inputPower * 0.5 + 0.01)) * 100) : 0;

            // ---- BATTERY ----
            const batX = 40, batY = H * 0.35;
            ctx.fillStyle = "#343a40"; ctx.fillRect(batX, batY, 55, 80);
            ctx.strokeStyle = "#adb5bd"; ctx.lineWidth = 2; ctx.strokeRect(batX, batY, 55, 80);
            ctx.fillStyle = "#dc3545"; ctx.fillRect(batX + 10, batY - 10, 10, 10);
            ctx.fillStyle = "#0d6efd"; ctx.fillRect(batX + 35, batY - 10, 10, 10);
            ctx.fillStyle = "#fff"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
            ctx.fillText("+", batX + 15, batY - 13);
            ctx.fillText("−", batX + 40, batY - 13);
            ctx.fillText(`${voltage.toFixed(1)}V`, batX + 27, batY + 48);
            ctx.fillStyle = "#ffc107"; ctx.font = "10px Outfit";
            ctx.fillText("BATTERY", batX + 27, batY + 65);

            // ---- ANIMATED ELECTRON FLOW along wire ----
            const wireY = batY + 10;
            const motorX = W * 0.42, motorY = H * 0.42;
            const flowT = Date.now() / 600;
            if (isOn && voltage > 0) {
                for (let i = 0; i < 6; i++) {
                    const t = ((flowT + i * 0.18) % 1);
                    const ex = batX + 55 + t * (motorX - batX - 55 - 40);
                    ctx.fillStyle = "#00ffcc";
                    ctx.beginPath(); ctx.arc(ex, wireY + 5, 4, 0, Math.PI * 2); ctx.fill();
                }
            }

            // ---- WIRES ----
            ctx.strokeStyle = isOn && voltage > 0 ? "#00ff66" : "#6c757d"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(batX + 15, batY - 10);
            ctx.lineTo(batX + 15, wireY); ctx.lineTo(motorX - 42, wireY); ctx.lineTo(motorX - 42, motorY);
            ctx.moveTo(batX + 40, batY - 10);
            ctx.lineTo(batX + 40, H * 0.75); ctx.lineTo(motorX, H * 0.75); ctx.lineTo(motorX, motorY + 42);
            ctx.stroke();

            // ---- MOTOR BODY ----
            const mR = 42;
            ctx.fillStyle = "#2c3240";
            ctx.beginPath(); ctx.arc(motorX, motorY, mR, 0, Math.PI * 2); ctx.fill();
            ctx.strokeStyle = isOn ? "#00ff66" : "#555"; ctx.lineWidth = 3; ctx.stroke();

            // Rotor
            ctx.save();
            ctx.translate(motorX, motorY);
            ctx.rotate(angleRotor);
            ctx.strokeStyle = "#ffc107"; ctx.lineWidth = 4;
            ctx.beginPath();
            ctx.moveTo(-mR + 8, 0); ctx.lineTo(mR - 8, 0);
            ctx.moveTo(0, -mR + 8); ctx.lineTo(0, mR - 8);
            ctx.stroke();
            ctx.restore();

            ctx.fillStyle = "#fff"; ctx.font = "bold 12px Outfit"; ctx.textAlign = "center";
            ctx.fillText("DC MOTOR", motorX, motorY - mR - 8);
            if (isOn) {
                ctx.fillStyle = "#00ff66"; ctx.font = "10px Outfit";
                ctx.fillText(`⚙ ${(speed * 200).toFixed(0)} RPM`, motorX, motorY + mR + 14);
            }

            // ---- SPOOL ----
            const spoolX = motorX + 120, spoolY = motorY;
            ctx.strokeStyle = "#adb5bd"; ctx.lineWidth = 5;
            ctx.beginPath(); ctx.moveTo(motorX + mR, spoolY); ctx.lineTo(spoolX - 18, spoolY); ctx.stroke();
            ctx.fillStyle = "#ffc107";
            ctx.beginPath(); ctx.arc(spoolX, spoolY, 18, 0, Math.PI * 2); ctx.fill();
            ctx.strokeStyle = "#fff"; ctx.lineWidth = 2; ctx.stroke();

            // Thread & Load
            const loadTopY = spoolY + 18;
            const loadDrawY = loadTopY + (H * 0.45 - loadHeightPx - 18);
            ctx.strokeStyle = "#e0e0e0"; ctx.lineWidth = 2;
            ctx.beginPath(); ctx.moveTo(spoolX, spoolY + 18); ctx.lineTo(spoolX, loadDrawY); ctx.stroke();
            ctx.fillStyle = "#dc3545";
            ctx.fillRect(spoolX - 18, loadDrawY, 36, 28);
            ctx.strokeStyle = "#fff"; ctx.lineWidth = 1.5; ctx.strokeRect(spoolX - 18, loadDrawY, 36, 28);
            ctx.fillStyle = "#fff"; ctx.font = "bold 10px Outfit"; ctx.textAlign = "center";
            ctx.fillText(`${loadG}g`, spoolX, loadDrawY + 18);

            // Height label
            if (loadHeightPx > 5) {
                ctx.fillStyle = "#a8ff78"; ctx.font = "10px Outfit";
                ctx.fillText(`h = ${(loadHeightPx / 150).toFixed(2)} m`, spoolX + 30, (loadDrawY + loadTopY) / 2);
            }

            // ---- SANKEY ENERGY FLOW (right side) ----
            const sX = W * 0.72, sY = H * 0.05, sW = W * 0.26, sH = H * 0.5;
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(sX, sY, sW, sH);
            ctx.strokeStyle = "rgba(255,165,0,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(sX, sY, sW, sH);

            ctx.fillStyle = "#ffc107"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "left";
            ctx.fillText("⚡ Energy Flow", sX + 8, sY + 18);

            // Input bar
            const barW = sW - 20;
            ctx.fillStyle = "#0d6efd";
            ctx.fillRect(sX + 8, sY + 28, barW, 16);
            ctx.fillStyle = "#fff"; ctx.font = "10px Outfit";
            ctx.fillText(`Input: ${inputPower.toFixed(1)} W (Electrical)`, sX + 10, sY + 40);

            // Mechanical output bar
            const mechFrac = Math.min(0.85, (inputPower > 0 ? 0.75 : 0));
            ctx.fillStyle = "#00ff66";
            ctx.fillRect(sX + 8, sY + 54, barW * mechFrac, 14);
            ctx.fillStyle = "#fff";
            ctx.fillText(`Useful: ${(inputPower * 0.75).toFixed(1)} W (Mechanical)`, sX + 10, sY + 66);

            // Heat waste bar
            ctx.fillStyle = "#dc3545";
            ctx.fillRect(sX + 8, sY + 78, barW * 0.15, 14);
            ctx.fillStyle = "#fff";
            ctx.fillText(`Heat waste: ${heatWaste.toFixed(1)} W`, sX + 10, sY + 90);

            // Efficiency meter
            const eff = Math.min(85, isOn && voltage > 0 ? 75 : 0);
            ctx.fillStyle = "#fff"; ctx.font = "bold 11px Outfit";
            ctx.fillText(`Efficiency:`, sX + 8, sY + 112);
            ctx.fillStyle = eff > 60 ? "#00ff66" : eff > 30 ? "#ffc107" : "#dc3545";
            ctx.fillText(`${eff}%`, sX + barW - 20, sY + 112);
            ctx.fillStyle = "#333"; ctx.fillRect(sX + 8, sY + 118, barW, 12);
            ctx.fillStyle = eff > 60 ? "#00ff66" : "#ffc107";
            ctx.fillRect(sX + 8, sY + 118, barW * (eff / 100), 12);

            // Mechanical work
            ctx.fillStyle = "#e0e0e0"; ctx.font = "10px Outfit";
            ctx.fillText(`Work done = mgh`, sX + 8, sY + 148);
            ctx.fillStyle = "#a8ff78";
            ctx.fillText(`= ${(loadG/1000).toFixed(2)} × 9.8 × ${(loadHeightPx/150).toFixed(2)}`, sX + 8, sY + 162);
            ctx.fillText(`= ${mechWork.toFixed(3)} J`, sX + 8, sY + 176);

            // Real-world examples panel
            ctx.fillStyle = "rgba(0,0,0,0.65)"; ctx.fillRect(sX, sY + sH + 8, sW, H - sY - sH - 20);
            ctx.strokeStyle = "rgba(255,255,100,0.2)"; ctx.lineWidth = 1;
            ctx.strokeRect(sX, sY + sH + 8, sW, H - sY - sH - 20);
            ctx.fillStyle = "#ffd700"; ctx.font = "bold 10px Outfit"; ctx.textAlign = "left";
            ctx.fillText("💡 Real-World Examples:", sX + 8, sY + sH + 24);
            ctx.fillStyle = "#ccc"; ctx.font = "9px Outfit";
            ctx.fillText("• Electric fan: Elec → Mechanical", sX + 8, sY + sH + 38);
            ctx.fillText("• Generator: Mechanical → Electrical", sX + 8, sY + sH + 52);
            ctx.fillText("• Light bulb: Elec → Light + Heat", sX + 8, sY + sH + 66);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 6: CHARGING BY FRICTION
    ========================================================= */
    function initChargingFrictionSimulator() {
        simTitle.innerText = "Form 1: Charging by Friction";
        simDesc.innerText = "Rub a plastic rod with woolen cloth to observe electron transfer between materials, static negative charge buildup, and electrostatic attraction of paper scraps.";
        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Charging by Friction</h5>
            <p><strong>Aim:</strong> To investigate charging and electrostatic force.</p>
            <p><strong>Apparatus:</strong> Plastic rod or pen, wool or dry hair, paper pieces.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Friction → Electron Transfer → Net Charge → Electrostatic Attraction</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Place small paper scraps on a surface.</li>
                <li>Rub the plastic rod vigorously with wool or dry hair.</li>
                <li>Bring the charged rod near the paper pieces to observe attraction.</li>
            </ol>
            <p><strong>Conclusion:</strong> Friction transfers electric charges, producing electrostatic attraction.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-warning w-100 fw-bold" id="rubWoolBtn"><i class="bi bi-hand-index-fill me-1"></i>Rub Rod with Wool</button>
            </div>
            <div class="col-md-4"><label class="form-label fw-bold">Rod Distance (d: <span id="fDistVal">6</span> cm)</label>
                <input type="range" class="form-range" id="fDistRange" min="1" max="10" step="0.5" value="6"></div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="fResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Discharge / Reset</button>
            </div>`;

        let chargeCount = 0;
        let isRubbing = false;
        let rubAnimX = 0;
        let rodDistCm = 6;

        document.getElementById('rubWoolBtn').onclick = () => {
            isRubbing = true;
            chargeCount = Math.min(100, chargeCount + 20);
            setTimeout(() => isRubbing = false, 1200);
        };
        document.getElementById('fDistRange').oninput = e => {
            rodDistCm = +e.target.value;
            document.getElementById('fDistVal').innerText = rodDistCm;
        };
        document.getElementById('fResetBtn').onclick = () => {
            chargeCount = 0; isRubbing = false; rodDistCm = 6;
            document.getElementById('fDistRange').value = 6; document.getElementById('fDistVal').innerText = 6;
        };

        const paperBits = [];
        for (let i = 0; i < 24; i++) {
            paperBits.push({
                x: 200 + Math.random() * 260,
                baseY: 285,
                currentY: 285,
                size: 6 + Math.random() * 5,
                angle: Math.random() * Math.PI
            });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#191c24";
            ctx.fillRect(0, 0, W, H);
            ctx.fillStyle = "#292e3b";
            ctx.fillRect(0, 285, W, H - 285);

            const rodY = 285 - (rodDistCm * 18);
            const rodX = 160, rodW = 340, rodH = 32;

            // ---- PLASTIC ROD ----
            ctx.fillStyle = "rgba(13, 202, 240, 0.4)";
            ctx.fillRect(rodX, rodY, rodW, rodH);
            ctx.strokeStyle = "#0dcaf0"; ctx.lineWidth = 2;
            ctx.strokeRect(rodX, rodY, rodW, rodH);

            ctx.fillStyle = "#fff"; ctx.font = "bold 12px Outfit"; ctx.textAlign = "center";
            ctx.fillText("PLASTIC ROD", rodX + rodW/2, rodY - 10);

            // Wool cloth & rubbing animation
            if (isRubbing) {
                rubAnimX = (rubAnimX + 15) % 180;
                const woolX = rodX + 40 + Math.sin(rubAnimX * 0.1) * 80;

                ctx.fillStyle = "#e67e22";
                ctx.fillRect(woolX, rodY - 15, 60, 60);
                ctx.strokeStyle = "#fff"; ctx.lineWidth = 1.5;
                ctx.strokeRect(woolX, rodY - 15, 60, 60);
                ctx.fillStyle = "#fff"; ctx.font = "bold 10px Outfit";
                ctx.fillText("WOOL", woolX + 30, rodY + 20);

                // Transferring electron dots
                ctx.fillStyle = "#ffc107";
                ctx.beginPath(); ctx.arc(woolX + 30, rodY + 15, 4, 0, Math.PI * 2); ctx.fill();
            }

            // Negative charges on rod
            if (chargeCount > 0) {
                ctx.fillStyle = "#ffc107"; ctx.font = "bold 14px Outfit";
                const numCharges = Math.floor(chargeCount / 5);
                for (let i = 0; i < numCharges; i++) {
                    const cx = rodX + 20 + (i * (rodW - 40) / numCharges);
                    ctx.fillText("-", cx, rodY + 22);
                }
            }

            // Electrostatic Attraction Logic
            const force = (chargeCount * 2.2) / (rodDistCm * rodDistCm);
            const attracts = force > 0.75;

            paperBits.forEach(p => {
                if (attracts) {
                    const targetY = rodY + rodH + 2;
                    p.currentY += (targetY - p.currentY) * 0.15;
                } else {
                    p.currentY += (p.baseY - p.currentY) * 0.2;
                }

                ctx.save();
                ctx.translate(p.x, p.currentY);
                ctx.rotate(p.angle);
                ctx.fillStyle = "#f8f9fa";
                ctx.fillRect(-p.size/2, -p.size/2, p.size, p.size);
                ctx.strokeStyle = "#adb5bd"; ctx.lineWidth = 1;
                ctx.strokeRect(-p.size/2, -p.size/2, p.size, p.size);
                ctx.restore();
            });

            // Dashboard
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 290, 130);
            ctx.strokeStyle = "rgba(255,193,7,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 290, 130);

            ctx.fillStyle = "#ffc107"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Triboelectric Charge Monitor", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Electrons Transferred: ${chargeCount}%`, 35, 70);
            ctx.fillText(`Rod Distance to Paper: ${rodDistCm.toFixed(1)} cm`, 35, 90);

            ctx.fillStyle = attracts ? "#00ff66" : "#0dcaf0"; ctx.font = "bold 13px Outfit";
            ctx.fillText(`Status: ${attracts ? "CHARGED! ATTRACTION ACTING" : "Rub wool to transfer electrons"}`, 35, 120);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 1 - EXP 7: MEASURING CURRENT IN SERIES & PARALLEL
    ========================================================= */
    function initCurrentSeriesParallelSimulator() {
        simTitle.innerText = "Form 1 – Exp 7: Measuring Current in Series & Parallel Circuits";
        simDesc.innerText = "Switch between Series and Parallel modes. Adjust cell voltage and lamp resistance, then observe live ammeter readings and animated electron flow to verify current distribution laws.";

        theoryContainer.innerHTML = `
            <h5>Form 1 Lab Record: Current in Series vs Parallel</h5>
            <p><strong>Aim:</strong> To measure electric current in series and parallel circuits.</p>
            <p><strong>Apparatus:</strong> Cells, ammeter, lamps, connecting wires, switch.</p>
            <div class="row g-2 mb-3">
                <div class="col-6">
                    <div class="p-2 rounded text-center" style="background:rgba(13,110,253,0.15); border:1px solid rgba(13,110,253,0.4);">
                        <strong class="text-primary">Series Law</strong><br>
                        <code>I<sub>total</sub> = I<sub>1</sub> = I<sub>2</sub></code>
                    </div>
                </div>
                <div class="col-6">
                    <div class="p-2 rounded text-center" style="background:rgba(255,107,53,0.15); border:1px solid rgba(255,107,53,0.4);">
                        <strong style="color:#ff6b35;">Parallel Law</strong><br>
                        <code>I<sub>total</sub> = I<sub>1</sub> + I<sub>2</sub></code>
                    </div>
                </div>
            </div>
            <p><strong>Conclusion:</strong> In a series circuit the current is the same throughout. In a parallel circuit the total current equals the sum of branch currents.</p>`;

        // ---- CONTROLS HTML ----
        controlsContainer.innerHTML = `
            <div class="col-md-3">
                <label class="form-label fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Circuit Mode</label>
                <div class="btn-group w-100" role="group">
                    <input type="radio" class="btn-check" name="circMode" id="modeSeriesBtn" value="series" checked>
                    <label class="btn btn-outline-primary" for="modeSeriesBtn"><i class="bi bi-dash-lg me-1"></i>Series</label>
                    <input type="radio" class="btn-check" name="circMode" id="modeParallelBtn" value="parallel">
                    <label class="btn btn-outline-warning" for="modeParallelBtn"><i class="bi bi-layout-split me-1"></i>Parallel</label>
                </div>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Cell Voltage: <span id="spVoltVal" class="text-warning">6.0</span> V</label>
                <input type="range" class="form-range" id="spVoltRange" min="1.5" max="12" step="1.5" value="6.0">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Lamp Resistance: <span id="spResVal" class="text-info">20</span> Ω each</label>
                <input type="range" class="form-range" id="spResRange" min="5" max="50" step="5" value="20">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-outline-secondary w-100" id="spResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>

            <!-- OUTPUT BOARD -->
            <div class="col-12 mt-3">
                <div class="row g-2" id="spOutputBoard">
                    <!-- filled by JS -->
                </div>
            </div>`;

        let mode = 'series';
        let voltage = 6.0;
        let lampR = 20;

        function recalc() {
            const isSeries = mode === 'series';
            const Req     = isSeries ? lampR * 2 : lampR / 2;
            const Itotal  = voltage / Req;
            const Ibranch1 = isSeries ? Itotal : voltage / lampR;
            const Ibranch2 = isSeries ? Itotal : voltage / lampR;
            const P1 = Ibranch1 * Ibranch1 * lampR;
            const P2 = Ibranch2 * Ibranch2 * lampR;
            const Ptotal = isSeries ? P1 + P2 : P1 + P2;
            return { isSeries, Req, Itotal, Ibranch1, Ibranch2, P1, P2, Ptotal };
        }

        function renderOutputBoard(data) {
            const { isSeries, Req, Itotal, Ibranch1, Ibranch2, P1, P2, Ptotal } = data;
            const modeColor = isSeries ? '#0d6efd' : '#ff6b35';
            const modeName  = isSeries ? 'SERIES' : 'PARALLEL';
            const ruleHtml  = isSeries
                ? `I<sub>total</sub> = I<sub>1</sub> = I<sub>2</sub> = <strong>${Itotal.toFixed(3)} A</strong>`
                : `I<sub>total</sub> = I<sub>1</sub> + I<sub>2</sub> = ${Ibranch1.toFixed(3)} + ${Ibranch2.toFixed(3)} = <strong>${Itotal.toFixed(3)} A</strong>`;

            document.getElementById('spOutputBoard').innerHTML = `
                <!-- Mode Badge -->
                <div class="col-12 mb-1">
                    <div class="rounded px-3 py-2 d-flex align-items-center gap-3" style="background:rgba(255,255,255,0.05); border:1px solid ${modeColor}44;">
                        <span class="badge fs-6 px-3 py-2" style="background:${modeColor};">${modeName} CIRCUIT</span>
                        <span style="color:#e0e0e0; font-size:0.9rem;">Current Law: ${ruleHtml}</span>
                    </div>
                </div>

                <!-- Ammeter Cards -->
                <div class="col-md-3">
                    <div class="card border-0 text-center p-2" style="background:rgba(13,110,253,0.15); border:1px solid #0d6efd44 !important;">
                        <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:#6c9fff;">Main Ammeter A₁</div>
                        <div style="font-size:1.6rem; font-weight:900; color:#0dcaf0;">${Itotal.toFixed(3)} <small style="font-size:0.9rem;">A</small></div>
                        <div style="font-size:0.75rem; color:#999;">Total Supply Current</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 text-center p-2" style="background:rgba(255,193,7,0.12); border:1px solid #ffc10744 !important;">
                        <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:#ffd54f;">Ammeter A₂ (Lamp 1)</div>
                        <div style="font-size:1.6rem; font-weight:900; color:#ffc107;">${Ibranch1.toFixed(3)} <small style="font-size:0.9rem;">A</small></div>
                        <div style="font-size:0.75rem; color:#999;">${isSeries ? 'Same as A₁ (series)' : 'Branch 1 current'}</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card border-0 text-center p-2" style="background:rgba(255,107,53,0.12); border:1px solid #ff6b3544 !important;">
                        <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:#ff8a65;">Ammeter A₃ (Lamp 2)</div>
                        <div style="font-size:1.6rem; font-weight:900; color:#ff6b35;">${isSeries ? Itotal.toFixed(3) : Ibranch2.toFixed(3)} <small style="font-size:0.9rem;">A</small></div>
                        <div style="font-size:0.75rem; color:#999;">${isSeries ? 'Same as A₁ (series)' : 'Branch 2 current'}</div>
                    </div>
                </div>
                <!-- Ohm's Law Box -->
                <div class="col-md-3">
                    <div class="card border-0 p-2" style="background:rgba(0,255,102,0.07); border:1px solid #00ff6644 !important;">
                        <div style="font-size:0.7rem; text-transform:uppercase; letter-spacing:1px; color:#00ff66; margin-bottom:4px;">Ohm's Law (I = V/R)</div>
                        <table class="w-100" style="font-size:0.8rem; color:#e0e0e0;">
                            <tr><td>Voltage (V):</td><td class="text-end fw-bold text-warning">${voltage.toFixed(1)} V</td></tr>
                            <tr><td>Req (Ω):</td><td class="text-end fw-bold text-info">${Req.toFixed(1)} Ω</td></tr>
                            <tr><td>Total Power:</td><td class="text-end fw-bold text-danger">${Ptotal.toFixed(2)} W</td></tr>
                        </table>
                    </div>
                </div>

                <!-- Lamp Power Row -->
                <div class="col-md-6">
                    <div class="rounded p-2" style="background:rgba(255,255,255,0.04); border:1px solid #ffffff1a;">
                        <div style="font-size:0.75rem; color:#999; margin-bottom:6px;">💡 Lamp 1 Brightness (Power = I²R)</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:10px;">
                                <div class="progress-bar bg-warning" style="width:${Math.min(100, (P1/5)*100)}%"></div>
                            </div>
                            <span class="text-warning fw-bold" style="min-width:55px;">${P1.toFixed(2)} W</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="rounded p-2" style="background:rgba(255,255,255,0.04); border:1px solid #ffffff1a;">
                        <div style="font-size:0.75rem; color:#999; margin-bottom:6px;">💡 Lamp 2 Brightness (Power = I²R)</div>
                        <div class="d-flex align-items-center gap-2">
                            <div class="progress flex-grow-1" style="height:10px;">
                                <div class="progress-bar" style="width:${Math.min(100, (P2/5)*100)}%; background:#ff6b35;"></div>
                            </div>
                            <span style="color:#ff6b35; min-width:55px;" class="fw-bold">${P2.toFixed(2)} W</span>
                        </div>
                    </div>
                </div>`;
        }

        // Wire up controls
        document.querySelectorAll('input[name="circMode"]').forEach(r => {
            r.onchange = e => { mode = e.target.value; renderOutputBoard(recalc()); };
        });
        document.getElementById('spVoltRange').oninput = e => {
            voltage = +e.target.value;
            document.getElementById('spVoltVal').innerText = voltage.toFixed(1);
            renderOutputBoard(recalc());
        };
        document.getElementById('spResRange').oninput = e => {
            lampR = +e.target.value;
            document.getElementById('spResVal').innerText = lampR;
            renderOutputBoard(recalc());
        };
        document.getElementById('spResetBtn').onclick = () => {
            mode = 'series'; voltage = 6.0; lampR = 20;
            document.querySelector('#modeSeriesBtn').checked = true;
            document.getElementById('spVoltRange').value = 6.0; document.getElementById('spVoltVal').innerText = '6.0';
            document.getElementById('spResRange').value = 20;  document.getElementById('spResVal').innerText = '20';
            renderOutputBoard(recalc());
        };
        renderOutputBoard(recalc());

        // Electron particles along circuit paths
        const seriesPath = [];   // waypoints for series circuit loop
        const parallelPathA = []; // branch A waypoints
        const parallelPathB = []; // branch B waypoints

        // ---- Canvas Animation ----
        let electrons = [];
        let ePhase = 0;

        function buildElectrons() {
            electrons = [];
            const N = 16;
            for (let i = 0; i < N; i++) {
                electrons.push({ t: i / N }); // t in [0,1) along path
            }
        }
        buildElectrons();

        function lerp(a, b, t) { return a + (b - a) * t; }

        // Evaluate position along a set of waypoints given t in [0,1)
        function pathPoint(waypoints, t) {
            const n = waypoints.length;
            const scaled = ((t % 1 + 1) % 1) * n;
            const idx = Math.floor(scaled);
            const frac = scaled - idx;
            const a = waypoints[idx % n];
            const b = waypoints[(idx + 1) % n];
            return { x: lerp(a.x, b.x, frac), y: lerp(a.y, b.y, frac) };
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#0f111a";
            ctx.fillRect(0, 0, W, H);

            const data = recalc();
            const { isSeries, Req, Itotal, Ibranch1, Ibranch2 } = data;

            // Layout: circuit panel occupies left 62% of canvas
            const margin = 30;
            const cL = margin;
            const cT = margin;
            const cR = W * 0.62 - margin;
            const cB = H - margin;
            const cW = cR - cL;
            const cH = cB - cT;
            const midX = cL + cW / 2;
            const midY = cT + cH / 2;

            // ===== DRAW CIRCUIT =====
            const wireColor = "#ffc107";
            ctx.lineWidth = 3;
            ctx.lineCap = "round";
            ctx.lineJoin = "round";

            if (isSeries) {
                // --- SERIES: single rectangle loop ---
                // Battery left center, top wire → Ammeter A1 at top-mid → right leg → Lamp1 → A2 → Lamp2 → bottom wire → back
                const bX = cL, bY = midY;
                const topY = cT + 30;
                const botY = cB - 30;
                const rightX = cR;
                const lamp1Y = cT + cH * 0.32;
                const lamp2Y = cT + cH * 0.68;
                const A1x = midX, A1y = topY;
                const A2x = rightX, A2y = midY;

                // Wire path: battery → top-left → A1 top → top-right → lamp1 → A2 mid-right → lamp2 → bot-right → bot → battery
                ctx.strokeStyle = wireColor;
                ctx.beginPath();
                // top wire
                ctx.moveTo(bX, topY); ctx.lineTo(rightX, topY);
                // right top to lamp1
                ctx.moveTo(rightX, topY); ctx.lineTo(rightX, lamp1Y - 20);
                // right lamp1 to A2
                ctx.moveTo(rightX, lamp1Y + 20); ctx.lineTo(rightX, A2y - 20);
                // A2 to lamp2
                ctx.moveTo(rightX, A2y + 20); ctx.lineTo(rightX, lamp2Y - 20);
                // lamp2 to bottom
                ctx.moveTo(rightX, lamp2Y + 20); ctx.lineTo(rightX, botY);
                // bottom wire
                ctx.moveTo(rightX, botY); ctx.lineTo(bX, botY);
                // left wire (battery)
                ctx.moveTo(bX, botY); ctx.lineTo(bX, topY);
                ctx.stroke();

                // Battery symbol
                drawBattery(ctx, bX, midY, 30, voltage);

                // Ammeter A1 (top centre)
                drawAmmeter(ctx, A1x, A1y, `A₁`, Itotal, "#0d6efd");

                // Ammeter A2 (right mid)
                drawAmmeter(ctx, A2x, A2y, `A₂`, Ibranch1, "#00bcd4");

                // Lamp 1 (right, upper)
                drawLamp(ctx, rightX, lamp1Y, "L₁", Ibranch1, lampR);

                // Lamp 2 (right, lower)
                drawLamp(ctx, rightX, lamp2Y, "L₂", Ibranch2, lampR);

                // Switch (top-left)
                drawSwitch(ctx, cL + cW * 0.25, topY);

                // Series electron path
                seriesPath.length = 0;
                seriesPath.push(
                    { x: bX, y: topY },
                    { x: A1x, y: topY },
                    { x: rightX, y: topY },
                    { x: rightX, y: lamp1Y },
                    { x: rightX, y: A2y },
                    { x: rightX, y: lamp2Y },
                    { x: rightX, y: botY },
                    { x: bX, y: botY },
                    { x: bX, y: topY }
                );
                ePhase = (ePhase + Itotal * 0.004) % 1;
                electrons.forEach(e => {
                    const pos = pathPoint(seriesPath, (e.t + ePhase) % 1);
                    drawElectron(ctx, pos.x, pos.y, "#00ff66");
                });

            } else {
                // --- PARALLEL: two branch rows ---
                const bX = cL, bY = midY;
                const topY = cT + 30;
                const botY = cB - 30;
                const juncLeftX  = cL + cW * 0.2;
                const juncRightX = cR - cW * 0.08;
                const branchAY = cT + cH * 0.3;
                const branchBY = cB - cH * 0.3;
                const lamp1X   = juncLeftX + (juncRightX - juncLeftX) * 0.38;
                const lamp2X   = juncLeftX + (juncRightX - juncLeftX) * 0.38;
                const A2x      = juncLeftX + (juncRightX - juncLeftX) * 0.72;
                const A3x      = A2x;
                const A1x      = midX, A1y = topY;

                // outer top and bottom wires
                ctx.strokeStyle = wireColor;
                ctx.beginPath();
                ctx.moveTo(bX, topY); ctx.lineTo(cR, topY);
                ctx.moveTo(bX, botY); ctx.lineTo(cR, botY);
                // junction verticals
                ctx.moveTo(juncLeftX, topY); ctx.lineTo(juncLeftX, botY);
                ctx.moveTo(juncRightX, topY); ctx.lineTo(juncRightX, botY);
                // Branch A
                ctx.moveTo(juncLeftX, branchAY); ctx.lineTo(juncRightX, branchAY);
                // Branch B
                ctx.moveTo(juncLeftX, branchBY); ctx.lineTo(juncRightX, branchBY);
                // Battery left
                ctx.moveTo(bX, topY); ctx.lineTo(bX, botY);
                ctx.stroke();

                // Battery
                drawBattery(ctx, bX, midY, 30, voltage);

                // A1 (main top)
                drawAmmeter(ctx, A1x, A1y, "A₁", Itotal, "#0d6efd");

                // Branch A: Lamp + A2
                drawLamp(ctx, lamp1X, branchAY, "L₁", Ibranch1, lampR);
                drawAmmeter(ctx, A2x, branchAY, "A₂", Ibranch1, "#ffc107");

                // Branch B: Lamp + A3
                drawLamp(ctx, lamp2X, branchBY, "L₂", Ibranch2, lampR);
                drawAmmeter(ctx, A3x, branchBY, "A₃", Ibranch2, "#ff6b35");

                drawSwitch(ctx, cL + cW * 0.1, topY);

                // Electrons on branch A
                parallelPathA.length = 0;
                parallelPathA.push(
                    { x: bX, y: topY },
                    { x: juncLeftX, y: topY },
                    { x: juncLeftX, y: branchAY },
                    { x: lamp1X, y: branchAY },
                    { x: A2x, y: branchAY },
                    { x: juncRightX, y: branchAY },
                    { x: juncRightX, y: botY },
                    { x: bX, y: botY },
                    { x: bX, y: topY }
                );
                parallelPathB.length = 0;
                parallelPathB.push(
                    { x: bX, y: topY },
                    { x: juncLeftX, y: topY },
                    { x: juncLeftX, y: branchBY },
                    { x: lamp2X, y: branchBY },
                    { x: A3x, y: branchBY },
                    { x: juncRightX, y: branchBY },
                    { x: juncRightX, y: botY },
                    { x: bX, y: botY },
                    { x: bX, y: topY }
                );
                ePhase = (ePhase + Itotal * 0.003) % 1;
                for (let i = 0; i < 10; i++) {
                    const t = (i / 10 + ePhase) % 1;
                    drawElectron(ctx, pathPoint(parallelPathA, t).x, pathPoint(parallelPathA, t).y, "#0dcaf0");
                    drawElectron(ctx, pathPoint(parallelPathB, t).x, pathPoint(parallelPathB, t).y, "#ff6b35");
                }
            }

            // ===== SIDE READOUT PANEL (right 36%) =====
            const pX = W * 0.64, pY = margin, pW = W * 0.34, pH = H - margin * 2;

            // Panel background
            ctx.fillStyle = "rgba(0,0,0,0.6)";
            ctx.fillRect(pX, pY, pW, pH);
            ctx.strokeStyle = "rgba(13,202,240,0.25)"; ctx.lineWidth = 1;
            ctx.strokeRect(pX, pY, pW, pH);

            // Header stripe
            ctx.fillStyle = isSeries ? "rgba(13,110,253,0.25)" : "rgba(255,107,53,0.25)";
            ctx.fillRect(pX, pY, pW, 38);

            ctx.fillStyle = isSeries ? "#5b9fff" : "#ff8a65";
            ctx.font = "bold 13px Outfit"; ctx.textAlign = "left";
            ctx.fillText(`⚡ ${isSeries ? "SERIES" : "PARALLEL"} CIRCUIT ANALYSIS`, pX + 12, pY + 24);

            // Divider
            ctx.strokeStyle = "rgba(255,255,255,0.1)"; ctx.lineWidth = 1;
            ctx.beginPath(); ctx.moveTo(pX + 10, pY + 42); ctx.lineTo(pX + pW - 10, pY + 42); ctx.stroke();

            // Measurements
            const rows = [
                { label: "Cell Voltage (V)",       val: `${voltage.toFixed(1)} V`,           col: "#ffd54f" },
                { label: "Lamp Resistance (R each)", val: `${lampR} Ω`,                       col: "#80cbc4" },
                { label: "Equivalent Resistance",   val: `${Req.toFixed(1)} Ω`,               col: "#80cbc4" },
                null,
                { label: "A₁ — Main Current",      val: `${Itotal.toFixed(3)} A`,             col: "#29b6f6" },
                { label: "A₂ — Lamp 1 Branch",     val: `${Ibranch1.toFixed(3)} A`,           col: "#ffc107" },
                { label: "A₃ — Lamp 2 Branch",     val: `${(isSeries ? Itotal : Ibranch2).toFixed(3)} A`, col: "#ff6b35" },
                null,
                { label: "Total Power Consumed",   val: `${(Itotal * voltage).toFixed(2)} W`, col: "#ef5350" },
                { label: "Lamp 1 Power (I²R)",     val: `${(Ibranch1*Ibranch1*lampR).toFixed(2)} W`, col: "#ffa726" },
                { label: "Lamp 2 Power (I²R)",     val: `${(Ibranch2*Ibranch2*lampR).toFixed(2)} W`, col: "#ffa726" },
            ];

            let ry = pY + 54;
            rows.forEach(r => {
                if (r === null) { ry += 8; return; }
                ctx.fillStyle = "rgba(255,255,255,0.06)";
                ctx.fillRect(pX + 8, ry - 14, pW - 16, 22);

                ctx.fillStyle = "#aaa"; ctx.font = "11px Outfit"; ctx.textAlign = "left";
                ctx.fillText(r.label, pX + 14, ry);
                ctx.fillStyle = r.col; ctx.font = "bold 13px Outfit"; ctx.textAlign = "right";
                ctx.fillText(r.val, pX + pW - 14, ry);
                ry += 28;
            });

            // Rule Box
            ry += 4;
            ctx.fillStyle = isSeries ? "rgba(13,110,253,0.18)" : "rgba(255,107,53,0.18)";
            ctx.fillRect(pX + 8, ry, pW - 16, 52);
            ctx.strokeStyle = isSeries ? "#0d6efd" : "#ff6b35"; ctx.lineWidth = 1;
            ctx.strokeRect(pX + 8, ry, pW - 16, 52);

            ctx.fillStyle = "#fff"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "left";
            ctx.fillText("📐 Current Law:", pX + 14, ry + 17);
            ctx.fillStyle = isSeries ? "#90caf9" : "#ffab91";
            ctx.font = "12px Outfit";
            const ruleStr = isSeries
                ? `I_total = I₁ = I₂ = ${Itotal.toFixed(3)} A`
                : `I_total = I₁ + I₂ = ${(Ibranch1 + Ibranch2).toFixed(3)} A`;
            ctx.fillText(ruleStr, pX + 14, ry + 35);

            // Ammeter gauge mini-bars
            ry += 68;
            ctx.fillStyle = "#fff"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "left";
            ctx.fillText("📊 Ammeter Readings", pX + 14, ry);
            ry += 14;

            [
                { label: "A₁", val: Itotal, max: 2, col: "#29b6f6" },
                { label: "A₂", val: Ibranch1, max: 2, col: "#ffc107" },
                { label: "A₃", val: isSeries ? Itotal : Ibranch2, max: 2, col: "#ff6b35" }
            ].forEach(g => {
                ctx.fillStyle = "#555";
                ctx.fillRect(pX + 14, ry, pW - 80, 8);
                ctx.fillStyle = g.col;
                ctx.fillRect(pX + 14, ry, (pW - 80) * Math.min(1, g.val / g.max), 8);
                ctx.fillStyle = g.col; ctx.font = "bold 10px Outfit"; ctx.textAlign = "left";
                ctx.fillText(g.label, pX + 14, ry - 3);
                ctx.textAlign = "right";
                ctx.fillText(`${g.val.toFixed(3)} A`, pX + pW - 14, ry + 8);
                ry += 24;
            });

            animationId = requestAnimationFrame(animate);
        }

        // ---- Helper Drawing Functions ----
        function drawBattery(ctx, x, y, size, v) {
            ctx.fillStyle = "#1a1d27";
            ctx.strokeStyle = "#00ff66"; ctx.lineWidth = 2;
            ctx.fillRect(x - size/2, y - size*0.8, size, size * 1.6);
            ctx.strokeRect(x - size/2, y - size*0.8, size, size * 1.6);
            // + and - terminals
            ctx.strokeStyle = "#e0e0e0"; ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(x - 8, y - size*0.35); ctx.lineTo(x + 8, y - size*0.35);
            ctx.moveTo(x, y - size*0.35 - 7); ctx.lineTo(x, y - size*0.35 + 7);
            ctx.moveTo(x - 6, y + size*0.25); ctx.lineTo(x + 6, y + size*0.25);
            ctx.stroke();
            ctx.fillStyle = "#ffd54f"; ctx.font = "bold 10px Outfit"; ctx.textAlign = "center";
            ctx.fillText(`${v.toFixed(1)}V`, x, y + size * 0.7);
        }

        function drawLamp(ctx, x, y, label, current, R) {
            const power = current * current * R;
            const maxP = 5;
            const glow = Math.min(1, power / maxP);
            const radius = 20;
            // Glow
            if (glow > 0.05) {
                const grad = ctx.createRadialGradient(x, y, 0, x, y, radius * 2.5);
                grad.addColorStop(0, `rgba(255,214,0,${glow * 0.7})`);
                grad.addColorStop(1, "rgba(255,214,0,0)");
                ctx.fillStyle = grad;
                ctx.beginPath(); ctx.arc(x, y, radius * 2.5, 0, Math.PI * 2); ctx.fill();
            }
            // Lamp circle
            ctx.fillStyle = glow > 0.1 ? `rgba(255,${Math.floor(180+75*glow)},0,0.9)` : "#2a2f3e";
            ctx.strokeStyle = "#ffc107"; ctx.lineWidth = 2;
            ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
            // Filament X
            ctx.strokeStyle = glow > 0.1 ? "#fff" : "#666"; ctx.lineWidth = 1.5;
            ctx.beginPath();
            ctx.moveTo(x - 9, y - 9); ctx.lineTo(x + 9, y + 9);
            ctx.moveTo(x + 9, y - 9); ctx.lineTo(x - 9, y + 9);
            ctx.stroke();
            // Label
            ctx.fillStyle = "#e0e0e0"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
            ctx.fillText(label, x, y + radius + 14);
            ctx.fillStyle = "#888"; ctx.font = "9px Outfit";
            ctx.fillText(`${R}Ω`, x, y + radius + 25);
        }

        function drawAmmeter(ctx, x, y, label, current, color) {
            const radius = 18;
            ctx.fillStyle = "#151c2e";
            ctx.strokeStyle = color; ctx.lineWidth = 2.5;
            ctx.beginPath(); ctx.arc(x, y, radius, 0, Math.PI * 2); ctx.fill(); ctx.stroke();
            ctx.fillStyle = color; ctx.font = "bold 10px Outfit"; ctx.textAlign = "center";
            ctx.fillText(label, x, y - 2);
            ctx.fillStyle = "#fff"; ctx.font = "bold 9px Outfit";
            ctx.fillText(`${current.toFixed(2)}A`, x, y + 11);
        }

        function drawSwitch(ctx, x, y) {
            ctx.strokeStyle = "#00ff66"; ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.arc(x, y, 8, 0, Math.PI * 2); ctx.stroke();
            ctx.fillStyle = "#00ff66"; ctx.font = "9px Outfit"; ctx.textAlign = "center";
            ctx.fillText("SW", x, y + 4);
        }

        function drawElectron(ctx, x, y, color) {
            ctx.fillStyle = color;
            ctx.beginPath(); ctx.arc(x, y, 4, 0, Math.PI * 2); ctx.fill();
            ctx.fillStyle = "#fff";
            ctx.beginPath(); ctx.arc(x, y, 1.5, 0, Math.PI * 2); ctx.fill();
        }

        animate();
    }

    /* =========================================================
       FORM 2 - EXP 1: BROWNIAN MOTION
    ========================================================= */
    function initBrownianMotionSimulator() {
        simTitle.innerText = "Form 2: Brownian Motion";
        simDesc.innerText = "Observe the random, erratic movement of illuminated smoke particles suspended in air inside a microscope smoke cell, caused by relentless bombardment from invisible air molecules.";
        theoryContainer.innerHTML = `
            <h5>Form 1 &amp; 2 Lab Record: Brownian Motion in Air</h5>
            <p><strong>Aim:</strong> To demonstrate Brownian motion in air.</p>
            <p><strong>Apparatus:</strong> Smoke cell, microscope, bright light, drinking straw.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Random Motion ← Uneven Bombardment by Invisible Air Molecules</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Fill the smoke cell with a small amount of smoke using a straw and cover with a glass slip.</li>
                <li>Illuminate the smoke cell brightly from the side with a concentrated light beam.</li>
                <li>Focus the microscope on the illuminated smoke cell and observe the bright specks.</li>
            </ol>
            <p><strong>Conclusion:</strong> Smoke particles move randomly because they are continuously hit by air molecules.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Air Temperature (T: <span id="bTempVal">25</span> °C)</label>
                <input type="range" class="form-range" id="bTempRange" min="0" max="100" step="5" value="25"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Smoke Particle Count (<span id="bCountVal">30</span> specks)</label>
                <input type="range" class="form-range" id="bCountRange" min="10" max="60" step="5" value="30"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-50" id="bMolToggle"><i class="bi bi-eye me-1"></i>Air Molecules</button>
                <button class="btn btn-outline-secondary w-50" id="bResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>`;

        let tempC = 25;
        let count = 30;
        let showAirMols = false;

        document.getElementById('bTempRange').oninput = e => {
            tempC = +e.target.value;
            document.getElementById('bTempVal').innerText = tempC;
        };
        document.getElementById('bCountRange').oninput = e => {
            count = +e.target.value;
            document.getElementById('bCountVal').innerText = count;
            initSmokeParticles();
        };
        document.getElementById('bMolToggle').onclick = () => showAirMols = !showAirMols;
        document.getElementById('bResetBtn').onclick = () => {
            tempC = 25; count = 30; showAirMols = false;
            document.getElementById('bTempRange').value = 25; document.getElementById('bTempVal').innerText = 25;
            document.getElementById('bCountRange').value = 30; document.getElementById('bCountVal').innerText = 30;
            initSmokeParticles();
        };

        let particles = [];
        let airMolecules = [];

        function initSmokeParticles() {
            particles = [];
            for (let i = 0; i < count; i++) {
                particles.push({
                    x: (Math.random() - 0.5) * 200,
                    y: (Math.random() - 0.5) * 200,
                    vx: (Math.random() - 0.5) * 2,
                    vy: (Math.random() - 0.5) * 2,
                    history: []
                });
            }
            airMolecules = [];
            for (let i = 0; i < 80; i++) {
                airMolecules.push({
                    x: (Math.random() - 0.5) * 220,
                    y: (Math.random() - 0.5) * 220,
                    vx: (Math.random() - 0.5) * 8,
                    vy: (Math.random() - 0.5) * 8
                });
            }
        }
        initSmokeParticles();

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#0c0e14";
            ctx.fillRect(0, 0, W, H);

            // Microscope Circular Viewport
            const eyeX = W * 0.45, eyeY = H/2, eyeR = Math.min(W * 0.35, H * 0.42);

            ctx.fillStyle = "#050608";
            ctx.beginPath(); ctx.arc(eyeX, eyeY, eyeR, 0, Math.PI * 2); ctx.fill();
            ctx.strokeStyle = "#495057"; ctx.lineWidth = 6; ctx.stroke();

            // Light beam glare on cell
            const lightGrad = ctx.createRadialGradient(eyeX - eyeR*0.4, eyeY - eyeR*0.4, 10, eyeX, eyeY, eyeR);
            lightGrad.addColorStop(0, "rgba(255, 255, 255, 0.15)");
            lightGrad.addColorStop(1, "rgba(0, 0, 0, 0)");
            ctx.fillStyle = lightGrad;
            ctx.beginPath(); ctx.arc(eyeX, eyeY, eyeR - 3, 0, Math.PI * 2); ctx.fill();

            // Speed factor based on temperature T
            const tempSpeedFactor = 1 + (tempC / 50);

            // Air Molecules (if toggled)
            if (showAirMols) {
                ctx.fillStyle = "rgba(13, 202, 240, 0.5)";
                airMolecules.forEach(m => {
                    m.x += m.vx * tempSpeedFactor;
                    m.y += m.vy * tempSpeedFactor;

                    if (Math.hypot(m.x, m.y) > eyeR - 10) {
                        m.vx = -m.vx; m.vy = -m.vy;
                    }

                    ctx.beginPath();
                    ctx.arc(eyeX + m.x, eyeY + m.y, 2, 0, Math.PI * 2);
                    ctx.fill();
                });
            }

            // Smoke Particles (Brownian Motion)
            particles.forEach(p => {
                // Random kicks from air molecules
                p.vx += (Math.random() - 0.5) * 1.8 * tempSpeedFactor;
                p.vy += (Math.random() - 0.5) * 1.8 * tempSpeedFactor;

                // Damping
                p.vx *= 0.88; p.vy *= 0.88;

                p.x += p.vx; p.y += p.vy;

                // Keep inside circular boundary
                const distFromCenter = Math.hypot(p.x, p.y);
                if (distFromCenter > eyeR - 15) {
                    p.x *= 0.95; p.y *= 0.95;
                    p.vx = -p.vx; p.vy = -p.vy;
                }

                // Track zigzag trail
                p.history.push({ x: p.x, y: p.y });
                if (p.history.length > 12) p.history.shift();

                // Draw trail
                ctx.strokeStyle = "rgba(255, 255, 255, 0.25)"; ctx.lineWidth = 1;
                ctx.beginPath();
                p.history.forEach((pt, idx) => {
                    if (idx === 0) ctx.moveTo(eyeX + pt.x, eyeY + pt.y);
                    else ctx.lineTo(eyeX + pt.x, eyeY + pt.y);
                });
                ctx.stroke();

                // Draw bright glowing smoke speck
                const speckGrad = ctx.createRadialGradient(eyeX + p.x, eyeY + p.y, 0, eyeX + p.x, eyeY + p.y, 6);
                speckGrad.addColorStop(0, "rgba(255, 255, 255, 1)");
                speckGrad.addColorStop(1, "rgba(255, 255, 255, 0)");
                ctx.fillStyle = speckGrad;
                ctx.beginPath();
                ctx.arc(eyeX + p.x, eyeY + p.y, 6, 0, Math.PI * 2);
                ctx.fill();
            });

            // Reticle Crosshairs
            ctx.strokeStyle = "rgba(0, 255, 102, 0.3)"; ctx.lineWidth = 1;
            ctx.beginPath();
            ctx.moveTo(eyeX - eyeR, eyeY); ctx.lineTo(eyeX + eyeR, eyeY);
            ctx.moveTo(eyeX, eyeY - eyeR); ctx.lineTo(eyeX, eyeY + eyeR);
            ctx.stroke();

            // Dashboard
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 280, 125);
            ctx.strokeStyle = "rgba(0,255,102,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 280, 125);

            ctx.fillStyle = "#00ff66"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Microscope Smoke Cell Monitor", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Air Temperature: ${tempC} °C`, 35, 70);
            ctx.fillText(`Avg Molecular Velocity: ${(350 + tempC * 2).toFixed(0)} m/s`, 35, 90);

            ctx.fillStyle = "#ffc107"; ctx.font = "bold 13px Outfit";
            ctx.fillText(`Motion: Random Zigzag Walk`, 35, 118);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 2 - EXP 2: ELECTROMAGNETISM
    ========================================================= */
    function initElectromagnetismSimulator() {
        simTitle.innerText = "Form 2: Electromagnetism";
        simDesc.innerText = "Construct and test an electromagnet. Wind insulated copper wire around a soft iron nail core, pass current from a battery, and observe magnetic field strength and paper clip attraction.";
        theoryContainer.innerHTML = `
            <h5>Form 1 &amp; 2 Lab Record: Electromagnetism</h5>
            <p><strong>Aim:</strong> To construct and test an electromagnet.</p>
            <p><strong>Apparatus:</strong> Soft iron nail, insulated copper wire, battery, switch, paper clips.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Magnetic Field (B) ∝ Coil Turns (N) × Electric Current (I)</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Wind insulated wire tightly around a soft iron nail core.</li>
                <li>Connect coil ends to a DC battery through a knife switch.</li>
                <li>Close switch to pass current and test paper clip attraction at the nail tip.</li>
                <li>Vary number of turns and voltage to observe magnetic force changes.</li>
            </ol>
            <p><strong>Conclusion:</strong> Electric current flowing through a coil produces a magnetic field.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Coil Turns (N: <span id="emTurnsVal">40</span> turns)</label>
                <input type="range" class="form-range" id="emTurnsRange" min="10" max="100" step="10" value="40"></div>
            <div class="col-md-4"><label class="form-label fw-bold">Voltage (V: <span id="emVoltVal">6.0</span> V)</label>
                <input type="range" class="form-range" id="emVoltRange" min="0" max="12" step="1.5" value="6.0"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-50" id="emSwitchBtn"><i class="bi bi-power me-1"></i>Switch ON</button>
                <button class="btn btn-outline-secondary w-50" id="emResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>`;

        let turns = 40;
        let voltage = 6.0;
        let isSwitchOn = true;

        document.getElementById('emTurnsRange').oninput = e => {
            turns = +e.target.value;
            document.getElementById('emTurnsVal').innerText = turns;
        };
        document.getElementById('emVoltRange').oninput = e => {
            voltage = +e.target.value;
            document.getElementById('emVoltVal').innerText = voltage.toFixed(1);
        };
        document.getElementById('emSwitchBtn').onclick = () => {
            isSwitchOn = !isSwitchOn;
            document.getElementById('emSwitchBtn').innerHTML = isSwitchOn ? 
                '<i class="bi bi-power me-1"></i>Switch ON' : 
                '<i class="bi bi-power me-1"></i>Switch OFF';
            document.getElementById('emSwitchBtn').className = isSwitchOn ? 'btn btn-grad w-50' : 'btn btn-danger w-50';
        };
        document.getElementById('emResetBtn').onclick = () => {
            turns = 40; voltage = 6.0; isSwitchOn = true;
            document.getElementById('emTurnsRange').value = 40; document.getElementById('emTurnsVal').innerText = 40;
            document.getElementById('emVoltRange').value = 6.0; document.getElementById('emVoltVal').innerText = "6.0";
        };

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#141720";
            ctx.fillRect(0, 0, W, H);

            // B field strength formula: B ~ N * V
            const activeVoltage = isSwitchOn ? voltage : 0;
            const bFieldStrength = (turns * activeVoltage) / 100;
            const clipsAttracted = Math.floor(bFieldStrength * 2.5);

            // ---- SOFT IRON NAIL CORE ----
            const nailX = W * 0.35, nailY = H/2 - 12, nailW = 240, nailH = 24;

            // Soft Iron Nail Body
            ctx.fillStyle = "#8a94a0";
            ctx.fillRect(nailX, nailY, nailW - 30, nailH);
            ctx.strokeStyle = "#adb5bd"; ctx.lineWidth = 2;
            ctx.strokeRect(nailX, nailY, nailW - 30, nailH);

            // Nail Head (Left)
            ctx.fillStyle = "#6c757d";
            ctx.fillRect(nailX - 12, nailY - 8, 12, nailH + 16);

            // Nail Point (Right Tip)
            ctx.fillStyle = "#8a94a0";
            ctx.beginPath();
            ctx.moveTo(nailX + nailW - 30, nailY);
            ctx.lineTo(nailX + nailW, nailY + nailH/2);
            ctx.lineTo(nailX + nailW - 30, nailY + nailH);
            ctx.closePath();
            ctx.fill();

            // ---- COPPER SOLENOID COILS ----
            const numVisCoils = Math.min(24, Math.floor(turns / 4) + 4);
            const coilStart = nailX + 15, coilEnd = nailX + nailW - 55;
            const coilSpacing = (coilEnd - coilStart) / numVisCoils;

            ctx.strokeStyle = activeVoltage > 0 ? "#ff9900" : "#b86518";
            ctx.lineWidth = 4;
            for (let i = 0; i < numVisCoils; i++) {
                const cx = coilStart + i * coilSpacing;
                ctx.beginPath();
                ctx.ellipse(cx, nailY + nailH/2, 6, nailH/2 + 8, 0, 0, Math.PI * 2);
                ctx.stroke();
            }

            // ---- MAGNETIC FIELD LINES (If Switch ON) ----
            if (activeVoltage > 0 && turns > 0) {
                const fieldAlpha = Math.min(0.8, bFieldStrength / 8);
                ctx.strokeStyle = `rgba(0, 255, 102, ${fieldAlpha})`;
                ctx.lineWidth = 2;

                for (let r = 35; r <= 85; r += 20) {
                    ctx.beginPath();
                    ctx.ellipse(nailX + nailW/2 - 15, nailY + nailH/2, nailW/2 + 20, r, 0, 0, Math.PI * 2);
                    ctx.stroke();
                }
            }

            // ---- DC BATTERY & WIRES ----
            const batX = W * 0.15, batY = H - 80;
            ctx.fillStyle = "#343a40"; ctx.fillRect(batX, batY, 60, 40);
            ctx.strokeStyle = "#fff"; ctx.lineWidth = 1.5; ctx.strokeRect(batX, batY, 60, 40);
            ctx.fillStyle = "#00ff66"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
            ctx.fillText(`${voltage.toFixed(1)}V DC`, batX + 30, batY + 24);

            // Wires connecting battery to solenoid
            ctx.strokeStyle = activeVoltage > 0 ? "#00ff66" : "#6c757d"; ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(batX + 10, batY); ctx.lineTo(batX + 10, nailY + nailH + 40); ctx.lineTo(coilStart, nailY + nailH + 40); ctx.lineTo(coilStart, nailY + nailH + 8);
            ctx.moveTo(batX + 50, batY); ctx.lineTo(batX + 50, nailY + nailH + 40); ctx.lineTo(coilEnd, nailY + nailH + 40); ctx.lineTo(coilEnd, nailY + nailH + 8);
            ctx.stroke();

            // ---- ATTRACTION OF PAPER CLIPS ----
            const tipX = nailX + nailW + 5;
            for (let i = 0; i < clipsAttracted; i++) {
                const clipY = nailY + nailH/2 - 25 + (i * 10);
                const clipXOffset = activeVoltage > 0 ? (i % 2 === 0 ? 5 : 12) : 60 + i * 15;
                const clipActualY = activeVoltage > 0 ? clipY : H - 35;

                ctx.strokeStyle = activeVoltage > 0 ? "#ffc107" : "#adb5bd";
                ctx.lineWidth = 3;
                ctx.beginPath();
                ctx.arc(tipX + clipXOffset, clipActualY, 7, 0, Math.PI * 2);
                ctx.stroke();
            }

            // Dashboard
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(20, 20, 290, 130);
            ctx.strokeStyle = "rgba(0,255,102,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(20, 20, 290, 130);

            ctx.fillStyle = "#00ff66"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Electromagnet Power Analysis", 35, 45);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Coil Turns (N): ${turns}`, 35, 70);
            ctx.fillText(`Magnetic Field Strength (B): ${bFieldStrength.toFixed(2)} mT`, 35, 90);
            ctx.fillText(`Paper Clips Lifted: ${clipsAttracted}`, 35, 110);

            ctx.fillStyle = activeVoltage > 0 ? "#00ff66" : "#ffc107"; ctx.font = "bold 13px Outfit";
            ctx.fillText(`Status: ${activeVoltage > 0 ? "ELECTROMAGNET ACTIVE!" : "Switch OFF (Demagnetized)"}`, 35, 135);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 2 - EXP 3: DIFFUSION IN LIQUIDS
    ========================================================= */
    function initDiffusionLiquidsSimulator() {
        simTitle.innerText = "Form 2: Diffusion in Liquids";
        simDesc.innerText = "Observe solute particle diffusion in liquids. Watch dense blue Copper(II) Sulphate solution slowly mix with water over time from high to low concentration.";
        theoryContainer.innerHTML = `
            <h5>Form 1 &amp; 2 Lab Record: Diffusion in Liquids</h5>
            <p><strong>Aim:</strong> To investigate diffusion in liquids.</p>
            <p><strong>Apparatus:</strong> Beaker, funnel, water, copper(II) sulphate solution.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">Diffusion: High Concentration → Low Concentration</div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Fill a glass beaker with distilled water.</li>
                <li>Carefully pour concentrated Copper(II) sulphate solution beneath the water at the bottom.</li>
                <li>Observe the sharp boundary initially formed and track particle spreading over time.</li>
            </ol>
            <p><strong>Conclusion:</strong> Particles move from regions of high concentration to low concentration until evenly mixed.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-4"><label class="form-label fw-bold">Water Temp (T: <span id="dTempVal">25</span> °C)</label>
                <input type="range" class="form-range" id="dTempRange" min="10" max="80" step="5" value="25"></div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-100" id="dStartBtn"><i class="bi bi-play-fill me-1"></i>Start Diffusion</button>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="dResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Refill Beaker</button>
            </div>`;

        let tempC = 25;
        let isRunning = true;
        let timeElapsed = 0; // seconds

        document.getElementById('dTempRange').oninput = e => {
            tempC = +e.target.value;
            document.getElementById('dTempVal').innerText = tempC;
        };
        document.getElementById('dStartBtn').onclick = () => {
            isRunning = !isRunning;
            document.getElementById('dStartBtn').innerHTML = isRunning ? 
                '<i class="bi bi-pause-fill me-1"></i>Pause' : 
                '<i class="bi bi-play-fill me-1"></i>Start Diffusion';
        };
        document.getElementById('dResetBtn').onclick = () => {
            timeElapsed = 0; isRunning = true; tempC = 25;
            document.getElementById('dTempRange').value = 25; document.getElementById('dTempVal').innerText = 25;
            document.getElementById('dStartBtn').innerHTML = '<i class="bi bi-pause-fill me-1"></i>Pause';
        };

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#161922";
            ctx.fillRect(0, 0, W, H);

            if (isRunning) {
                const speedMult = 1 + (tempC / 40);
                timeElapsed += 0.05 * speedMult;
            }

            // Beaker dimensions
            const bX = W * 0.22, bY = H - 280, bW = 160, bH = 220;

            // Water / CuSO4 Mixture rendering
            // Spread factor 0 to 1
            const spreadRatio = Math.min(1, timeElapsed / 40);

            // Create gradient inside beaker representing copper sulphate solution diffusing upward
            const mixGrad = ctx.createLinearGradient(bX, bY + bH, bX, bY + 20);
            const topBlueAlpha = Math.min(0.7, spreadRatio * 0.65);
            const botBlueAlpha = Math.max(0.7, 0.95 - spreadRatio * 0.25);

            mixGrad.addColorStop(0, `rgba(13, 110, 253, ${botBlueAlpha})`);
            mixGrad.addColorStop(Math.min(1, 0.3 + spreadRatio * 0.7), `rgba(13, 202, 240, ${topBlueAlpha})`);
            mixGrad.addColorStop(1, `rgba(255, 255, 255, ${0.1 + topBlueAlpha*0.3})`);

            ctx.fillStyle = mixGrad;
            ctx.fillRect(bX + 4, bY + 20, bW - 8, bH - 20);

            // Beaker Glass Body
            ctx.fillStyle = "rgba(255, 255, 255, 0.05)";
            ctx.fillRect(bX, bY, bW, bH);
            ctx.strokeStyle = "rgba(255, 255, 255, 0.7)"; ctx.lineWidth = 3;
            ctx.strokeRect(bX, bY, bW, bH);
            ctx.fillStyle = "#343a40"; ctx.fillRect(bX - 10, bY + bH, bW + 20, 12); // base stand

            // Solute CuSO4 Particles moving upward
            const numParticles = 60;
            for (let i = 0; i < numParticles; i++) {
                const pSpread = Math.min(bH - 30, (timeElapsed * 5) + (i * 2));
                const px = bX + 15 + ((i * 17) % (bW - 30));
                const py = (bY + bH - 15) - Math.min(bH - 30, Math.random() * pSpread);

                ctx.fillStyle = "rgba(13, 110, 253, 0.85)";
                ctx.beginPath(); ctx.arc(px, py, 4, 0, Math.PI * 2); ctx.fill();
            }

            // Concentration Profile Line Chart (Right Side)
            const gX = W * 0.56, gY = 50, gW = W * 0.36, gH = 180;
            ctx.fillStyle = "rgba(0,0,0,0.5)";
            ctx.fillRect(gX, gY, gW, gH);
            ctx.strokeStyle = "rgba(255,255,255,0.2)"; ctx.lineWidth = 1;
            ctx.strokeRect(gX, gY, gW, gH);

            ctx.strokeStyle = "#fff"; ctx.lineWidth = 2;
            ctx.beginPath();
            ctx.moveTo(gX + 35, gY + 10); ctx.lineTo(gX + 35, gY + gH - 25); ctx.lineTo(gX + gW - 10, gY + gH - 25);
            ctx.stroke();

            ctx.fillStyle = "#fff"; ctx.font = "10px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Liquid Depth (Bottom → Top)", gX + gW/2 + 10, gY + gH - 8);

            // Concentration curve
            ctx.strokeStyle = "#0dcaf0"; ctx.lineWidth = 2.5;
            ctx.beginPath();
            ctx.moveTo(gX + 35, gY + 25);
            const flatLevel = gY + 25 + (gH - 50) * (1 - spreadRatio*0.5);
            ctx.quadraticCurveTo(gX + 35 + (gW - 45)*spreadRatio, flatLevel, gX + gW - 10, gY + gH - 25);
            ctx.stroke();

            // Dashboard Readout
            ctx.fillStyle = "rgba(0,0,0,0.65)";
            ctx.fillRect(gX, gY + gH + 10, gW, 80);
            ctx.strokeStyle = "rgba(0,255,102,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(gX, gY + gH + 10, gW, 80);

            ctx.fillStyle = "#00ff66"; ctx.font = "bold 13px Outfit"; ctx.textAlign = "left";
            ctx.fillText("Liquid Diffusion Rate Monitor", gX + 15, gY + gH + 30);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "12px Outfit";
            ctx.fillText(`Elapsed Time: ${timeElapsed.toFixed(1)} s`, gX + 15, gY + gH + 50);
            ctx.fillText(`Uniform Mixing Progress: ${(spreadRatio * 100).toFixed(0)}%`, gX + 15, gY + gH + 70);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       FORM 2 - EXP 4: DIFFUSION IN GASES
    ========================================================= */
    function initDiffusionGasesSimulator() {
        simTitle.innerText = "Form 2: Diffusion in Gases";
        simDesc.innerText = "Observe how invisible CO₂ gas diffuses into air inside two connected gas jars. Watch particle mixing spread over time, then test the resulting mixture with limewater to detect CO₂ presence.";

        theoryContainer.innerHTML = `
            <h5>Form 2 Lab Record: Diffusion in Gases</h5>
            <p><strong>Aim:</strong> To demonstrate diffusion in gases.</p>
            <p><strong>Apparatus:</strong> Two gas jars, carbon dioxide, limewater.</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">
                Gases diffuse: particles move from high → low concentration until evenly mixed.
            </div>
            <p><strong>Procedure:</strong></p>
            <ol>
                <li>Fill one gas jar completely with CO₂ gas and place it upside-down on top of a jar containing air.</li>
                <li>Remove the dividing cover slip to allow CO₂ and air to mix freely.</li>
                <li>After a few minutes, test samples from each jar with limewater (Ca(OH)₂).</li>
                <li>If limewater turns milky (Ca(OH)₂ + CO₂ → CaCO₃ + H₂O), CO₂ is present.</li>
            </ol>
            <p><strong>Conclusion:</strong> Gases diffuse because their particles move randomly at high speeds.</p>`;

        controlsContainer.innerHTML = `
            <div class="col-md-3">
                <label class="form-label fw-bold text-uppercase" style="font-size:0.75rem; letter-spacing:1px;">Temperature (<span id="dgTempVal" class="text-warning">25</span> °C)</label>
                <input type="range" class="form-range" id="dgTempRange" min="10" max="80" step="5" value="25">
            </div>
            <div class="col-md-3 d-flex align-items-end gap-2">
                <button class="btn btn-grad w-100" id="dgStartBtn"><i class="bi bi-play-fill me-1"></i>Open Cover Slip</button>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-outline-info w-100" id="dgLimewaterBtn"><i class="bi bi-droplet me-1"></i>Test Limewater</button>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-outline-secondary w-100" id="dgResetBtn"><i class="bi bi-arrow-counterclockwise me-1"></i>Reset</button>
            </div>
            <!-- Output Board -->
            <div class="col-12 mt-3" id="dgOutputBoard"></div>`;

        let tempC = 25;
        let isOpen = false;
        let timeElapsed = 0;
        let limewaterTested = false;

        function renderOutputBoard() {
            const spreadRatio = Math.min(1, timeElapsed / 30);
            const co2InTop    = isOpen ? (1 - spreadRatio * 0.5).toFixed(2) : "1.00";
            const co2InBot    = isOpen ? (spreadRatio * 0.5).toFixed(2) : "0.00";
            const co2Uniform  = isOpen ? (spreadRatio * 0.5).toFixed(2) : "—";
            let limewaterHtml = "";
            if (limewaterTested) {
                const milkiness = Math.min(100, spreadRatio * 120);
                limewaterHtml = `
                    <div class="col-12 mt-2">
                        <div class="rounded p-2" style="background:rgba(13,202,240,0.08); border:1px solid #0dcaf044;">
                            <span class="fw-bold" style="color:#0dcaf0;">🧪 Limewater Test Result:</span>
                            <span class="ms-2" style="color:#e0e0e0;">
                                ${milkiness > 10
                                    ? `<strong style="color:#fff;">Milky / Turbid</strong> — CO₂ detected! (CaCO₃ precipitate formed)`
                                    : `<strong style="color:#aaa;">Clear</strong> — No CO₂ detected yet. Open cover slip first.`}
                            </span>
                        </div>
                    </div>`;
            }
            document.getElementById('dgOutputBoard').innerHTML = `
                <div class="row g-2">
                    <div class="col-md-3">
                        <div class="card border-0 text-center p-2" style="background:rgba(108,99,255,0.15); border:1px solid #6c63ff44 !important;">
                            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#a89fff;">CO₂ Jar (Top)</div>
                            <div style="font-size:1.5rem;font-weight:900;color:#c8b5ff;">${co2InTop} <small style="font-size:0.85rem;">conc.</small></div>
                            <div style="font-size:0.72rem;color:#999;">Relative CO₂ fraction</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 text-center p-2" style="background:rgba(0,188,212,0.1); border:1px solid #00bcd444 !important;">
                            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#6de5f7;">Air Jar (Bottom)</div>
                            <div style="font-size:1.5rem;font-weight:900;color:#0dcaf0;">${co2InBot} <small style="font-size:0.85rem;">CO₂</small></div>
                            <div style="font-size:0.72rem;color:#999;">CO₂ diffused into bottom</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 text-center p-2" style="background:rgba(0,255,102,0.07); border:1px solid #00ff6644 !important;">
                            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#00ff66;">Mixing Progress</div>
                            <div style="font-size:1.5rem;font-weight:900;color:#69f0ae;">${(Math.min(1,timeElapsed/30)*100).toFixed(0)}%</div>
                            <div style="font-size:0.72rem;color:#999;">Time: ${timeElapsed.toFixed(1)} s</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card border-0 text-center p-2" style="background:rgba(255,193,7,0.1); border:1px solid #ffc10744 !important;">
                            <div style="font-size:0.7rem;text-transform:uppercase;letter-spacing:1px;color:#ffd54f;">Temperature</div>
                            <div style="font-size:1.5rem;font-weight:900;color:#ffc107;">${tempC} <small style="font-size:0.85rem;">°C</small></div>
                            <div style="font-size:0.72rem;color:#999;">Higher T → faster diffusion</div>
                        </div>
                    </div>
                    ${limewaterHtml}
                </div>`;
        }
        renderOutputBoard();

        document.getElementById('dgTempRange').oninput = e => {
            tempC = +e.target.value;
            document.getElementById('dgTempVal').innerText = tempC;
            renderOutputBoard();
        };
        document.getElementById('dgStartBtn').onclick = () => {
            isOpen = !isOpen;
            document.getElementById('dgStartBtn').innerHTML = isOpen
                ? '<i class="bi bi-pause-fill me-1"></i>Pause Diffusion'
                : '<i class="bi bi-play-fill me-1"></i>Resume Diffusion';
        };
        document.getElementById('dgLimewaterBtn').onclick = () => {
            limewaterTested = true;
            renderOutputBoard();
        };
        document.getElementById('dgResetBtn').onclick = () => {
            isOpen = false; timeElapsed = 0; tempC = 25; limewaterTested = false;
            document.getElementById('dgTempRange').value = 25; document.getElementById('dgTempVal').innerText = 25;
            document.getElementById('dgStartBtn').innerHTML = '<i class="bi bi-play-fill me-1"></i>Open Cover Slip';
            renderOutputBoard();
        };

        // Gas particle system
        const CO2Particles = [];
        const airParticles = [];

        for (let i = 0; i < 50; i++) {
            CO2Particles.push({ x: Math.random(), y: Math.random() * 0.5,       vx: (Math.random()-0.5)*0.012, vy: (Math.random()-0.5)*0.012, inBottom: false });
            airParticles.push({ x: Math.random(), y: 0.5 + Math.random() * 0.5, vx: (Math.random()-0.5)*0.014, vy: (Math.random()-0.5)*0.014, inTop: false });
        }

        function animate() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            const W = canvas.width, H = canvas.height;

            ctx.fillStyle = "#0f111a";
            ctx.fillRect(0, 0, W, H);

            if (isOpen) {
                const speedMult = 1 + (tempC / 40);
                timeElapsed += 0.04 * speedMult;
            }
            const spreadRatio = Math.min(1, timeElapsed / 30);

            // === GAS JAR LAYOUT ===
            const jarX = W * 0.10, jarW = W * 0.45;
            const jarTY = 30,      jarTH = H * 0.42;        // top jar (CO2)
            const jarBY = H * 0.47, jarBH = H * 0.42;       // bottom jar (Air)

            // TOP JAR — CO2 (purple/violet tint)
            const topAlpha = Math.max(0.08, 0.55 - spreadRatio * 0.3);
            ctx.fillStyle = `rgba(108, 99, 255, ${topAlpha})`;
            ctx.fillRect(jarX, jarTY, jarW, jarTH);
            ctx.strokeStyle = "rgba(200,181,255,0.7)"; ctx.lineWidth = 3;
            ctx.strokeRect(jarX, jarTY, jarW, jarTH);

            ctx.fillStyle = "rgba(200,181,255,0.9)"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Gas Jar 1 — CO₂ Gas", jarX + jarW/2, jarTY + 22);

            // CO2 label badge
            const co2Fill = `rgba(108,99,255,${Math.max(0.05, 0.45 - spreadRatio*0.25)})`;
            ctx.fillStyle = co2Fill;
            ctx.fillRect(jarX + jarW - 75, jarTY + 30, 68, 30);
            ctx.fillStyle = "#c8b5ff"; ctx.font = "bold 11px Outfit";
            ctx.fillText("CO₂ rich", jarX + jarW - 41, jarTY + 50);

            // BOTTOM JAR — Air (cyan tint)
            const botAlpha = 0.07 + spreadRatio * 0.22;
            ctx.fillStyle = `rgba(13, 202, 240, ${botAlpha})`;
            ctx.fillRect(jarX, jarBY, jarW, jarBH);
            ctx.strokeStyle = "rgba(100,220,255,0.7)"; ctx.lineWidth = 3;
            ctx.strokeRect(jarX, jarBY, jarW, jarBH);

            ctx.fillStyle = "rgba(100,220,255,0.9)"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Gas Jar 2 — Air", jarX + jarW/2, jarBY + 22);

            // Cover Slip / Open boundary
            if (!isOpen) {
                ctx.fillStyle = "rgba(255,255,255,0.9)";
                ctx.fillRect(jarX, jarBY - 5, jarW, 10);
                ctx.fillStyle = "#333"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
                ctx.fillText("▐ Cover Slip (sealed) ▌", jarX + jarW/2, jarBY + 3);
            } else {
                ctx.strokeStyle = "rgba(0,255,102,0.4)"; ctx.lineWidth = 1;
                ctx.setLineDash([6, 4]);
                ctx.beginPath(); ctx.moveTo(jarX, jarBY); ctx.lineTo(jarX + jarW, jarBY); ctx.stroke();
                ctx.setLineDash([]);
                ctx.fillStyle = "#00ff66"; ctx.font = "11px Outfit"; ctx.textAlign = "center";
                ctx.fillText("⟵ Open — Diffusion Active ⟶", jarX + jarW/2, jarBY - 6);
            }

            // ---- MOVE AND DRAW PARTICLES ----
            const speedFactor = 1 + (tempC / 40);
            const jBoundary = (jarBY - jarTY - jarTH) / 2 + jarTY + jarTH; // midpoint between jars

            CO2Particles.forEach(p => {
                p.vx += (Math.random()-0.5) * 0.004 * speedFactor;
                p.vy += (Math.random()-0.5) * 0.004 * speedFactor;
                p.vx = Math.max(-0.018, Math.min(0.018, p.vx));
                p.vy = Math.max(-0.018, Math.min(0.018, p.vy));

                p.x += p.vx; p.y += p.vy;

                // Boundary: top jar or, if open and random < spreadRatio, allow into bottom
                const canCross = isOpen && Math.random() < spreadRatio * 0.012;
                const px = jarX + p.x * jarW;
                const py = jarTY + p.y * (jarTH + (isOpen ? jarBH + (jarBY - jarTY - jarTH) : 0));

                if (p.x < 0.01) p.vx = Math.abs(p.vx);
                if (p.x > 0.99) p.vx = -Math.abs(p.vx);
                if (p.y < 0.01) p.vy = Math.abs(p.vy);

                const maxY = isOpen ? 1 : 0.5;
                if (p.y > maxY) p.vy = -Math.abs(p.vy);

                ctx.fillStyle = `rgba(168, 153, 255, 0.85)`;
                ctx.beginPath(); ctx.arc(px, py, 4, 0, Math.PI * 2); ctx.fill();
                ctx.fillStyle = "rgba(200,181,255,0.3)";
                ctx.beginPath(); ctx.arc(px, py, 7, 0, Math.PI * 2); ctx.fill();
            });

            airParticles.forEach(p => {
                p.vx += (Math.random()-0.5) * 0.004 * speedFactor;
                p.vy += (Math.random()-0.5) * 0.004 * speedFactor;
                p.vx = Math.max(-0.018, Math.min(0.018, p.vx));
                p.vy = Math.max(-0.018, Math.min(0.018, p.vy));

                p.x += p.vx; p.y += p.vy;

                if (p.x < 0.01) p.vx = Math.abs(p.vx);
                if (p.x > 0.99) p.vx = -Math.abs(p.vx);

                const minY = isOpen ? (1 - spreadRatio * 0.5) : 0.5;
                if (p.y < minY) p.vy = Math.abs(p.vy);
                if (p.y > 1)    p.vy = -Math.abs(p.vy);

                const totalH = jarTH + (jarBY - jarTY - jarTH) + jarBH;
                const px = jarX + p.x * jarW;
                const py = jarTY + p.y * totalH;

                ctx.fillStyle = "rgba(13, 202, 240, 0.75)";
                ctx.beginPath(); ctx.arc(px, py, 3.5, 0, Math.PI * 2); ctx.fill();
            });

            // === LIMEWATER TEST JAR (right panel) ===
            const lwX = W * 0.62, lwY = H * 0.15, lwW = 70, lwH = 130;
            const milkiness = Math.min(1, spreadRatio * 1.2);
            const lwR = Math.floor(255 - milkiness * 30);
            const lwG = Math.floor(255 - milkiness * 30);
            const lwB = Math.floor(255 - milkiness * 50);
            const lwAlpha = 0.3 + milkiness * 0.5;

            ctx.fillStyle = `rgba(${lwR},${lwG},${lwB},${lwAlpha})`;
            ctx.fillRect(lwX, lwY, lwW, lwH);
            ctx.strokeStyle = "rgba(255,255,255,0.5)"; ctx.lineWidth = 2;
            ctx.strokeRect(lwX, lwY, lwW, lwH);
            ctx.fillStyle = "#888"; ctx.fillRect(lwX - 5, lwY + lwH, lwW + 10, 8);

            ctx.fillStyle = "#e0e0e0"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Limewater", lwX + lwW/2, lwY - 8);
            ctx.fillStyle = milkiness > 0.1 ? "#ffffff" : "#888";
            ctx.font = "10px Outfit";
            ctx.fillText(milkiness > 0.08 ? "Milky ✓" : "Clear", lwX + lwW/2, lwY + lwH/2 + 5);

            // === CANVAS READOUT PANEL ===
            const pX = W * 0.63, pY = H * 0.42, pW = W * 0.35, pH = H * 0.52;
            ctx.fillStyle = "rgba(0,0,0,0.6)";
            ctx.fillRect(pX, pY, pW, pH);
            ctx.strokeStyle = "rgba(108,99,255,0.3)"; ctx.lineWidth = 1;
            ctx.strokeRect(pX, pY, pW, pH);

            ctx.fillStyle = "rgba(108,99,255,0.25)";
            ctx.fillRect(pX, pY, pW, 36);
            ctx.fillStyle = "#a89fff"; ctx.font = "bold 12px Outfit"; ctx.textAlign = "left";
            ctx.fillText("⚗ Gas Diffusion Analysis", pX + 12, pY + 23);

            const panelRows = [
                { label: "CO₂ Jar Concentration", val: isOpen ? `${((1 - spreadRatio*0.5)*100).toFixed(0)}%` : "100%", col: "#c8b5ff" },
                { label: "Air Jar CO₂ Content",   val: isOpen ? `${(spreadRatio*50).toFixed(0)}%` : "0%",           col: "#0dcaf0" },
                { label: "Temperature",            val: `${tempC} °C`,                                                  col: "#ffd54f" },
                { label: "Mixing Progress",        val: `${(Math.min(1,timeElapsed/30)*100).toFixed(0)}%`,            col: "#69f0ae" },
                { label: "Time Elapsed",           val: `${timeElapsed.toFixed(1)} s`,                                 col: "#e0e0e0" },
                { label: "Limewater Result",       val: milkiness > 0.08 ? "MILKY — CO₂ ✓" : "Clear — no CO₂",       col: milkiness > 0.08 ? "#fff" : "#888" },
            ];

            let ry = pY + 50;
            panelRows.forEach(r => {
                ctx.fillStyle = "rgba(255,255,255,0.05)";
                ctx.fillRect(pX + 8, ry - 14, pW - 16, 22);
                ctx.fillStyle = "#aaa"; ctx.font = "11px Outfit"; ctx.textAlign = "left";
                ctx.fillText(r.label, pX + 14, ry);
                ctx.fillStyle = r.col; ctx.font = "bold 12px Outfit"; ctx.textAlign = "right";
                ctx.fillText(r.val, pX + pW - 14, ry);
                ry += 28;
            });

            // Diffusion Rule Box
            ry += 6;
            ctx.fillStyle = "rgba(108,99,255,0.15)";
            ctx.fillRect(pX + 8, ry, pW - 16, 48);
            ctx.strokeStyle = "#6c63ff"; ctx.lineWidth = 1;
            ctx.strokeRect(pX + 8, ry, pW - 16, 48);
            ctx.fillStyle = "#fff"; ctx.font = "bold 11px Outfit"; ctx.textAlign = "left";
            ctx.fillText("📐 Diffusion Law:", pX + 14, ry + 17);
            ctx.fillStyle = "#c8b5ff"; ctx.font = "11px Outfit";
            ctx.fillText("High conc → Low conc (random motion)", pX + 14, ry + 35);

            animationId = requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       COHESION & ADHESION SIMULATOR
    ========================================================= */
    function initCohesionAdhesionSimulator() {
        simTitle.innerText = "Cohesion & Adhesion Simulator";
        simDesc.innerHTML = "Observe the behavior of water droplets on different surfaces.";
        
        controlsContainer.innerHTML = `
            <div class="col-12 text-center">
                <button class="btn btn-outline-info me-2" onclick="dropWater('glass')">Drop Water on Glass</button>
                <button class="btn btn-outline-warning" onclick="dropWater('wax')">Drop Water on Wax</button>
            </div>
        `;
        
        theoryContainer.innerHTML = `
            <p><strong>Cohesion</strong> is the attraction between molecules of the same substance. <strong>Adhesion</strong> is the attraction between molecules of different substances.</p>
            <ul>
                <li>Water on Glass: Adhesion > Cohesion. Water spreads out and wets the glass.</li>
                <li>Water on Wax: Cohesion > Adhesion. Water forms spherical beads.</li>
            </ul>
        `;

        stopAnimation();
        
        let dropType = '';
        let animProgress = 0;
        let isAnimating = false;

        window.dropWater = function(type) {
            dropType = type;
            animProgress = 0;
            isAnimating = true;
            if (!animationId) {
                animateSurfaces();
            }
        };

        function drawSurfaces() {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            const w = canvas.width, h = canvas.height;
            
            // Glass surface
            ctx.fillStyle = "rgba(173, 216, 230, 0.2)";
            ctx.fillRect(w*0.1, h*0.6, w*0.35, h*0.1);
            ctx.strokeStyle = "#87ceeb"; ctx.strokeRect(w*0.1, h*0.6, w*0.35, h*0.1);
            ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Glass Plate", w*0.275, h*0.75);

            // Wax surface
            ctx.fillStyle = "rgba(255, 255, 0, 0.1)";
            ctx.fillRect(w*0.55, h*0.6, w*0.35, h*0.1);
            ctx.strokeStyle = "#ffd700"; ctx.strokeRect(w*0.55, h*0.6, w*0.35, h*0.1);
            ctx.fillStyle = "#fff";
            ctx.fillText("Waxed Surface", w*0.725, h*0.75);

            if (dropType !== '' && isAnimating) {
                let dropY = h * 0.1 + (animProgress * h * 0.5); // Fall from top
                
                if (animProgress < 1) {
                    // Falling state
                    ctx.fillStyle = "rgba(0, 191, 255, 0.8)";
                    ctx.beginPath();
                    let x = dropType === 'glass' ? w*0.275 : w*0.725;
                    ctx.arc(x, dropY, 12, 0, Math.PI*2);
                    ctx.fill();
                    animProgress += 0.03; // fall speed
                } else {
                    // Landed state
                    let timeAfterLand = animProgress - 1;
                    if (dropType === 'glass') {
                        // Spreads out
                        let spreadWidth = Math.min(40, 15 + timeAfterLand * 100);
                        let spreadHeight = Math.max(8, 12 - timeAfterLand * 20);
                        ctx.fillStyle = "rgba(0, 191, 255, 0.5)";
                        ctx.beginPath();
                        ctx.ellipse(w*0.275, h*0.59, spreadWidth, spreadHeight, 0, 0, Math.PI*2);
                        ctx.fill();
                    } else if (dropType === 'wax') {
                        // Beads up
                        let beadRadius = Math.max(12, 15 - timeAfterLand * 10);
                        let bounceY = h*0.57 - Math.sin(timeAfterLand * Math.PI * 4) * Math.max(0, 10 - timeAfterLand * 20);
                        ctx.fillStyle = "rgba(0, 191, 255, 0.8)";
                        ctx.beginPath();
                        ctx.arc(w*0.725, bounceY, beadRadius, 0, Math.PI*2);
                        ctx.fill();
                    }
                    animProgress += 0.02;
                    if (animProgress > 3) {
                        isAnimating = false; // Stop animating after a while
                    }
                }
            } else if (dropType === 'glass') {
                 ctx.fillStyle = "rgba(0, 191, 255, 0.5)";
                 ctx.beginPath();
                 ctx.ellipse(w*0.275, h*0.59, 40, 8, 0, 0, Math.PI*2);
                 ctx.fill();
            } else if (dropType === 'wax') {
                 ctx.fillStyle = "rgba(0, 191, 255, 0.8)";
                 ctx.beginPath();
                 ctx.arc(w*0.725, h*0.57, 12, 0, Math.PI*2);
                 ctx.fill();
            }
        }

        function animateSurfaces() {
            drawSurfaces();
            if (isAnimating) {
                animationId = requestAnimationFrame(animateSurfaces);
            } else {
                animationId = null;
            }
        }
        drawSurfaces();
    }

    /* =========================================================
       CAPILLARY ACTION SIMULATOR
    ========================================================= */
    function initCapillaryActionSimulator() {
        simTitle.innerText = "Capillary Action Simulator";
        simDesc.innerHTML = "Observe how water and mercury behave in narrow capillary tubes.";
        
        controlsContainer.innerHTML = `
            <div class="col-12 text-center">
                <button class="btn btn-outline-info me-2" onclick="dipTube('water')">Dip Tube in Water</button>
                <button class="btn btn-outline-secondary" onclick="dipTube('mercury')">Dip Tube in Mercury</button>
            </div>
        `;
        
        theoryContainer.innerHTML = `
            <p><strong>Capillary Action</strong> is the movement of liquid along a surface of a solid caused by the attraction of molecules of the liquid to the molecules of the solid.</p>
            <ul>
                <li><strong>Water:</strong> Adhesion to glass is stronger than cohesion. The meniscus curves upward, and the liquid rises.</li>
                <li><strong>Mercury:</strong> Cohesion is stronger than adhesion to glass. The meniscus curves downward, and the liquid is depressed.</li>
            </ul>
        `;

        stopAnimation();
        
        let tubeDipped = '';
        let animProgress = 0;
        let isAnimating = false;

        window.dipTube = function(type) {
            tubeDipped = type;
            animProgress = 0;
            isAnimating = true;
            if (!animationId) {
                animateCapillary();
            }
        };

        function drawCapillary() {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            const w = canvas.width, h = canvas.height;
            
            // Beaker for Water
            ctx.strokeStyle = "rgba(255,255,255,0.6)"; ctx.lineWidth = 3;
            ctx.beginPath(); ctx.moveTo(w*0.1, h*0.4); ctx.lineTo(w*0.1, h*0.8); ctx.lineTo(w*0.45, h*0.8); ctx.lineTo(w*0.45, h*0.4); ctx.stroke();
            ctx.fillStyle = "rgba(0,191,255,0.3)"; ctx.fillRect(w*0.1, h*0.6, w*0.35, h*0.2);
            ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
            ctx.fillText("Water (Adhesion > Cohesion)", w*0.275, h*0.88);

            // Beaker for Mercury
            ctx.beginPath(); ctx.moveTo(w*0.55, h*0.4); ctx.lineTo(w*0.55, h*0.8); ctx.lineTo(w*0.9, h*0.8); ctx.lineTo(w*0.9, h*0.4); ctx.stroke();
            ctx.fillStyle = "rgba(169,169,169,0.8)"; ctx.fillRect(w*0.55, h*0.6, w*0.35, h*0.2);
            ctx.fillStyle = "#fff";
            ctx.fillText("Mercury (Cohesion > Adhesion)", w*0.725, h*0.88);

            if (tubeDipped === 'water') {
                // Tube
                let tubeY = isAnimating ? h*0.1 + (Math.min(1, animProgress) * h*0.1) : h*0.2; // animate tube moving down
                ctx.strokeStyle = "rgba(255,255,255,0.8)"; ctx.lineWidth = 2;
                ctx.strokeRect(w*0.26, tubeY, 16, h*0.5);
                
                // Water rises
                let waterRiseH = isAnimating ? (Math.max(0, animProgress - 1) * h*0.25) : h*0.25;
                let currentY = h*0.6 - waterRiseH;
                ctx.fillStyle = "rgba(0,191,255,0.6)";
                ctx.fillRect(w*0.26, currentY, 16, h*0.6 - currentY); 
                
                // Concave meniscus
                ctx.beginPath(); ctx.arc(w*0.26 + 8, currentY, 8, 0, Math.PI, false); ctx.fillStyle="rgba(0,0,0,0.6)"; ctx.fill();
            } else if (tubeDipped === 'mercury') {
                // Tube
                let tubeY = isAnimating ? h*0.1 + (Math.min(1, animProgress) * h*0.1) : h*0.2;
                ctx.strokeStyle = "rgba(255,255,255,0.8)"; ctx.lineWidth = 2;
                ctx.strokeRect(w*0.71, tubeY, 16, h*0.5);
                
                // Mercury falls
                let mercuryFall = isAnimating ? (Math.max(0, animProgress - 1) * h*0.05) : h*0.05;
                let currentY = h*0.6 + mercuryFall;
                ctx.fillStyle = "rgba(169,169,169,1)";
                ctx.fillRect(w*0.71, currentY, 16, h*0.8 - currentY);
                
                // Convex meniscus
                ctx.beginPath(); ctx.arc(w*0.71 + 8, currentY, 8, Math.PI, 0, false); ctx.fill();
            }
            
            if (isAnimating) {
                animProgress += 0.03;
                if (animProgress > 2) {
                    isAnimating = false;
                }
            }
        }
        
        function animateCapillary() {
            drawCapillary();
            if (isAnimating) {
                animationId = requestAnimationFrame(animateCapillary);
            } else {
                animationId = null;
            }
        }
        
        drawCapillary();
    }

    /* =========================================================
       SURFACE TENSION SIMULATOR
    ========================================================= */
    function initSurfaceTensionSimulator() {
        simTitle.innerText = "Surface Tension Simulator";
        simDesc.innerHTML = "Observe how surface tension allows a denser object to float on water.";
        
        controlsContainer.innerHTML = `
            <div class="col-12 text-center">
                <button class="btn btn-outline-info me-2" onclick="performSurfaceTension('pin')">Float Greased Pin</button>
                <button class="btn btn-outline-danger" onclick="performSurfaceTension('soap')">Add Soap (Break Tension)</button>
            </div>
        `;
        
        theoryContainer.innerHTML = `
            <p><strong>Surface Tension</strong> is the elastic tendency of a fluid surface which makes it acquire the least surface area possible.</p>
            <ul>
                <li>The cohesive forces between liquid molecules are responsible for surface tension.</li>
                <li>A carefully placed greased pin can float on water because the surface tension is strong enough to support its weight, despite steel being denser than water.</li>
                <li>Adding soap reduces the surface tension, causing the pin to sink.</li>
            </ul>
        `;

        stopAnimation();
        
        let actionState = 'initial'; // 'initial', 'floating', 'sinking'
        let animProgress = 0;
        let isAnimating = false;

        window.performSurfaceTension = function(action) {
            if (action === 'pin') {
                actionState = 'floating';
                animProgress = 0;
                isAnimating = true;
                if (!animationId) animateSurfaceTension();
            } else if (action === 'soap' && actionState === 'floating') {
                actionState = 'sinking';
                animProgress = 0;
                isAnimating = true;
                if (!animationId) animateSurfaceTension();
            }
        };

        function drawSurfaceTension() {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            const w = canvas.width, h = canvas.height;
            
            // Draw beaker
            ctx.strokeStyle = "rgba(255,255,255,0.6)"; ctx.lineWidth = 3;
            ctx.beginPath(); ctx.moveTo(w*0.3, h*0.3); ctx.lineTo(w*0.3, h*0.8); ctx.lineTo(w*0.7, h*0.8); ctx.lineTo(w*0.7, h*0.3); ctx.stroke();
            
            // Draw water
            ctx.fillStyle = "rgba(0,191,255,0.3)"; 
            ctx.fillRect(w*0.3, h*0.5, w*0.4, h*0.3);
            
            // Draw water surface (surface tension layer)
            ctx.strokeStyle = "rgba(0,191,255,0.8)"; ctx.lineWidth = 2;
            ctx.beginPath();
            
            if (actionState === 'floating') {
                // Surface depressed under pin
                let dip = isAnimating ? (Math.min(1, animProgress) * 10) : 10;
                ctx.moveTo(w*0.3, h*0.5);
                ctx.quadraticCurveTo(w*0.5, h*0.5 + dip*2, w*0.7, h*0.5);
                ctx.stroke();
                
                // Draw pin
                ctx.fillStyle = "#a0a0a0"; // Steel color
                ctx.fillRect(w*0.4, h*0.5 + dip - 2, w*0.2, 4);
                ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
                ctx.fillText("Greased Pin Floating", w*0.5, h*0.45);
            } else if (actionState === 'sinking') {
                // Surface broken, pin falling
                ctx.moveTo(w*0.3, h*0.5);
                ctx.lineTo(w*0.7, h*0.5); // flat surface again
                ctx.stroke();
                
                let fallY = h*0.5 + 10 + (Math.min(1, animProgress) * (h*0.25));
                ctx.fillStyle = "#a0a0a0";
                ctx.fillRect(w*0.4, fallY, w*0.2, 4);
                
                // Draw soap drop
                if (animProgress < 0.2) {
                    ctx.fillStyle = "rgba(255,255,255,0.8)";
                    ctx.beginPath(); ctx.arc(w*0.6, h*0.4 + animProgress*h*0.5, 6, 0, Math.PI*2); ctx.fill();
                }
                ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
                ctx.fillText("Soap breaks surface tension -> Pin sinks", w*0.5, h*0.45);
            } else {
                // Initial flat surface
                ctx.moveTo(w*0.3, h*0.5);
                ctx.lineTo(w*0.7, h*0.5);
                ctx.stroke();
                ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
                ctx.fillText("Water Surface", w*0.5, h*0.45);
            }

            if (isAnimating) {
                animProgress += 0.02;
                if (animProgress > 1.5) isAnimating = false;
            }
        }

        function animateSurfaceTension() {
            drawSurfaceTension();
            if (isAnimating) {
                animationId = requestAnimationFrame(animateSurfaceTension);
            } else {
                animationId = null;
            }
        }
        
        drawSurfaceTension();
    }

    /* =========================================================
       EXPANSION OF SOLIDS SIMULATOR
    ========================================================= */
    function initExpansionSolidsSimulator() {
        simTitle.innerText = "Expansion of Solids (Gravesande's Apparatus)";
        simDesc.innerHTML = "Observe how a metal ball expands when heated and contracts when cooled.";
        
        controlsContainer.innerHTML = `
            <div class="col-md-6 text-center">
                <label class="form-label fw-bold">Heat Control (°C)</label>
                <input type="range" class="form-range" id="heat-slider" min="20" max="300" value="20" oninput="updateTemp(this.value)">
                <div class="mt-2 fw-bold text-danger"><span id="temp-display">20</span> °C</div>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-center">
                <button class="btn btn-outline-primary" id="test-btn" onclick="testRing()">Test Drop Through Ring</button>
            </div>
        `;
        
        theoryContainer.innerHTML = `
            <p><strong>Thermal Expansion</strong> is the tendency of matter to change its shape, area, and volume in response to a change in temperature.</p>
            <ul>
                <li>When the metal ball is heated, the atoms vibrate more vigorously and push each other apart, causing the ball to expand in volume.</li>
                <li>When expanded, the ball's diameter becomes slightly larger than the inner diameter of the ring, so it cannot pass through.</li>
                <li>Upon cooling, the atoms settle closer together, the ball contracts, and it can pass through the ring again.</li>
            </ul>
        `;

        stopAnimation();
        
        let temperature = 20;
        let baseRadius = 24; // slightly less than ring inner radius
        let ringInnerRadius = 25;
        let ballY = canvas.height * 0.2;
        let ringY = canvas.height * 0.6;
        let testState = 'idle'; // idle, falling, stuck, passed
        
        window.updateTemp = function(val) {
            temperature = parseInt(val);
            document.getElementById('temp-display').innerText = temperature;
            if (testState === 'idle' || testState === 'stuck' || testState === 'passed') {
                if (testState !== 'stuck' && testState !== 'passed') {
                    // re-draw if resting above
                }
                drawExpansion(); // draw immediately when slider moves
            }
        };

        window.testRing = function() {
            if (testState === 'idle' || testState === 'stuck' || testState === 'passed') {
                testState = 'falling';
                ballY = canvas.height * 0.2; // reset height
                if (!animationId) drawExpansion();
            }
        };

        function drawExpansion() {
            ctx.clearRect(0,0,canvas.width,canvas.height);
            const w = canvas.width, h = canvas.height;
            ringY = h * 0.6;
            
            // Calculate current ball radius (expands slightly with temperature)
            let currentRadius = baseRadius + ((temperature - 20) / 280) * 3; // expands up to +3 pixels

            // Draw burner if hot
            if (temperature > 50 && testState === 'idle') {
                ctx.fillStyle = "rgba(255, 69, 0, 0.6)";
                ctx.beginPath();
                ctx.moveTo(w*0.5 - 15, h*0.4);
                ctx.lineTo(w*0.5, h*0.3);
                ctx.lineTo(w*0.5 + 15, h*0.4);
                ctx.fill();
            }
            
            // Draw Ring Support
            ctx.strokeStyle = "#888"; ctx.lineWidth = 4;
            ctx.beginPath(); ctx.moveTo(w*0.3, ringY); ctx.lineTo(w*0.45, ringY); ctx.stroke();
            
            // Draw Ring (Back half for 3D effect)
            ctx.strokeStyle = "#aaa"; ctx.lineWidth = 4;
            ctx.beginPath(); ctx.ellipse(w*0.5, ringY, ringInnerRadius + 2, 8, 0, Math.PI, Math.PI*2); ctx.stroke();
            
            // Draw Ball
            ctx.fillStyle = `rgb(${100 + temperature*0.5}, 100, 100)`;
            ctx.beginPath(); ctx.arc(w*0.5, ballY, currentRadius, 0, Math.PI*2); ctx.fill();
            ctx.strokeStyle = "#555"; ctx.lineWidth = 1; ctx.stroke();

            // Draw Ring (Front half)
            ctx.strokeStyle = "#ccc"; ctx.lineWidth = 4;
            ctx.beginPath(); ctx.ellipse(w*0.5, ringY, ringInnerRadius + 2, 8, 0, 0, Math.PI); ctx.stroke();

            // State logic
            if (testState === 'falling') {
                ballY += 5; // fall speed
                
                // Collision check
                if (ballY + currentRadius >= ringY && ballY - currentRadius < ringY + 8) {
                    if (currentRadius > ringInnerRadius) {
                        testState = 'stuck';
                        // calculate resting height using pythagoras roughly
                        let dropDist = Math.sqrt(currentRadius*currentRadius - ringInnerRadius*ringInnerRadius);
                        ballY = ringY - dropDist; 
                    }
                }
                
                if (ballY > h + 50) {
                    testState = 'passed';
                }
            } else if (testState === 'stuck') {
                // If it cools while stuck, let it fall through
                if (currentRadius <= ringInnerRadius) {
                    testState = 'falling';
                } else {
                    let dropDist = Math.sqrt(currentRadius*currentRadius - ringInnerRadius*ringInnerRadius);
                    ballY = ringY - dropDist; 
                }
            }
            
            // Status text
            ctx.fillStyle = "#fff"; ctx.font = "bold 14px Outfit"; ctx.textAlign = "center";
            if (testState === 'stuck') {
                ctx.fillStyle = "#ff4d4d";
                ctx.fillText("Ball expanded! It cannot pass through.", w*0.5, h*0.85);
            } else if (testState === 'passed') {
                ctx.fillStyle = "#4caf50";
                ctx.fillText("Ball passed through the ring successfully.", w*0.5, h*0.85);
            } else {
                ctx.fillText(`Temp: ${temperature}°C | Radius: ${currentRadius.toFixed(1)}mm (Ring: ${ringInnerRadius}mm)`, w*0.5, h*0.85);
            }

            if (testState === 'falling') {
                animationId = requestAnimationFrame(drawExpansion);
            } else {
                animationId = null;
            }
        }
        
        drawExpansion();
    }

});
</script>

<?php include_once '../includes/footer.php'; ?>
