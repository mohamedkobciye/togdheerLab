<?php
// C:\xampp\htdocs\togdheerLab\biology\index.php
$pageTitle = "Biology Laboratory";
require_once '../includes/db_connect.php';

$topic = isset($_GET['topic']) ? $_GET['topic'] : 'microscope';
$validTopics = ['microscope','cells','growth','bloodgroups','genetics','digestion','photosynthesis','systems','respiratory','nervous'];
if (!in_array($topic, $validTopics)) $topic = 'microscope';

include_once '../includes/header.php';
?>

<div class="container py-4">
    <!-- Lab Title -->
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="p-3 bg-success rounded-circle text-white d-flex align-items-center justify-content-center" style="width:60px;height:60px;background-color:var(--primary-color)!important;">
            <i class="bi bi-virus2 fs-2"></i>
        </div>
        <div>
            <h1 class="h2 mb-0 font-weight-bold">Biology Laboratory</h1>
            <p class="text-muted mb-0">Microscopy, cell anatomy, blood typing, genetics, and plant physiology simulators.</p>
        </div>
    </div>

    <div class="lab-container">
        <!-- Sidebar -->
        <div class="sidebar-menu">
            <div class="card border-0 shadow-sm glass-panel p-3">
                <h5 class="fw-bold mb-3 p-2 border-bottom" style="color:var(--primary-color);">Simulators</h5>
                <ul class="nav flex-column nav-pills gap-1">
                    <?php
                    $navItems = [
                        ['microscope',    'bi-eye-fill',         'Virtual Microscope'],
                        ['cells',         'bi-grid-1x2-fill',    'Cell Anatomy'],
                        ['bloodgroups',   'bi-droplet-fill',     'Blood Group Typing'],
                        ['genetics',      'bi-diagram-2-fill',   'Genetics & Punnett'],
                        ['growth',        'bi-flower1',          'Plant Growth Lab'],
                        ['photosynthesis','bi-sun-fill',         'Photosynthesis Rate'],
                        ['digestion',     'bi-activity',         'Digestive System'],
                        ['respiratory',   'bi-wind',             'Respiratory (Lungs)'],
                        ['nervous',       'bi-lightning-charge-fill', 'Nervous System'],
                        ['systems',       'bi-heart-pulse-fill', 'Cardiovascular System'],
                    ];
                    foreach ($navItems as $item):
                        $active = $topic === $item[0];
                    ?>
                    <li class="nav-item">
                        <a class="nav-link text-start py-2 <?php echo $active ? 'active' : 'text-dark-emphasis'; ?>"
                           href="?topic=<?php echo $item[0]; ?>"
                           style="<?php echo $active ? 'background-color:var(--primary-color)!important;' : ''; ?>">
                            <i class="bi <?php echo $item[1]; ?> me-2"></i><?php echo $item[2]; ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>

        <!-- Simulator Main -->
        <div class="main-simulation w-100 overflow-hidden">
            <div class="card border-0 shadow-sm glass-card p-4 mb-4">
                <h3 id="sim-title" class="font-weight-bold mb-1">Loading...</h3>
                <p id="sim-desc" class="text-muted small mb-3"></p>
                <div id="sim-ui-wrap"></div>
            </div>
            <div class="card border-0 shadow-sm glass-card p-4">
                <h4 class="font-weight-bold mb-3">Biological Theory</h4>
                <div id="theory-container" class="text-muted">Loading...</div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const simTitle = document.getElementById('sim-title');
    const simDesc  = document.getElementById('sim-desc');
    const simUI    = document.getElementById('sim-ui-wrap');
    const theory   = document.getElementById('theory-container');
    const topic    = '<?php echo $topic; ?>';

    const dispatchers = {
        microscope:    initMicroscope,
        cells:         initCells,
        bloodgroups:   initBloodGroups,
        genetics:      initGenetics,
        growth:        initPlantGrowth,
        photosynthesis:initPhotosynthesis,
        digestion:     initDigestion,
        respiratory:   initRespiratory,
        nervous:       initNervous,
        systems:       initSystems,
    };
    if (typeof dispatchers[topic] === 'function') {
        dispatchers[topic]();
    } else {
        // Fallback: clear simulation area if unknown topic
        simTitle.innerText = "Select a Simulator";
        simDesc.innerText = "";
        theory.innerHTML = "";
        simUI.innerHTML = "";
    }

    /* =========================================================
       1. VIRTUAL MICROSCOPE – 6 Slides
    ========================================================= */
    function initMicroscope() {
        simTitle.innerText = "Virtual Microscope Simulator";
        simDesc.innerText  = "Choose a specimen slide and adjust the coarse/fine focus dials to bring cell structures into sharp, clear focus.";
        theory.innerHTML = `
            <h5>Theory of Microscopy</h5>
            <p>Optical microscopes use glass lenses to magnify specimens up to <strong>1000×</strong>. The eyepiece magnifies the real image formed by the objective lens.</p>
            <ul>
                <li><strong>Onion Epidermis (100×):</strong> Rigid cellulose walls, no chloroplasts, stained purple nuclei.</li>
                <li><strong>Blood Smear (400×):</strong> Biconcave RBCs (no nucleus) + large WBCs with nucleus.</li>
                <li><strong>Cheek Cells (400×):</strong> Irregular animal cells, visible nucleus, no cell wall.</li>
                <li><strong>Paramecium (200×):</strong> Single-celled protist, visible cilia, macronucleus.</li>
                <li><strong>Leaf Stomata (200×):</strong> Guard cell pairs controlling CO₂ entry/exit.</li>
                <li><strong>Mitosis (400×):</strong> Onion root tip showing prophase, metaphase, anaphase.</li>
            </ul>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="d-flex align-items-center justify-content-center p-3" style="background:#050505;border-radius:12px;min-height:320px;position:relative;">
                        <div id="scopeOuter" style="position:relative;width:280px;height:280px;">
                            <div style="position:absolute;inset:0;border-radius:50%;border:8px solid #333;background:radial-gradient(ellipse at 30% 30%,#1a1a1a 0%,#000 100%);overflow:hidden;box-shadow:0 0 40px rgba(21,88,160,0.35),inset 0 0 20px rgba(0,0,0,0.8);">
                                <canvas id="scopeCanvas" width="264" height="264" style="display:block;"></canvas>
                            </div>
                            <div style="position:absolute;inset:0;border-radius:50%;border:8px solid #444;pointer-events:none;box-shadow:0 0 0 3px #222;"></div>
                        </div>
                        <div style="position:absolute;bottom:12px;right:12px;background:rgba(0,0,0,0.7);border-radius:8px;padding:6px 10px;">
                            <span id="magLevel" class="text-success fw-bold small">100×</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-camera"></i> Microscope Controls</h6>
                        <label class="form-label fw-bold small">Specimen Slide</label>
                        <select id="specimenSelect" class="form-select mb-3">
                            <option value="onion">Onion Epidermal Cells (100×)</option>
                            <option value="blood">Human Blood Smear (400×)</option>
                            <option value="cheek">Cheek Cells (400×)</option>
                            <option value="paramecium">Paramecium – Protist (200×)</option>
                            <option value="stomata">Leaf Stomata (200×)</option>
                            <option value="mitosis">Onion Root Mitosis (400×)</option>
                            <option value="bacteria">Bacteria (E. coli) (1000×)</option>
                            <option value="virus">Virus (Bacteriophage) (Electron Mic.)</option>
                            <option value="fungus">Fungus (Penicillium) (400×)</option>
                        </select>
                        <label class="form-label fw-bold small">Coarse Focus (<span id="focusVal">50</span>%)</label>
                        <input type="range" class="form-range mb-1" id="focusRange" min="0" max="100" value="50">
                        <label class="form-label fw-bold small mt-1">Fine Adjust (<span id="fineVal">50</span>%)</label>
                        <input type="range" class="form-range mb-3" id="fineRange" min="0" max="100" value="50">
                        <div class="text-center p-2 rounded fw-bold" id="focusStatus" style="color:#dc3545;background:rgba(220,53,69,0.1);">Out of Focus</div>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="scopeOutput">
                        Select a slide and adjust focus to focus.
                    </div>
                </div>
            </div>`;

        const sc   = document.getElementById('scopeCanvas');
        const sctx = sc.getContext('2d');
        const fR   = document.getElementById('focusRange');
        const fnR  = document.getElementById('fineRange');
        const spec = document.getElementById('specimenSelect');
        const fSt  = document.getElementById('focusStatus');
        const out  = document.getElementById('scopeOutput');
        const mag  = document.getElementById('magLevel');
        let animT  = 0;

        const magnifications = {onion:'100×',blood:'400×',cheek:'400×',paramecium:'200×',stomata:'200×',mitosis:'400×',bacteria:'1000×',virus:'100000×',fungus:'400×'};
        const descriptions = {
            onion:      "Observation: Rectangular onion epidermal cells clearly visible. Rigid cellulose walls form brick-like compartments. Dark purple oval nuclei visible, stained with iodine.",
            blood:      "Observation: Biconcave red blood cells (erythrocytes) visible as pink discs with pale centers. Scattered larger white blood cells (leukocytes) with purple-stained nuclei.",
            cheek:      "Observation: Irregular angular cheek epithelial cells. Each cell has a large central nucleus stained blue with methylene blue. No cell wall observed (animal cell).",
            paramecium: "Observation: Oval single-celled Paramecium with visible cilia along the outer membrane. A large bean-shaped macronucleus and small micronucleus visible at center.",
            stomata:    "Observation: Pairs of sausage-shaped guard cells surrounding a central pore (stoma). Guard cells contain chloroplasts. Stomata regulate gas exchange in leaves.",
            mitosis:    "Observation: Multiple dividing cells in different mitotic stages. Chromosomes visible as dark condensed rods. Cells in metaphase show chromosomes aligned at cell center.",
            bacteria:   "Observation: Rod-shaped bacteria (bacilli) scattered across the field. No distinct nucleus visible (prokaryotic). Often seen in clusters or chains.",
            virus:      "Observation: Electron micrograph view. Tiny bacteriophage structures visible with polyhedral heads and tail fibers. Viruses are much smaller than cells.",
            fungus:     "Observation: Branching hyphae and round spore-producing structures (conidiophores). Fungi have cell walls made of chitin.",
        };

        function getFocusLevel(){
            const combined = (parseInt(fR.value)+parseInt(fnR.value))/2;
            return Math.abs(combined-50)/50;
        }

        function drawSpecimen(){
            const blur = getFocusLevel()*18;
            sc.style.filter = blur<0.5?'none':`blur(${blur.toFixed(1)}px)`;
            sctx.clearRect(0,0,264,264);
            const s = spec.value;
            mag.innerText = magnifications[s]||'100×';
            const fl = getFocusLevel();
            if(fl<0.08){fSt.innerText="✓ In Focus (Optimal)";fSt.style.color="#0A8A3A";fSt.style.background="rgba(10,138,58,0.1)";}
            else if(fl<0.3){fSt.innerText="Slightly Blurry…";fSt.style.color="#ffc107";fSt.style.background="rgba(255,193,7,0.1)";}
            else{fSt.innerText="Out of Focus";fSt.style.color="#dc3545";fSt.style.background="rgba(220,53,69,0.1)";}
            out.innerText = fl<0.08 ? descriptions[s] : "Adjust the coarse and fine focus sliders until the image is sharp.";
            animT++;
            drawSlide(s, sctx, animT);
        }

        function drawSlide(s, c, t){
            if(s==='onion'){
                c.fillStyle="#1a0a00"; c.fillRect(0,0,264,264);
                c.strokeStyle="rgba(150,80,200,0.6)"; c.lineWidth=3;
                c.fillStyle="rgba(120,60,180,0.12)";
                for(let x=5;x<254;x+=62){for(let y=5;y<254;y+=44){
                    c.beginPath();c.rect(x,y,58,40);c.stroke();c.fill();
                    c.fillStyle="rgba(80,0,150,0.8)"; c.beginPath();c.arc(x+20+Math.random()*2,y+20,5,0,Math.PI*2);c.fill();
                    c.fillStyle="rgba(120,60,180,0.12)";
                }}
            } else if(s==='blood'){
                c.fillStyle="#1a0005"; c.fillRect(0,0,264,264);
                for(let i=0;i<32;i++){
                    const rx=20+(i*67)%220+Math.sin(i*1.7)*12, ry=20+(i*53)%220+Math.cos(i*1.3)*12;
                    c.fillStyle="rgba(200,50,60,0.75)"; c.beginPath();c.arc(rx,ry,11,0,Math.PI*2);c.fill();
                    c.fillStyle="rgba(0,0,0,0.6)"; c.beginPath();c.arc(rx,ry,5,0,Math.PI*2);c.fill();
                }
                // WBCs
                [40,160,220].forEach((bx,i)=>{
                    const by=[60,190,110][i];
                    c.fillStyle="rgba(230,200,255,0.8)"; c.beginPath();c.arc(bx,by,15,0,Math.PI*2);c.fill();
                    c.fillStyle="rgba(80,0,150,0.9)"; c.beginPath();c.arc(bx,by,7,0,Math.PI*2);c.fill();
                });
            } else if(s==='cheek'){
                c.fillStyle="#00060e"; c.fillRect(0,0,264,264);
                [[80,80,55,45],[160,140,50,40],[120,200,60,48],[200,80,45,38],[50,180,52,42]].forEach(([cx2,cy2,rx2,ry2])=>{
                    c.fillStyle="rgba(100,150,255,0.15)"; c.strokeStyle="rgba(100,150,255,0.5)"; c.lineWidth=2;
                    c.beginPath();c.ellipse(cx2,cy2,rx2,ry2,Math.random()*0.5,0,Math.PI*2);c.fill();c.stroke();
                    c.fillStyle="rgba(50,100,200,0.8)"; c.beginPath();c.ellipse(cx2,cy2,12,10,0,0,Math.PI*2);c.fill();
                });
            } else if(s==='paramecium'){
                c.fillStyle="#001508"; c.fillRect(0,0,264,264);
                const px=132+Math.sin(t*0.03)*8, py=132;
                c.fillStyle="rgba(180,255,180,0.15)"; c.strokeStyle="rgba(100,230,100,0.6)"; c.lineWidth=2;
                c.beginPath();c.ellipse(px,py,60,30,Math.sin(t*0.02)*0.3,0,Math.PI*2);c.fill();c.stroke();
                // Cilia
                c.strokeStyle="rgba(150,255,150,0.4)"; c.lineWidth=1;
                for(let a=0;a<Math.PI*2;a+=0.3){
                    const cxA=px+62*Math.cos(a), cyA=py+32*Math.sin(a);
                    c.beginPath();c.moveTo(cxA,cyA);c.lineTo(cxA+6*Math.cos(a+Math.sin(t*0.05)*0.3),cyA+6*Math.sin(a+Math.sin(t*0.05)*0.3));c.stroke();
                }
                c.fillStyle="rgba(50,180,50,0.7)"; c.beginPath();c.ellipse(px,py,20,10,0,0,Math.PI*2);c.fill();
            } else if(s==='stomata'){
                c.fillStyle="#001a05"; c.fillRect(0,0,264,264);
                c.fillStyle="rgba(60,180,60,0.15)"; c.fillRect(0,0,264,264);
                // Guard cell pairs
                [[80,80],[180,80],[80,180],[180,180],[130,130]].forEach(([gx,gy])=>{
                    c.fillStyle="rgba(0,120,40,0.7)"; c.beginPath();c.ellipse(gx-12,gy,8,18,0,0,Math.PI*2);c.fill();
                    c.beginPath();c.ellipse(gx+12,gy,8,18,0,0,Math.PI*2);c.fill();
                    c.fillStyle="rgba(0,0,0,0.7)"; c.beginPath();c.ellipse(gx,gy,5,12,0,0,Math.PI*2);c.fill();
                });
                c.fillStyle="rgba(80,200,80,0.08)";
                for(let i=0;i<8;i++){c.beginPath();c.moveTo(0,i*33);c.lineTo(264,i*33+20);c.strokeStyle="rgba(100,200,100,0.1)";c.lineWidth=1;c.stroke();}
            } else if(s==='mitosis'){
                c.fillStyle="#030008"; c.fillRect(0,0,264,264);
                // Prophase cell
                c.strokeStyle="rgba(200,100,255,0.5)"; c.lineWidth=2;
                c.beginPath();c.arc(55,55,40,0,Math.PI*2);c.stroke();
                c.fillStyle="rgba(180,80,255,0.7)";
                [[-10,-10],[0,-5],[10,-10],[-10,10],[10,10]].forEach(([dx,dy])=>{c.beginPath();c.ellipse(55+dx,55+dy,5,3,0.5,0,Math.PI*2);c.fill();});
                c.fillStyle="#aaa"; c.font="9px Outfit"; c.fillText("Prophase",18,105);
                // Metaphase cell
                c.beginPath();c.arc(185,55,40,0,Math.PI*2);c.stroke();
                c.fillStyle="rgba(255,100,200,0.8)";
                [[-15,0],[-7,0],[0,0],[7,0],[15,0]].forEach(([dx,dy])=>{c.beginPath();c.ellipse(185+dx,55+dy,5,3,0,0,Math.PI*2);c.fill();});
                c.fillStyle="#aaa"; c.fillText("Metaphase",150,105);
                // Anaphase cell
                c.beginPath();c.arc(55,185,40,0,Math.PI*2);c.stroke();
                c.fillStyle="rgba(100,200,255,0.8)";
                [[-8,-12],[0,-12],[8,-12],[-8,12],[0,12],[8,12]].forEach(([dx,dy])=>{c.beginPath();c.ellipse(55+dx,185+dy,4,3,0,0,Math.PI*2);c.fill();});
                c.fillStyle="#aaa"; c.fillText("Anaphase",20,235);
                // Telophase cell
                c.beginPath();c.arc(185,185,40,0,Math.PI*2);c.stroke();
                c.strokeStyle="rgba(0,220,150,0.5)"; c.lineWidth=2;
                c.beginPath();c.ellipse(185,175,30,15,0,0,Math.PI*2);c.stroke();
                c.beginPath();c.ellipse(185,195,30,15,0,0,Math.PI*2);c.stroke();
                c.fillStyle="#aaa"; c.fillText("Telophase",148,235);
            } else if(s==='bacteria'){
                c.fillStyle="#100b14"; c.fillRect(0,0,264,264);
                c.fillStyle="rgba(255,100,150,0.8)";
                for(let i=0;i<40;i++){
                    const bx=10+(i*53)%240, by=10+(i*37)%240;
                    c.beginPath(); c.ellipse(bx,by,6,2,Math.sin(i),0,Math.PI*2); c.fill();
                }
            } else if(s==='virus'){
                c.fillStyle="#050505"; c.fillRect(0,0,264,264);
                c.strokeStyle="rgba(150,150,150,0.8)"; c.lineWidth=2; c.fillStyle="rgba(100,100,100,0.5)";
                for(let i=0;i<5;i++){
                    const vx=40+i*45, vy=132+Math.sin(t*0.1+i)*10;
                    c.beginPath(); c.moveTo(vx,vy-15); c.lineTo(vx+10,vy-5); c.lineTo(vx+5,vy+5); c.lineTo(vx-5,vy+5); c.lineTo(vx-10,vy-5); c.closePath(); c.stroke(); c.fill();
                    c.beginPath(); c.moveTo(vx,vy+5); c.lineTo(vx,vy+20); c.stroke();
                    c.beginPath(); c.moveTo(vx,vy+20); c.lineTo(vx-8,vy+30); c.stroke();
                    c.beginPath(); c.moveTo(vx,vy+20); c.lineTo(vx+8,vy+30); c.stroke();
                }
            } else if(s==='fungus'){
                c.fillStyle="#051010"; c.fillRect(0,0,264,264);
                c.strokeStyle="rgba(100,200,255,0.6)"; c.lineWidth=4; c.lineCap="round";
                c.beginPath(); c.moveTo(132,250); c.lineTo(132,150); c.stroke();
                c.beginPath(); c.moveTo(132,150); c.lineTo(90,100); c.stroke();
                c.beginPath(); c.moveTo(132,150); c.lineTo(170,110); c.stroke();
                c.fillStyle="rgba(150,220,255,0.8)";
                for(let i=0;i<8;i++){
                    c.beginPath(); c.arc(90-10+i*3,100-20-i*8,4,0,Math.PI*2); c.fill();
                    c.beginPath(); c.arc(170+5+i*2,110-20-i*6,4,0,Math.PI*2); c.fill();
                }
            }
        }

        fR.addEventListener('input', ()=>{document.getElementById('focusVal').innerText=fR.value; drawSpecimen();});
        fnR.addEventListener('input', ()=>{document.getElementById('fineVal').innerText=fnR.value; drawSpecimen();});
        spec.addEventListener('change', drawSpecimen);
        drawSpecimen();
        setInterval(drawSpecimen, 100);
    }

    /* =========================================================
       2. CELL ANATOMY
    ========================================================= */
    function initCells(){
        simTitle.innerText = "Interactive Cell Anatomy";
        simDesc.innerText  = "Click organelles to learn their functions. Switch between Plant and Animal cell types.";
        theory.innerHTML = `
            <h5>Cell Theory</h5>
            <p>All living things are made of cells. Hooke first described cells in 1665. Cells contain specialized organelles.</p>
            <ul>
                <li><strong>Plant cell exclusives:</strong> Cell wall (cellulose), chloroplasts, large central vacuole.</li>
                <li><strong>Animal cell exclusives:</strong> Centrioles, small/no vacuoles, flexible membrane.</li>
                <li><strong>Nucleus:</strong> Houses DNA, controls cell activity.</li>
                <li><strong>Mitochondria:</strong> ATP energy production via cellular respiration.</li>
                <li><strong>Ribosomes:</strong> Protein synthesis on mRNA templates.</li>
            </ul>`;
        simUI.innerHTML = `
            <div class="row g-4 align-items-start">
                <div class="col-12 mb-2">
                    <div class="btn-group">
                        <button class="btn btn-grad" id="animalBtn">Animal Cell</button>
                        <button class="btn btn-outline-custom" id="plantBtn">Plant Cell</button>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="text-center p-3" style="background:#fff;border-radius:12px;min-height:300px;">
                        <svg id="cellSvg" viewBox="0 0 200 200" width="100%" style="max-height:340px;"></svg>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="glass-panel p-4 border border-light-subtle h-100 d-flex flex-column justify-content-center">
                        <h5 class="fw-bold mb-2" id="partName" style="color:var(--primary-color);">Click an Organelle</h5>
                        <p class="text-muted mb-2" id="partDesc">Select any colored organelle in the cell diagram to read its biological function and role in life.</p>
                        <div class="mt-2 p-2 rounded small" id="partFact" style="background:rgba(21,88,160,0.08);border-left:3px solid var(--primary-color);display:none;"></div>
                    </div>
                </div>
            </div>`;

        const organelles = {
            animal: [
                {id:'nucleus',     label:'Nucleus',      cx:100,cy:100, rx:20,ry:18, fill:'#7c3aed', stroke:'#4b0082', type:'ellipse',
                 desc:'The control center of the cell. Contains DNA organized into chromosomes.', fact:'The nucleus is enclosed by a double membrane with pores to allow RNA export.'},
                {id:'mito1',       label:'Mitochondria', cx:150,cy:70,  rx:12,ry:7,  fill:'#ea580c', stroke:'#9a3412', type:'ellipse',rot:'rotate(30 150 70)',
                 desc:'Powerhouse of the cell. Generates ATP through cellular respiration (C₆H₁₂O₆ + O₂ → CO₂ + H₂O + ATP).', fact:'Mitochondria have their own DNA and reproduce independently.'},
                {id:'mito2',       label:'Mitochondria', cx:55, cy:135, rx:11,ry:6,  fill:'#ea580c', stroke:'#9a3412', type:'ellipse',rot:'rotate(-25 55 135)',
                 desc:'Powerhouse of the cell. Generates ATP through cellular respiration.', fact:'A single cell can have thousands of mitochondria.'},
                {id:'ribo1',       label:'Ribosomes',    cx:70, cy:70,  r:4,          fill:'#1e293b', stroke:'#0f172a', type:'circle',
                 desc:'Sites of protein synthesis. Translate mRNA codons into amino acid chains.', fact:'Ribosomes are made of rRNA and protein. Found free in cytoplasm or on rough ER.'},
                {id:'ribo2',       label:'Ribosomes',    cx:135,cy:145, r:4,          fill:'#1e293b', stroke:'#0f172a', type:'circle',
                 desc:'Sites of protein synthesis.', fact:'Both prokaryotic and eukaryotic cells contain ribosomes.'},
                {id:'er',          label:'Endoplasmic Reticulum', cx:80,cy:115,rx:22,ry:8,fill:'#0ea5e9',stroke:'#0284c7',type:'ellipse',
                 desc:'Network of membranes for protein and lipid processing. Rough ER has ribosomes; Smooth ER does not.', fact:'The rough ER is continuous with the nuclear envelope.'},
                {id:'golgi',       label:'Golgi Apparatus',cx:130,cy:120,rx:18,ry:7,fill:'#eab308',stroke:'#a16207',type:'ellipse',
                 desc:'Packages and ships proteins and lipids to their destination inside or outside the cell.', fact:'Named after Camillo Golgi who discovered it in 1897.'},
                {id:'membrane',    label:'Cell Membrane', cx:100,cy:100, rx:88,ry:80, fill:'rgba(248,113,113,0.08)',stroke:'#dc2626',type:'ellipse',stroke_w:3,
                 desc:'Phospholipid bilayer surrounding the cell. Controls what enters and exits (selective permeability).', fact:'The fluid-mosaic model describes the cell membrane as a dynamic structure.'},
            ],
            plant: [
                {id:'wall',        label:'Cell Wall',      cx:100,cy:100,rx:93,ry:88,  fill:'rgba(134,239,172,0.08)',stroke:'#16a34a',type:'ellipse',stroke_w:5,
                 desc:'Rigid outer layer of cellulose providing structural support and protection. Found only in plant cells.', fact:'Cell walls prevent osmotic lysis by limiting cell expansion.'},
                {id:'membrane',    label:'Cell Membrane',  cx:100,cy:100,rx:87,ry:82,  fill:'rgba(248,113,113,0.05)',stroke:'#dc2626',type:'ellipse',stroke_w:2,
                 desc:'Phospholipid bilayer inside the cell wall controlling selective transport.', fact:'The plant cell membrane is similar to animal cells but inside the wall.'},
                {id:'nucleus',     label:'Nucleus',        cx:100,cy:100,rx:18,ry:16,  fill:'#7c3aed',stroke:'#4b0082',type:'ellipse',
                 desc:'Control center containing DNA. Directs plant growth, differentiation and reproduction.', fact:'Plant cells can have polyploid nuclei (multiple chromosome sets).'},
                {id:'chloro1',     label:'Chloroplast',    cx:55, cy:70,  rx:14,ry:9,  fill:'#15803d',stroke:'#14532d',type:'ellipse',
                 desc:'Site of photosynthesis. Contains chlorophyll which absorbs light for glucose production: 6CO₂ + 6H₂O + Light → C₆H₁₂O₆ + 6O₂.', fact:'Chloroplasts have their own DNA and were once free-living cyanobacteria.'},
                {id:'chloro2',     label:'Chloroplast',    cx:145,cy:75,  rx:13,ry:8,  fill:'#15803d',stroke:'#14532d',type:'ellipse',
                 desc:'Site of photosynthesis containing thylakoid membranes (light reactions) and stroma (Calvin cycle).', fact:'A leaf cell can contain 20–100 chloroplasts.'},
                {id:'vacuole',     label:'Central Vacuole',cx:100,cy:108, rx:40,ry:36, fill:'rgba(147,197,253,0.3)',stroke:'#3b82f6',type:'ellipse',
                 desc:'Large water-filled organelle maintaining turgor pressure for structural support in plants. Can occupy 90% of cell volume.', fact:'The central vacuole stores water, ions, and waste products.'},
                {id:'mito',        label:'Mitochondria',   cx:155,cy:130, rx:10,ry:6,  fill:'#ea580c',stroke:'#9a3412',type:'ellipse',
                 desc:'ATP generation via cellular respiration (occurs even in plant cells alongside photosynthesis).', fact:'Plants respire continuously, even in the light.'},
            ]
        };

        let cellType = 'animal';
        function renderCell(type) {
            const svg = document.getElementById('cellSvg');
            const list = organelles[type];
            let inner = '';
            list.forEach(o => {
                const sw = o.stroke_w || 1.5;
                if(o.type==='ellipse'){
                    inner += `<ellipse class="cell-org" data-name="${o.label}" data-desc="${o.desc}" data-fact="${o.fact||''}"
                        cx="${o.cx}" cy="${o.cy}" rx="${o.rx}" ry="${o.ry}" fill="${o.fill}" stroke="${o.stroke}" stroke-width="${sw}" style="cursor:pointer;"
                        ${o.rot?`transform="${o.rot}"`:''}/>`;
                } else {
                    inner += `<circle class="cell-org" data-name="${o.label}" data-desc="${o.desc}" data-fact="${o.fact||''}"
                        cx="${o.cx}" cy="${o.cy}" r="${o.r}" fill="${o.fill}" stroke="${o.stroke}" stroke-width="1" style="cursor:pointer;"/>`;
                }
            });
            svg.innerHTML = inner;
            document.querySelectorAll('.cell-org').forEach(el=>{
                el.addEventListener('click',()=>{
                    document.getElementById('partName').innerText=el.getAttribute('data-name');
                    document.getElementById('partDesc').innerText=el.getAttribute('data-desc');
                    const fact=el.getAttribute('data-fact');
                    const factEl=document.getElementById('partFact');
                    if(fact){factEl.innerText='💡 '+fact;factEl.style.display='block';}else{factEl.style.display='none';}
                });
            });
        }
        document.getElementById('animalBtn').onclick=()=>{cellType='animal';renderCell('animal');document.getElementById('animalBtn').classList.add('active');document.getElementById('plantBtn').classList.remove('active');};
        document.getElementById('plantBtn').onclick=()=>{cellType='plant';renderCell('plant');document.getElementById('plantBtn').classList.add('active');document.getElementById('animalBtn').classList.remove('active');};
        renderCell('animal');
    }

    /* =========================================================
       3. BLOOD GROUP TYPING
    ========================================================= */
    function initBloodGroups(){
        simTitle.innerText = "ABO & Rh Blood Group Typing";
        simDesc.innerText  = "Select patient blood, add antibody sera to each well, and observe agglutination reactions to determine blood type.";
        theory.innerHTML = `
            <h5>ABO Blood Group System</h5>
            <p>Blood groups are determined by <strong>antigens</strong> on red blood cells (RBCs) and <strong>antibodies</strong> in plasma.</p>
            <table class="table table-sm table-bordered small mt-2">
                <thead class="table-success"><tr><th>Blood Group</th><th>Antigens on RBC</th><th>Antibodies in Plasma</th><th>Can Donate To</th><th>Can Receive From</th></tr></thead>
                <tbody>
                    <tr><td><strong>A</strong></td><td>A antigen</td><td>Anti-B</td><td>A, AB</td><td>A, O</td></tr>
                    <tr><td><strong>B</strong></td><td>B antigen</td><td>Anti-A</td><td>B, AB</td><td>B, O</td></tr>
                    <tr><td><strong>AB</strong></td><td>A and B</td><td>None</td><td>AB only</td><td>All (Universal Receiver)</td></tr>
                    <tr><td><strong>O</strong></td><td>None</td><td>Anti-A and Anti-B</td><td>All (Universal Donor)</td><td>O only</td></tr>
                </tbody>
            </table>
            <p class="mt-2"><strong>Rh Factor:</strong> Rh+ means the D antigen is present. Rh- means absent. Rh incompatibility can cause haemolytic disease of the newborn.</p>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-droplet-fill text-danger"></i> Patient Blood Sample</h6>
                        <label class="form-label fw-bold small">Select Blood Group to Test</label>
                        <select id="bloodSelect" class="form-select mb-4">
                            <option value="A+">Blood Group A+ (Rh positive)</option>
                            <option value="A-">Blood Group A- (Rh negative)</option>
                            <option value="B+">Blood Group B+</option>
                            <option value="B-">Blood Group B-</option>
                            <option value="AB+">Blood Group AB+</option>
                            <option value="AB-">Blood Group AB-</option>
                            <option value="O+">Blood Group O+</option>
                            <option value="O-">Blood Group O-</option>
                        </select>
                        <h6 class="fw-bold mb-3">Antibody Wells</h6>
                        <div class="d-flex gap-3 mb-4" id="wells">
                            <div class="text-center">
                                <div id="wellA" class="rounded-circle border border-secondary d-flex align-items-center justify-content-center fw-bold" style="width:80px;height:80px;background:#fee2e2;font-size:11px;transition:all 0.5s;">Anti-A<br>serum</div>
                                <div class="small mt-1 text-muted">Anti-A</div>
                            </div>
                            <div class="text-center">
                                <div id="wellB" class="rounded-circle border border-secondary d-flex align-items-center justify-content-center fw-bold" style="width:80px;height:80px;background:#dbeafe;font-size:11px;transition:all 0.5s;">Anti-B<br>serum</div>
                                <div class="small mt-1 text-muted">Anti-B</div>
                            </div>
                            <div class="text-center">
                                <div id="wellRh" class="rounded-circle border border-secondary d-flex align-items-center justify-content-center fw-bold" style="width:80px;height:80px;background:#fef9c3;font-size:11px;transition:all 0.5s;">Anti-D<br>(Rh) serum</div>
                                <div class="small mt-1 text-muted">Anti-Rh (D)</div>
                            </div>
                        </div>
                        <button class="btn btn-grad w-100" id="testBtn"><i class="bi bi-eyedropper me-2"></i>Add Blood &amp; Test</button>
                    </div>
                </div>
                <div class="col-md-6 d-flex flex-column gap-3">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-2">Test Results</h6>
                        <table class="table table-sm table-bordered" id="resultsTable">
                            <thead class="table-success"><tr><th>Serum</th><th>Reaction</th><th>Result</th></tr></thead>
                            <tbody>
                                <tr><td>Anti-A</td><td id="reA">—</td><td id="reATxt">—</td></tr>
                                <tr><td>Anti-B</td><td id="reB">—</td><td id="reBTxt">—</td></tr>
                                <tr><td>Anti-Rh</td><td id="reRh">—</td><td id="reRhTxt">—</td></tr>
                            </tbody>
                        </table>
                        <div class="text-center p-3 rounded fw-bold fs-5" id="bloodResult" style="background:rgba(21,88,160,0.1);border:2px solid var(--primary-color);">
                            Run test to reveal blood group
                        </div>
                    </div>
                    <div class="p-3 bg-light rounded text-dark small" id="bloodInfo">
                        Blood typing is essential for safe blood transfusions and organ transplantation.
                    </div>
                </div>
            </div>`;

        const bloodData = {
            'A+': {A:true,B:false,Rh:true},  'A-': {A:true,B:false,Rh:false},
            'B+': {A:false,B:true,Rh:true},  'B-': {A:false,B:true,Rh:false},
            'AB+':{A:true,B:true,Rh:true},   'AB-':{A:true,B:true,Rh:false},
            'O+': {A:false,B:false,Rh:true}, 'O-': {A:false,B:false,Rh:false},
        };
        const transfusion = {
            'A+': {donate:'A+, AB+', receive:'A+, A-, O+, O-'},
            'A-': {donate:'A+, A-, AB+, AB-', receive:'A-, O-'},
            'B+': {donate:'B+, AB+', receive:'B+, B-, O+, O-'},
            'B-': {donate:'B+, B-, AB+, AB-', receive:'B-, O-'},
            'AB+':{donate:'AB+ only', receive:'All groups (Universal Receiver)'},
            'AB-':{donate:'AB+, AB-', receive:'A-, B-, AB-, O-'},
            'O+': {donate:'A+, B+, AB+, O+', receive:'O+, O-'},
            'O-': {donate:'All groups (Universal Donor)', receive:'O- only'},
        };

        document.getElementById('testBtn').onclick = () => {
            const grp = document.getElementById('bloodSelect').value;
            const d = bloodData[grp];
            function react(wellId, reId, reTxtId, isReact){
                const well=document.getElementById(wellId);
                if(isReact){
                    well.style.background='#7f1d1d';
                    well.style.color='#fff';
                    well.innerHTML='AGGLUTINATION<br>⚠️';
                    document.getElementById(reId).innerHTML='<span class="badge bg-danger">+</span>';
                    document.getElementById(reTxtId).innerText='Agglutination (Positive)';
                } else {
                    well.style.background='#f0fdf4';
                    well.innerHTML='No clumping<br>✓';
                    document.getElementById(reId).innerHTML='<span class="badge bg-success">–</span>';
                    document.getElementById(reTxtId).innerText='No reaction (Negative)';
                }
            }
            react('wellA','reA','reATxt',d.A);
            react('wellB','reB','reBTxt',d.B);
            react('wellRh','reRh','reRhTxt',d.Rh);
            document.getElementById('bloodResult').innerText = `Blood Group: ${grp}`;
            const tr=transfusion[grp];
            document.getElementById('bloodInfo').innerHTML=`
                <strong>Blood Group ${grp}</strong><br>
                🩸 <strong>Can Donate To:</strong> ${tr.donate}<br>
                💉 <strong>Can Receive From:</strong> ${tr.receive}<br>
                <small class="text-muted mt-1 d-block">Rh ${d.Rh?'positive (+): D antigen present on RBCs.':'negative (−): No D antigen on RBCs.'}</small>`;
        };
    }

    /* =========================================================
       4. GENETICS & PUNNETT SQUARE
    ========================================================= */
    function initGenetics(){
        simTitle.innerText = "Genetics & Punnett Square";
        simDesc.innerText  = "Select parent genotypes and visualize offspring allele combinations for monohybrid and dihybrid crosses.";
        theory.innerHTML = `
            <h5>Mendelian Genetics</h5>
            <p>Gregor Mendel established the laws of inheritance using pea plants. Alleles segregate during gamete formation.</p>
            <ul>
                <li><strong>Dominant allele (T):</strong> Masks recessive; expressed in TT and Tt.</li>
                <li><strong>Recessive allele (t):</strong> Only expressed in tt (homozygous recessive).</li>
                <li><strong>Genotypic ratio Tt×Tt:</strong> 1 TT : 2 Tt : 1 tt</li>
                <li><strong>Phenotypic ratio:</strong> 3 Dominant : 1 Recessive</li>
                <li><strong>Codominance:</strong> Both alleles expressed equally (e.g. ABO blood group).</li>
            </ul>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-5">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3">Select Parent Genotypes</h6>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Trait Gene (Dominant = T)</label>
                            <select id="traitSelect" class="form-select">
                                <option value="height">Height (T=Tall, t=Short)</option>
                                <option value="color">Seed Color (Y=Yellow, y=Green)</option>
                                <option value="shape">Seed Shape (R=Round, r=Wrinkled)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Parent 1 Genotype</label>
                            <select id="p1Select" class="form-select">
                                <option value="TT">TT (Homozygous Dominant)</option>
                                <option value="Tt" selected>Tt (Heterozygous)</option>
                                <option value="tt">tt (Homozygous Recessive)</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold small">Parent 2 Genotype</label>
                            <select id="p2Select" class="form-select">
                                <option value="TT">TT (Homozygous Dominant)</option>
                                <option value="Tt" selected>Tt (Heterozygous)</option>
                                <option value="tt">tt (Homozygous Recessive)</option>
                            </select>
                        </div>
                        <button class="btn btn-grad w-100" id="crossBtn"><i class="bi bi-shuffle me-2"></i>Perform Cross</button>
                    </div>
                </div>
                <div class="col-md-7">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3">Punnett Square</h6>
                        <div id="punnettGrid" class="mb-3"></div>
                        <div id="ratioOutput" class="p-3 bg-light rounded text-dark small"></div>
                    </div>
                </div>
            </div>`;

        document.getElementById('crossBtn').onclick = () => {
            const p1 = document.getElementById('p1Select').value;
            const p2 = document.getElementById('p2Select').value;
            const a1=[p1[0],p1[1]], a2=[p2[0],p2[1]];
            const trait = document.getElementById('traitSelect').value;
            const names = {height:['Tall','Short','T','t'], color:['Yellow','Green','Y','y'], shape:['Round','Wrinkled','R','r']};
            const [domName,recName,dom,rec] = names[trait];
            // Map alleles
            const map=(a)=> a==='T'?dom:rec;
            const g=[[a1[0]+a2[0],a1[0]+a2[1]],[a1[1]+a2[0],a1[1]+a2[1]]];
            let html=`<table class="table table-bordered text-center mb-0" style="max-width:300px;">
                <thead><tr><th></th><th style="background:rgba(21,88,160,0.15)">${map(a2[0])}</th><th style="background:rgba(21,88,160,0.15)">${map(a2[1])}</th></tr></thead><tbody>`;
            let counts={TT:0,Tt:0,tt:0};
            g.forEach((row,ri)=>{
                html+=`<tr><th style="background:rgba(21,88,160,0.15)">${map(a1[ri])}</th>`;
                row.forEach(cell=>{
                    const sorted=[...cell].sort().join('');
                    counts[sorted]=(counts[sorted]||0)+1;
                    const isDom=sorted!=='tt';
                    html+=`<td style="background:${isDom?'rgba(21,88,160,0.15)':'rgba(220,53,69,0.1)'};font-weight:bold;">${sorted}</td>`;
                });
                html+='</tr>';
            });
            html+='</tbody></table>';
            document.getElementById('punnettGrid').innerHTML=html;
            const domCount=(counts.TT||0)+(counts.Tt||0), recCount=counts.tt||0;
            document.getElementById('ratioOutput').innerHTML=`
                <strong>Genotypic Ratio:</strong> ${counts.TT||0} TT : ${counts.Tt||0} Tt : ${recCount} tt<br>
                <strong>Phenotypic Ratio:</strong> ${domCount} ${domName} : ${recCount} ${recName}<br>
                <strong>Probability of ${domName}:</strong> ${(domCount/4*100).toFixed(0)}% &nbsp;|&nbsp; <strong>${recName}:</strong> ${(recCount/4*100).toFixed(0)}%`;
        };
        document.getElementById('crossBtn').click();
    }

    /* =========================================================
       5. PLANT GROWTH
    ========================================================= */
    function initPlantGrowth(){
        simTitle.innerText = "Plant Growth & Photosynthesis Lab";
        simDesc.innerText  = "Adjust sunlight, water, and CO₂ to grow a virtual plant over 5 days.";
        theory.innerHTML = `
            <h5>Photosynthesis</h5>
            <p>Photosynthesis converts light energy into chemical energy stored as glucose:</p>
            <div class="p-3 bg-light rounded text-dark font-monospace mb-3">6CO₂ + 6H₂O + Light → C₆H₁₂O₆ + 6O₂</div>
            <ul>
                <li>Light provides energy; CO₂ provides carbon; water provides hydrogen.</li>
                <li>Optimal light, water, and CO₂ maximize growth rate.</li>
                <li>Excess or deficiency of any factor becomes the limiting factor.</li>
            </ul>`;
        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#1a202c;">
                        <canvas id="plantCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column justify-content-between">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-flower1"></i> Growth Variables</h6>
                        <div class="mb-2"><label class="form-label fw-bold small">Sunlight</label>
                            <select id="sunSelect" class="form-select">
                                <option value="low">Low (Partial Shade)</option>
                                <option value="opt" selected>Optimal (Full Sun)</option>
                                <option value="high">High (Scorching)</option>
                            </select></div>
                        <div class="mb-2"><label class="form-label fw-bold small">Watering</label>
                            <select id="waterSelect" class="form-select">
                                <option value="none">Dehydrated (None)</option>
                                <option value="opt" selected>Moderate (Perfect)</option>
                                <option value="flood">Flooded (Excess)</option>
                            </select></div>
                        <div class="mb-3"><label class="form-label fw-bold small">CO₂ Level</label>
                            <select id="co2Select" class="form-select">
                                <option value="low">Low CO₂</option>
                                <option value="opt" selected>Normal CO₂ (400 ppm)</option>
                                <option value="high">Elevated CO₂</option>
                            </select></div>
                        <button class="btn btn-grad w-100" id="growBtn"><i class="bi bi-arrow-up-right-circle-fill me-1"></i>Grow 5 Days</button>
                    </div>
                    <div class="p-3 bg-light rounded text-dark font-monospace small" id="growthOutput">
                        Status: Seed planted. Adjust conditions and click Grow.
                    </div>
                </div>
            </div>`;

        const pc=document.getElementById('plantCanvas');
        const pctx=pc.getContext('2d');
        pc.width=pc.parentElement.clientWidth; pc.height=pc.parentElement.clientWidth*(9/16);

        let growH=0,targetH=0,plantState="healthy";
        document.getElementById('growBtn').onclick=()=>{
            const sun=document.getElementById('sunSelect').value;
            const water=document.getElementById('waterSelect').value;
            const co2=document.getElementById('co2Select').value;
            const out=document.getElementById('growthOutput');
            growH=0;
            if(water==='none'){targetH=20;plantState="wilted";out.innerHTML="Result: Drought stress. No water → turgor pressure lost → plant wilts.";}
            else if(water==='flood'){targetH=35;plantState="rotten";out.innerHTML="Result: Root rot. Flooded soil lacks oxygen → anaerobic conditions → roots decay.";}
            else if(sun==='high'&&water==='opt'){targetH=50;plantState="sunburnt";out.innerHTML="Result: Scorched. Excess solar radiation damages chlorophyll → photoinhibition.";}
            else if(sun==='opt'&&water==='opt'&&co2==='opt'){targetH=120;plantState="healthy";out.innerHTML="Result: ✓ Optimal growth! All factors balanced → maximum photosynthesis → tall healthy plant.";}
            else if(co2==='high'&&sun==='opt'){targetH=100;plantState="healthy";out.innerHTML="Result: Elevated CO₂ boosts photosynthesis rate. Slightly improved growth.";}
            else if(co2==='low'){targetH=60;plantState="moderate";out.innerHTML="Result: CO₂ is limiting factor. Growth reduced despite good light and water.";}
            else{targetH=75;plantState="moderate";out.innerHTML="Result: Sub-optimal. Adjust one variable to improve yield.";}
        };

        function drawPlant(){
            pctx.clearRect(0,0,pc.width,pc.height);
            const px=pc.width/2, py=pc.height-40;
            // Soil
            pctx.fillStyle="#5d4037"; pctx.beginPath();
            pctx.moveTo(px-45,py); pctx.lineTo(px+45,py); pctx.lineTo(px+28,py+38); pctx.lineTo(px-28,py+38); pctx.closePath(); pctx.fill();
            pctx.fillStyle="#6d4c41"; pctx.fillRect(px-50,py-6,100,6);
            if(growH<targetH) growH+=0.7;
            if(growH>0){
                pctx.strokeStyle=plantState==='wilted'||plantState==='sunburnt'?"#8d6e63":"#0A8A3A";
                pctx.lineWidth=7; pctx.lineCap="round";
                pctx.beginPath(); pctx.moveTo(px,py-5);
                if(plantState==='wilted') pctx.bezierCurveTo(px,py-5,px-18,py-growH*0.5,px-22,py-5-growH);
                else pctx.lineTo(px,py-5-growH);
                pctx.stroke();
                if(growH>25){
                    const leafColor=plantState==='rotten'?"#6d4c41":plantState==='wilted'?"#a1887f":plantState==='sunburnt'?"#c8a86b":"#075A26";
                    pctx.fillStyle=leafColor;
                    pctx.beginPath();pctx.ellipse(px-18,py-growH*0.45,14,6,-0.5,0,Math.PI*2);pctx.fill();
                    pctx.beginPath();pctx.ellipse(px+18,py-growH*0.65,16,7,0.5,0,Math.PI*2);pctx.fill();
                    if(growH>70){
                        pctx.beginPath();pctx.ellipse(px-16,py-growH*0.8,12,5,-0.4,0,Math.PI*2);pctx.fill();
                        pctx.beginPath();pctx.ellipse(px+14,py-growH*0.9,13,5,0.4,0,Math.PI*2);pctx.fill();
                    }
                }
                if(plantState==='healthy'&&growH>=110){
                    const fx=px,fy=py-5-growH;
                    pctx.fillStyle="#ffc107";
                    for(let i=0;i<7;i++){pctx.beginPath();pctx.arc(fx+12*Math.cos(i*Math.PI/3.5),fy+12*Math.sin(i*Math.PI/3.5),9,0,Math.PI*2);pctx.fill();}
                    pctx.fillStyle="#e6007e"; pctx.beginPath();pctx.arc(fx,fy,9,0,Math.PI*2);pctx.fill();
                }
            }
            requestAnimationFrame(drawPlant);
        }
        drawPlant();
    }

    /* =========================================================
       6. PHOTOSYNTHESIS RATE
    ========================================================= */
    function initPhotosynthesis(){
        simTitle.innerText = "Photosynthesis Rate Experiment";
        simDesc.innerText  = "Simulate the Elodea experiment. Count oxygen bubbles produced at different light intensities and CO₂ levels.";
        theory.innerHTML = `
            <h5>Limiting Factors of Photosynthesis</h5>
            <p>The rate of photosynthesis is controlled by whichever factor is in shortest supply — the <strong>limiting factor</strong>.</p>
            <ul>
                <li><strong>Light intensity:</strong> More photons → more photosystems activated → higher rate (up to saturation).</li>
                <li><strong>CO₂ concentration:</strong> More CO₂ → more substrate for Calvin cycle → higher rate.</li>
                <li><strong>Temperature:</strong> Enzymes work faster up to ~35°C; above this they denature.</li>
            </ul>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle" style="background:#00080a;">
                        <canvas id="photoCanvas"></canvas>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="glass-panel p-3 border border-light-subtle mb-3">
                        <h6 class="fw-bold mb-3"><i class="bi bi-sun-fill text-warning"></i> Experimental Variables</h6>
                        <label class="form-label fw-bold small">Light Intensity (<span id="lightIntVal">50</span>%)</label>
                        <input type="range" class="form-range mb-3" id="lightIntRange" min="0" max="100" value="50">
                        <label class="form-label fw-bold small">CO₂ Concentration (<span id="co2IntVal">50</span>%)</label>
                        <input type="range" class="form-range mb-3" id="co2IntRange" min="0" max="100" value="50">
                        <label class="form-label fw-bold small">Temperature (<span id="tempIntVal">25</span>°C)</label>
                        <input type="range" class="form-range mb-3" id="tempIntRange" min="5" max="50" value="25" step="5">
                    </div>
                    <div class="p-3 bg-light rounded text-dark small" id="photoOutput">
                        Adjust sliders to control photosynthesis rate.
                    </div>
                </div>
            </div>`;

        const pc=document.getElementById('photoCanvas');
        const pctx=pc.getContext('2d');
        pc.width=pc.parentElement.clientWidth; pc.height=pc.parentElement.clientWidth*(9/16);

        let lightInt=50, co2Int=50, tempInt=25;
        let bubbles=[], bubblesPerSec=0, bubbleTimer=0;

        function calcRate(){ 
            const effTemp = tempInt>35 ? Math.max(0,1-(tempInt-35)*0.08) : tempInt/35;
            return (lightInt/100)*(co2Int/100)*effTemp;
        }

        function updateSliders(){
            lightInt=+document.getElementById('lightIntRange').value;
            co2Int=+document.getElementById('co2IntRange').value;
            tempInt=+document.getElementById('tempIntRange').value;
            document.getElementById('lightIntVal').innerText=lightInt;
            document.getElementById('co2IntVal').innerText=co2Int;
            document.getElementById('tempIntVal').innerText=tempInt;
            const rate=calcRate();
            bubblesPerSec=Math.floor(rate*12);
            document.getElementById('photoOutput').innerHTML=`
                <strong>Rate:</strong> ${bubblesPerSec} bubbles/sec<br>
                <strong>Light:</strong> ${lightInt}% | <strong>CO₂:</strong> ${co2Int}% | <strong>Temp:</strong> ${tempInt}°C<br>
                <strong>Limiting factor:</strong> ${lightInt<=co2Int?'Light Intensity':'CO₂ Concentration'}${tempInt>35?' + High Temperature':tempInt<15?' + Low Temperature':''}`;
        }
        ['lightIntRange','co2IntRange','tempIntRange'].forEach(id=>document.getElementById(id).oninput=updateSliders);
        updateSliders();

        let frame=0;
        function animate(){
            frame++;
            pctx.clearRect(0,0,pc.width,pc.height);
            // Water background
            const wg=pctx.createLinearGradient(0,0,0,pc.height);
            wg.addColorStop(0,'#001f2e'); wg.addColorStop(1,'#003344');
            pctx.fillStyle=wg; pctx.fillRect(0,0,pc.width,pc.height);
            // Light rays
            const rays=Math.floor(lightInt/15);
            for(let r=0;r<rays;r++){
                const rx=pc.width*0.1+r*(pc.width*0.85/rays);
                const rg=pctx.createLinearGradient(rx,0,rx,pc.height*0.5);
                rg.addColorStop(0,`rgba(255,255,150,${lightInt/200})`);
                rg.addColorStop(1,'transparent');
                pctx.fillStyle=rg; pctx.fillRect(rx-6,0,12,pc.height*0.5);
            }
            // Elodea plant
            const plx=pc.width/2, ply=pc.height-30;
            for(let s=0;s<5;s++){
                pctx.strokeStyle="#0a5c1a"; pctx.lineWidth=5;
                pctx.beginPath(); pctx.moveTo(plx+s*18-36,ply);
                pctx.bezierCurveTo(plx+s*18-36,ply-60,plx+s*18-25,ply-100,plx+s*18-20,ply-130);
                pctx.stroke();
                // Leaves
                for(let l=0;l<3;l++){
                    const lx=plx+s*18-20, ly=ply-40-l*45;
                    pctx.fillStyle="#0d7a27"; pctx.beginPath(); pctx.ellipse(lx-12,ly,14,5,-0.5,0,Math.PI*2); pctx.fill();
                    pctx.beginPath(); pctx.ellipse(lx+10,ly-10,12,5,0.5,0,Math.PI*2); pctx.fill();
                }
            }
            // Bubbles
            if(frame%Math.max(2,Math.floor(12/Math.max(0.1,calcRate())))===0 && bubblesPerSec>0){
                for(let b=0;b<Math.max(1,Math.floor(calcRate()*2));b++){
                    bubbles.push({x:pc.width/2+(Math.random()-0.5)*100,y:pc.height-50,r:Math.random()*4+2,vy:-(Math.random()*1.5+0.8),vx:(Math.random()-0.5)*0.5,life:0});
                }
            }
            bubbles=bubbles.filter(b=>b.y>-20&&b.life<200);
            bubbles.forEach(b=>{
                b.y+=b.vy; b.x+=b.vx; b.life++;
                pctx.strokeStyle=`rgba(100,200,255,${0.8-b.life/200})`;
                pctx.lineWidth=1.5;
                pctx.beginPath(); pctx.arc(b.x,b.y,b.r,0,Math.PI*2); pctx.stroke();
            });
            // Info overlay
            pctx.fillStyle="rgba(0,0,0,0.6)"; pctx.fillRect(8,8,170,50);
            pctx.fillStyle="#0dcaf0"; pctx.font="12px Outfit";
            pctx.fillText(`Bubbles/sec: ${bubblesPerSec}`,16,28);
            pctx.fillText(`Light: ${lightInt}% | CO₂: ${co2Int}%`,16,48);
            requestAnimationFrame(animate);
        }
        animate();
    }

    /* =========================================================
       7. DIGESTIVE SYSTEM
    ========================================================= */
    function initDigestion(){
        simTitle.innerText = "Digestive System – Food Passage";
        simDesc.innerText  = "Click each organ to learn its role in digestion. Follow the food bolus from mouth to large intestine.";
        theory.innerHTML = `
            <h5>Human Digestive System</h5>
            <p>Digestion breaks down polymers into monomers for absorption into the bloodstream:</p>
            <ul>
                <li><strong>Mouth:</strong> Mechanical digestion (chewing) + amylase breaks starch → maltose.</li>
                <li><strong>Stomach:</strong> Hydrochloric acid (pH 2) + pepsin breaks proteins → peptides.</li>
                <li><strong>Small Intestine:</strong> Bile emulsifies fats; pancreatic enzymes complete digestion. Villi absorb nutrients.</li>
                <li><strong>Large Intestine:</strong> Water absorption; bacteria decompose remaining matter.</li>
            </ul>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-6">
                    <svg viewBox="0 0 260 420" width="100%" style="background:#050c15;border-radius:12px;max-height:420px;">
                        <!-- Head/Mouth -->
                        <ellipse cx="130" cy="35" rx="35" ry="28" fill="#f5c6a0" stroke="#c9956a" stroke-width="2"/>
                        <text x="130" y="39" text-anchor="middle" font-size="10" fill="#333">Mouth</text>
                        <!-- Oesophagus -->
                        <rect x="122" y="62" width="16" height="60" rx="6" fill="#e8a87c" stroke="#c97a50" stroke-width="1.5" class="organ-btn" data-org="oesophagus"/>
                        <text x="150" y="95" font-size="9" fill="#e8a87c">Oesophagus</text>
                        <!-- Stomach -->
                        <ellipse cx="115" cy="158" rx="45" ry="35" fill="#cc6666" stroke="#993333" stroke-width="2" class="organ-btn" data-org="stomach"/>
                        <text x="115" y="162" text-anchor="middle" font-size="10" fill="#fff" font-weight="bold">Stomach</text>
                        <!-- Small Intestine (coil) -->
                        <path d="M130 195 Q170 210 160 240 Q150 265 120 265 Q90 265 85 240 Q80 215 110 215 Q140 215 145 240 Q150 260 130 270" fill="none" stroke="#66aaff" stroke-width="12" stroke-linecap="round" class="organ-btn" data-org="small"/>
                        <text x="185" y="240" font-size="9" fill="#66aaff">Small</text>
                        <text x="185" y="252" font-size="9" fill="#66aaff">Intestine</text>
                        <!-- Large Intestine (frame) -->
                        <path d="M90 295 Q90 360 130 365 Q170 365 170 300 Q170 285 150 280 Q130 275 110 285 Q90 295 90 295" fill="none" stroke="#e67e22" stroke-width="10" stroke-linecap="round" class="organ-btn" data-org="large"/>
                        <text x="60" y="340" font-size="9" fill="#e67e22">Large</text>
                        <text x="60" y="352" font-size="9" fill="#e67e22">Intestine</text>
                        <!-- Rectum -->
                        <rect x="123" y="368" width="14" height="35" rx="6" fill="#c0392b" stroke="#922b21" stroke-width="1.5" class="organ-btn" data-org="rectum"/>
                        <text x="150" y="388" font-size="9" fill="#c0392b">Rectum</text>
                        <!-- Liver -->
                        <ellipse cx="175" cy="148" rx="30" ry="22" fill="#8b4513" stroke="#6b2f0a" stroke-width="1.5" class="organ-btn" data-org="liver"/>
                        <text x="175" y="152" text-anchor="middle" font-size="9" fill="#fff">Liver</text>
                        <!-- Pancreas -->
                        <ellipse cx="68" cy="195" rx="28" ry="14" fill="#c2956c" stroke="#a0724a" stroke-width="1.5" class="organ-btn" data-org="pancreas"/>
                        <text x="68" y="199" text-anchor="middle" font-size="8" fill="#fff">Pancreas</text>
                    </svg>
                </div>
                <div class="col-md-6 d-flex flex-column gap-3">
                    <div class="glass-panel p-4 border border-light-subtle flex-grow-1">
                        <h5 class="fw-bold mb-2" id="orgName" style="color:var(--primary-color);">Click an Organ</h5>
                        <p class="text-muted" id="orgDesc">Click any organ in the digestive system diagram to learn its role in breaking down food.</p>
                        <div id="orgEnzyme" class="mt-2 p-2 rounded small" style="background:rgba(21,88,160,0.08);border-left:3px solid var(--primary-color);display:none;"></div>
                    </div>
                    <div class="p-3 bg-light rounded text-dark small">
                        <strong>Transit Time:</strong> Mouth→Stomach ~6 sec | Stomach ~4 hrs | Small Intestine ~6 hrs | Large Intestine ~12-48 hrs
                    </div>
                </div>
            </div>`;

        const orgData = {
            oesophagus: {name:'Oesophagus',desc:'Muscular tube connecting mouth to stomach. Uses peristalsis (wave-like contractions) to push food bolus downward. No digestion occurs here.', enzyme:'Peristalsis: involuntary smooth muscle contractions propel the bolus at ~3-4 cm/s.'},
            stomach:    {name:'Stomach',desc:'J-shaped muscular sac. Churns food mechanically and produces gastric juice: HCl (kills bacteria, pH 2), pepsinogen → pepsin (digests proteins).', enzyme:'Enzymes: Pepsin (protein → peptides). Mucus layer protects stomach wall from acid erosion.'},
            small:      {name:'Small Intestine',desc:'~6 meters long, highly folded with villi and microvilli (brush border). Most chemical digestion and absorption occurs here.', enzyme:'Enzymes: Lipase (fat → glycerol + fatty acids), Amylase (starch → maltose), Peptidases (peptides → amino acids). Bile from liver emulsifies fats.'},
            large:      {name:'Large Intestine',desc:'Reabsorbs water and mineral salts from undigested material. Compacts waste into faeces. Contains beneficial gut bacteria (microbiome).', enzyme:'Microbiome (e.g. E. coli) produce Vitamin K and B12, and ferment remaining carbohydrates.'},
            rectum:     {name:'Rectum & Anus',desc:'Stores faeces until defecation. Controlled by internal and external sphincter muscles.', enzyme:'No digestion occurs. Defecation reflex triggered by pressure receptors in rectal walls.'},
            liver:      {name:'Liver',desc:'Largest internal organ. Produces bile (stored in gallbladder) to emulsify dietary fats into smaller droplets for lipase action.', enzyme:'Also: detoxifies blood, stores glycogen, produces clotting factors and plasma proteins.'},
            pancreas:   {name:'Pancreas',desc:'Produces pancreatic juice: amylase, lipase, and proteases. Neutralizes stomach acid with sodium bicarbonate (NaHCO₃) in the duodenum.', enzyme:'Also produces insulin and glucagon to regulate blood glucose levels (endocrine function).'},
        };

        document.querySelectorAll('.organ-btn').forEach(el=>{
            el.style.cursor='pointer';
            el.addEventListener('click',()=>{
                const d=orgData[el.getAttribute('data-org')];
                if(!d) return;
                document.getElementById('orgName').innerText=d.name;
                document.getElementById('orgDesc').innerText=d.desc;
                const ez=document.getElementById('orgEnzyme');
                if(d.enzyme){ez.innerHTML='<strong>Details: </strong>'+d.enzyme;ez.style.display='block';}
            });
        });
    }

    /* =========================================================
       8. RESPIRATORY SYSTEM
    ========================================================= */
    function initRespiratory() {
        simTitle.innerText = "Respiratory System (Lungs)";
        simDesc.innerText = "Observe the mechanics of breathing and gas exchange. Adjust the breathing rate to see the effect on the lungs.";
        theoryContainer.innerHTML = `
            <h5>The Respiratory System</h5>
            <p>The primary function of the respiratory system is gas exchange: bringing oxygen (O₂) into the body and removing carbon dioxide (CO₂).</p>
            <ul>
                <li><strong>Mechanics of Breathing:</strong> When the diaphragm contracts (moves down), lung volume increases, pressure drops, and air is drawn in (inhalation).</li>
                <li><strong>Alveoli:</strong> Tiny air sacs where gas exchange occurs with capillaries.</li>
                <li><strong>Gas Exchange:</strong> O₂ diffuses from alveoli into blood; CO₂ diffuses from blood into alveoli.</li>
            </ul>`;
        
        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle d-flex justify-content-center align-items-center" style="background:#0b0f19; min-height: 400px; position:relative; border-radius:12px;">
                        <canvas id="lungCanvas" width="300" height="350"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column gap-3">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-wind text-info"></i> Breathing Controls</h6>
                        <label class="form-label fw-bold small">Breathing Rate: <span id="brVal">15</span> breaths/min</label>
                        <input type="range" class="form-range mb-4" id="brSlider" min="5" max="40" value="15">
                        
                        <div class="p-3 rounded text-center" style="background:rgba(13,202,240,0.1); border:1px solid #0dcaf0;">
                            <h5 class="mb-0 fw-bold" id="breathPhase">Inhaling...</h5>
                        </div>
                    </div>
                </div>
            </div>`;

        const canvas = document.getElementById('lungCanvas');
        const ctx = canvas.getContext('2d');
        const brSlider = document.getElementById('brSlider');
        const brVal = document.getElementById('brVal');
        const breathPhase = document.getElementById('breathPhase');
        
        let br = 15;
        let t = 0;
        let lastTime = performance.now();
        let animId = null;
        
        brSlider.addEventListener('input', (e) => {
            br = parseInt(e.target.value);
            brVal.innerText = br;
        });

        let particles = [];

        function animateLungs() {
            const now = performance.now();
            const dt = (now - lastTime) / 1000;
            lastTime = now;
            
            const bps = br / 60;
            t += dt * bps * Math.PI * 2;
            
            const phase = (t / (Math.PI * 2)) % 1;
            let expansion = 0;
            let isExhaling = false;
            
            if (phase < 0.4) {
                expansion = Math.sin((phase / 0.4) * (Math.PI / 2));
                breathPhase.innerText = "Inhaling (O₂ in)";
                breathPhase.style.color = "#0dcaf0";
            } else if (phase < 0.5) {
                expansion = 1.0;
                breathPhase.innerText = "Hold";
                breathPhase.style.color = "#aaa";
            } else if (phase < 0.9) {
                expansion = Math.cos(((phase - 0.5) / 0.4) * (Math.PI / 2));
                breathPhase.innerText = "Exhaling (CO₂ out)";
                breathPhase.style.color = "#dc3545";
                isExhaling = true;
            } else {
                expansion = 0.0;
                breathPhase.innerText = "Hold";
                breathPhase.style.color = "#aaa";
            }
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            const cx = canvas.width/2;
            const cy = canvas.height/2;
            
            // Draw Trachea
            ctx.fillStyle = "#e8a87c";
            ctx.fillRect(cx - 10, cy - 120, 20, 60);
            for(let i=0; i<5; i++) {
                ctx.strokeStyle = "#c97a50"; ctx.lineWidth = 2;
                ctx.beginPath(); ctx.moveTo(cx-10, cy-110+i*10); ctx.lineTo(cx+10, cy-110+i*10); ctx.stroke();
            }
            
            // Bronchi
            ctx.strokeStyle = "#e8a87c"; ctx.lineWidth = 14; ctx.lineCap = "round";
            ctx.beginPath(); ctx.moveTo(cx, cy-60); ctx.lineTo(cx-30, cy-30); ctx.stroke();
            ctx.beginPath(); ctx.moveTo(cx, cy-60); ctx.lineTo(cx+30, cy-30); ctx.stroke();
            
            // Lung shapes
            const baseW = 45;
            const baseH = 75;
            const lungW = baseW + expansion * 15;
            const lungH = baseH + expansion * 20;
            const lungY = cy + 20 + expansion * 10;
            
            ctx.fillStyle = "rgba(230, 100, 120, 0.7)";
            ctx.strokeStyle = "#b33939"; ctx.lineWidth = 2;
            
            // Left lung
            ctx.beginPath(); ctx.ellipse(cx - 45, lungY, lungW, lungH, -0.1, 0, Math.PI*2); ctx.fill(); ctx.stroke();
            // Right lung
            ctx.beginPath(); ctx.ellipse(cx + 45, lungY, lungW, lungH, 0.1, 0, Math.PI*2); ctx.fill(); ctx.stroke();
            
            // Diaphragm
            const diaphY = cy + 105 + expansion * 30;
            ctx.strokeStyle = "#c0392b"; ctx.lineWidth = 8;
            ctx.beginPath(); ctx.moveTo(cx - 100, diaphY); ctx.quadraticCurveTo(cx, diaphY - 30 + expansion*15, cx + 100, diaphY); ctx.stroke();
            
            // Air Particles
            if(Math.random() < 0.4 * (br/15)) {
                if(phase < 0.4) {
                    particles.push({x: cx + (Math.random()-0.5)*10, y: cy-120, vx: (Math.random()-0.5)*0.5, vy: 2 + Math.random(), type: 'in'});
                } else if(phase > 0.5 && phase < 0.9) {
                    const fromLeft = Math.random() > 0.5;
                    particles.push({x: fromLeft ? cx-45 : cx+45, y: lungY, vx: fromLeft ? 1 : -1, vy: - (2 + Math.random()), type: 'out'});
                }
            }
            
            for(let i=particles.length-1; i>=0; i--) {
                const p = particles[i];
                p.x += p.vx;
                p.y += p.vy;
                
                if(p.type === 'in' && p.y > cy - 60) {
                    p.vx = (p.x < cx ? -1 : 1) * (1 + Math.random());
                }
                if(p.type === 'out' && p.y < cy - 60) {
                    p.vx = (cx - p.x) * 0.1;
                }
                
                ctx.fillStyle = p.type === 'in' ? "#0dcaf0" : "#dc3545";
                ctx.beginPath(); ctx.arc(p.x, p.y, 3, 0, Math.PI*2); ctx.fill();
                
                if(p.y < cy - 130 || p.y > cy + 80 || Math.abs(p.x - cx) > 80) {
                    particles.splice(i, 1);
                }
            }

            animId = requestAnimationFrame(animateLungs);
        }
        
        const observer = new MutationObserver((mutations) => {
            if(!document.getElementById('lungCanvas')){
                cancelAnimationFrame(animId);
                observer.disconnect();
            }
        });
        observer.observe(simUI, {childList: true});
        
        animateLungs();
    }

    /* =========================================================
       9. NERVOUS SYSTEM
    ========================================================= */
    function initNervous() {
        simTitle.innerText = "Nervous System (Reflex Arc)";
        simDesc.innerText = "Trigger different stimuli to observe how electrical impulses travel through the sensory and motor nerves.";
        theoryContainer.innerHTML = `
            <h5>The Nervous System</h5>
            <p>The nervous system coordinates actions by transmitting signals to and from different parts of the body.</p>
            <ul>
                <li><strong>Central Nervous System (CNS):</strong> Brain and spinal cord.</li>
                <li><strong>Peripheral Nervous System (PNS):</strong> Sensory and motor neurons.</li>
                <li><strong>Reflex Arc:</strong> A neural pathway that controls a reflex. In a reflex, sensory neurons synapse in the spinal cord, bypassing the brain for a faster response.</li>
            </ul>`;
        
        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle d-flex justify-content-center align-items-center" style="background:#0b0f19; min-height: 400px; position:relative; border-radius:12px;">
                        <canvas id="nerveCanvas" width="300" height="350"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column gap-3">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning"></i> Stimuli Triggers</h6>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-danger" id="btnHot"><i class="bi bi-fire me-2"></i>Touch Hot Object (Reflex)</button>
                            <button class="btn btn-outline-info" id="btnBrain"><i class="bi bi-brain me-2"></i>Conscious Thought (Brain to Muscle)</button>
                        </div>
                        <div class="mt-4 p-3 bg-light rounded text-dark small" id="nerveStatus">
                            Waiting for stimulus...
                        </div>
                    </div>
                </div>
            </div>`;

        const canvas = document.getElementById('nerveCanvas');
        const ctx = canvas.getContext('2d');
        const nerveStatus = document.getElementById('nerveStatus');
        
        let impulses = [];
        let animId = null;

        document.getElementById('btnHot').onclick = () => {
            impulses.push({path: 'reflex', progress: 0});
            nerveStatus.innerHTML = "<strong>Reflex Arc:</strong> Receptors in the skin detect heat -> Sensory neuron carries impulse to spinal cord -> Interneuron -> Motor neuron causes muscle to contract quickly without brain input.";
        };
        
        document.getElementById('btnBrain').onclick = () => {
            impulses.push({path: 'conscious', progress: 0});
            nerveStatus.innerHTML = "<strong>Conscious Action:</strong> Brain generates impulse -> Travels down spinal cord -> Motor neuron causes muscle contraction.";
        };

        function drawNervous() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            const cx = canvas.width/2;
            const cy = canvas.height/2;
            
            // Draw Brain
            ctx.fillStyle = "#e8a87c";
            ctx.beginPath(); ctx.ellipse(cx, cy - 100, 35, 25, 0, 0, Math.PI*2); ctx.fill();
            ctx.fillStyle = "#d35400";
            ctx.beginPath(); ctx.ellipse(cx - 10, cy - 85, 15, 10, 0.5, 0, Math.PI*2); ctx.fill();
            
            // Spinal Cord
            ctx.strokeStyle = "#f39c12"; ctx.lineWidth = 12; ctx.lineCap = "round";
            ctx.beginPath(); ctx.moveTo(cx, cy - 80); ctx.lineTo(cx, cy + 100); ctx.stroke();
            
            // Arm & Hand
            ctx.strokeStyle = "#2c3e50"; ctx.lineWidth = 15; ctx.lineCap = "round";
            ctx.beginPath(); ctx.moveTo(cx + 80, cy); ctx.lineTo(cx + 120, cy + 50); ctx.stroke();
            
            ctx.fillStyle = "#f5c6a0";
            ctx.beginPath(); ctx.arc(cx + 130, cy + 60, 15, 0, Math.PI*2); ctx.fill();
            
            // Hot Object (Candle)
            ctx.fillStyle = "#7f8c8d";
            ctx.fillRect(cx + 125, cy + 80, 10, 20);
            ctx.fillStyle = "#e74c3c";
            ctx.beginPath(); ctx.moveTo(cx + 130, cy + 70); ctx.lineTo(cx + 125, cy + 80); ctx.lineTo(cx + 135, cy + 80); ctx.fill();
            
            // Nerves
            const sPath = new Path2D();
            sPath.moveTo(cx + 130, cy + 60);
            sPath.quadraticCurveTo(cx + 100, cy + 70, cx, cy + 40);
            ctx.strokeStyle = "#3498db"; ctx.lineWidth = 3; ctx.stroke(sPath);
            
            const mPath = new Path2D();
            mPath.moveTo(cx, cy + 40);
            mPath.quadraticCurveTo(cx + 60, cy, cx + 90, cy + 25);
            ctx.strokeStyle = "#e74c3c"; ctx.lineWidth = 3; ctx.stroke(mPath);
            
            // Labels
            ctx.fillStyle = "#aaa"; ctx.font = "10px Arial";
            ctx.fillText("Brain", cx - 40, cy - 100);
            ctx.fillText("Spinal Cord", cx - 60, cy + 50);
            ctx.fillText("Sensory", cx + 50, cy + 65);
            ctx.fillText("Motor", cx + 30, cy + 15);
            
            for (let i = impulses.length - 1; i >= 0; i--) {
                let imp = impulses[i];
                imp.progress += 0.02;
                
                ctx.fillStyle = "#f1c40f";
                ctx.shadowBlur = 10;
                ctx.shadowColor = "#f1c40f";
                
                let px, py;
                if (imp.path === 'reflex') {
                    if (imp.progress < 0.5) {
                        let t = imp.progress * 2;
                        px = (cx + 130) * Math.pow(1-t, 2) + (cx + 100) * 2 * (1-t) * t + cx * Math.pow(t, 2);
                        py = (cy + 60) * Math.pow(1-t, 2) + (cy + 70) * 2 * (1-t) * t + (cy + 40) * Math.pow(t, 2);
                    } else if (imp.progress < 1.0) {
                        let t = (imp.progress - 0.5) * 2;
                        px = cx * Math.pow(1-t, 2) + (cx + 60) * 2 * (1-t) * t + (cx + 90) * Math.pow(t, 2);
                        py = (cy + 40) * Math.pow(1-t, 2) + cy * 2 * (1-t) * t + (cy + 25) * Math.pow(t, 2);
                    } else {
                        ctx.strokeStyle = "#2c3e50"; ctx.lineWidth = 15;
                        ctx.beginPath(); ctx.moveTo(cx + 80, cy); ctx.lineTo(cx + 130, cy + 40); ctx.stroke();
                        ctx.fillStyle = "#f5c6a0";
                        ctx.beginPath(); ctx.arc(cx + 140, cy + 50, 15, 0, Math.PI*2); ctx.fill();
                        
                        if(imp.progress > 1.2) impulses.splice(i, 1);
                        continue;
                    }
                } else if (imp.path === 'conscious') {
                    if (imp.progress < 0.3) {
                        let t = imp.progress / 0.3;
                        px = cx;
                        py = (cy - 100) * (1-t) + (cy + 40) * t;
                    } else if (imp.progress < 0.8) {
                        let t = (imp.progress - 0.3) / 0.5;
                        px = cx * Math.pow(1-t, 2) + (cx + 60) * 2 * (1-t) * t + (cx + 90) * Math.pow(t, 2);
                        py = (cy + 40) * Math.pow(1-t, 2) + cy * 2 * (1-t) * t + (cy + 25) * Math.pow(t, 2);
                    } else {
                        ctx.strokeStyle = "#2c3e50"; ctx.lineWidth = 15;
                        ctx.beginPath(); ctx.moveTo(cx + 80, cy); ctx.lineTo(cx + 110, cy + 40); ctx.stroke();
                        ctx.fillStyle = "#f5c6a0";
                        ctx.beginPath(); ctx.arc(cx + 120, cy + 50, 15, 0, Math.PI*2); ctx.fill();
                        
                        if(imp.progress > 1.0) impulses.splice(i, 1);
                        continue;
                    }
                }
                
                if (px && py) {
                    ctx.beginPath(); ctx.arc(px, py, 6, 0, Math.PI*2); ctx.fill();
                }
                
                ctx.shadowBlur = 0;
            }

            animId = requestAnimationFrame(drawNervous);
        }
        
        const observer = new MutationObserver((mutations) => {
            if(!document.getElementById('nerveCanvas')){
                cancelAnimationFrame(animId);
                observer.disconnect();
            }
        });
        observer.observe(simUI, {childList: true});
        
        drawNervous();
    }

    /* =========================================================
       10. CARDIOVASCULAR SYSTEM
    ========================================================= */
    function initSystems(){
        simTitle.innerText = "Human Cardiovascular System";
        simDesc.innerText  = "Control the heart rate and observe the flow of blood through the pulmonary and systemic circuits.";
        theory.innerHTML = `
            <h5>Cardiovascular System</h5>
            <p>The human circulatory system is a closed double-loop system:</p>
            <ul>
                <li><strong>Pulmonary Circuit:</strong> Right ventricle pumps deoxygenated blood to the lungs to receive O₂ and offload CO₂, returning to the left atrium.</li>
                <li><strong>Systemic Circuit:</strong> Left ventricle pumps oxygen-rich blood to the body, returning deoxygenated blood to the right atrium.</li>
                <li><strong>Heart Chambers:</strong> Two atria (receive blood) and two ventricles (pump blood).</li>
                <li><strong>Vessels:</strong> Arteries carry blood away from the heart (thick walls), veins carry blood toward the heart (valves), capillaries exchange materials.</li>
            </ul>`;

        simUI.innerHTML = `
            <div class="row g-4">
                <div class="col-md-7">
                    <div class="simulation-canvas-card border border-light-subtle d-flex justify-content-center align-items-center" style="background:#0b0f19; min-height: 400px; position:relative; border-radius:12px;">
                        <canvas id="heartCanvas" width="300" height="350"></canvas>
                    </div>
                </div>
                <div class="col-md-5 d-flex flex-column gap-3">
                    <div class="glass-panel p-4 border border-light-subtle">
                        <h6 class="fw-bold mb-3"><i class="bi bi-heart-pulse text-danger"></i> Heart Controls</h6>
                        <label class="form-label fw-bold small">Heart Rate: <span id="bpmVal">75</span> BPM</label>
                        <input type="range" class="form-range mb-4" id="bpmSlider" min="40" max="180" value="75">
                        
                        <h6 class="fw-bold mb-2">Show Labels</h6>
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="showLabelsCheck" checked>
                            <label class="form-check-label small" for="showLabelsCheck">Anatomy Labels</label>
                        </div>
                    </div>
                    <div class="glass-panel p-4 border border-light-subtle flex-grow-1">
                        <h6 class="fw-bold mb-2" style="color:var(--primary-color);">System Info</h6>
                        <p id="systemInfoText" class="text-muted small mb-0">
                            The heart beats on average 72 times per minute, pumping about 5 liters of blood per minute throughout the body.
                        </p>
                    </div>
                </div>
            </div>`;

        const canvas = document.getElementById('heartCanvas');
        const ctx = canvas.getContext('2d');
        const bpmSlider = document.getElementById('bpmSlider');
        const bpmVal = document.getElementById('bpmVal');
        const showLabelsCheck = document.getElementById('showLabelsCheck');
        const systemInfoText = document.getElementById('systemInfoText');
        
        let bpm = 75;
        let t = 0;
        let lastTime = performance.now();
        let animId = null;
        
        bpmSlider.addEventListener('input', (e) => {
            bpm = parseInt(e.target.value);
            bpmVal.innerText = bpm;
            if (bpm < 60) {
                systemInfoText.innerText = "Bradycardia: Slower than normal heart rate (below 60 BPM). Typical during sleep or in well-trained athletes.";
            } else if (bpm > 100) {
                systemInfoText.innerText = "Tachycardia: Faster than normal heart rate (above 100 BPM). Normal during exercise or stress.";
            } else {
                systemInfoText.innerText = "Normal resting heart rate (60-100 BPM). The heart efficiently supplies the body with oxygenated blood.";
            }
        });

        function drawHeart() {
            const now = performance.now();
            const dt = (now - lastTime) / 1000;
            lastTime = now;
            
            // heart rate: beats per minute -> beats per second
            const bps = bpm / 60;
            t += dt * bps * Math.PI * 2; // phase
            
            // beating animation
            // sharp contraction (systole) and longer relaxation (diastole)
            const cycle = (t / (Math.PI * 2)) % 1;
            const contraction = cycle < 0.3 ? Math.sin(cycle * Math.PI / 0.3) * 0.15 : 0;
            const scale = 1 - contraction;
            
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            
            ctx.save();
            ctx.translate(canvas.width / 2, canvas.height / 2 + 20);
            
            // Background flow (Lungs & Body)
            // Lungs (top)
            ctx.fillStyle = 'rgba(200, 230, 255, 0.1)';
            ctx.beginPath(); ctx.ellipse(-50, -120, 40, 25, 0.2, 0, Math.PI*2); ctx.fill();
            ctx.beginPath(); ctx.ellipse(50, -120, 40, 25, -0.2, 0, Math.PI*2); ctx.fill();
            if(showLabelsCheck.checked) {
                ctx.fillStyle = 'rgba(255,255,255,0.5)';
                ctx.font = '10px Arial';
                ctx.fillText('LUNGS', -15, -130);
                ctx.fillText('BODY TISSUES', -35, 120);
            }
            
            // Body (bottom)
            ctx.fillStyle = 'rgba(255, 200, 200, 0.1)';
            ctx.beginPath(); ctx.ellipse(0, 110, 80, 20, 0, 0, Math.PI*2); ctx.fill();
            
            // Vessels (animated flow)
            ctx.lineWidth = 4;
            const flowOffset = -(t % (Math.PI*2))*2; 
            ctx.setLineDash([8, 8]);
            
            // Vena Cava (to RA)
            ctx.strokeStyle = '#3498db'; 
            ctx.lineDashOffset = flowOffset;
            ctx.beginPath(); ctx.moveTo(0, 100); ctx.lineTo(-40, 0); ctx.stroke();
            
            // Pulmonary Artery (from RV to Lungs)
            ctx.strokeStyle = '#3498db'; 
            ctx.lineDashOffset = flowOffset;
            ctx.beginPath(); ctx.moveTo(-20, -10); ctx.lineTo(-50, -100); ctx.stroke();
            
            // Pulmonary Vein (from Lungs to LA)
            ctx.strokeStyle = '#e74c3c'; 
            ctx.lineDashOffset = flowOffset;
            ctx.beginPath(); ctx.moveTo(50, -100); ctx.lineTo(20, -10); ctx.stroke();
            
            // Aorta (from LV to Body)
            ctx.strokeStyle = '#e74c3c';
            ctx.lineDashOffset = flowOffset;
            ctx.beginPath(); ctx.moveTo(30, -20); ctx.lineTo(60, -80); ctx.lineTo(80, -20); ctx.lineTo(0, 100); ctx.stroke();
            
            ctx.setLineDash([]);
            
            // Draw Heart
            ctx.scale(scale, scale);
            
            // Heart muscle outline
            ctx.fillStyle = '#b33939';
            ctx.strokeStyle = '#8b1e1e';
            ctx.lineWidth = 3;
            ctx.beginPath();
            ctx.moveTo(0, -30);
            ctx.bezierCurveTo(40, -50, 70, -10, 50, 30);
            ctx.lineTo(0, 70);
            ctx.lineTo(-50, 30);
            ctx.bezierCurveTo(-70, -10, -40, -50, 0, -30);
            ctx.fill();
            ctx.stroke();
            
            // Septum
            ctx.strokeStyle = '#6a1212';
            ctx.lineWidth = 4;
            ctx.beginPath(); ctx.moveTo(0, -30); ctx.lineTo(-10, 60); ctx.stroke();
            
            // Chambers
            // RA (Deoxygenated)
            ctx.fillStyle = 'rgba(52, 152, 219, 0.4)';
            ctx.beginPath(); ctx.ellipse(-25, -15, 15, 18, -0.3, 0, Math.PI*2); ctx.fill();
            // RV
            ctx.beginPath(); ctx.ellipse(-25, 25, 18, 22, -0.2, 0, Math.PI*2); ctx.fill();
            
            // LA (Oxygenated)
            ctx.fillStyle = 'rgba(231, 76, 60, 0.4)';
            ctx.beginPath(); ctx.ellipse(25, -15, 15, 18, 0.3, 0, Math.PI*2); ctx.fill();
            // LV (Thicker wall implied by smaller cavity)
            ctx.beginPath(); ctx.ellipse(25, 25, 16, 22, 0.2, 0, Math.PI*2); ctx.fill();
            
            // Valves (opening and closing based on cycle)
            const atrioOpen = cycle > 0.4 ? 1 : 0.1; 
            const semiOpen = cycle < 0.3 ? 1 : 0.1;
            
            ctx.strokeStyle = '#f1c40f';
            ctx.lineWidth = 2;
            // Tricuspid
            ctx.beginPath(); ctx.moveTo(-40, 5); ctx.lineTo(-25, 5 + atrioOpen*5); ctx.lineTo(-10, 5); ctx.stroke();
            // Bicuspid / Mitral
            ctx.beginPath(); ctx.moveTo(10, 5); ctx.lineTo(25, 5 + atrioOpen*5); ctx.lineTo(40, 5); ctx.stroke();
            
            ctx.restore();
            
            if(showLabelsCheck.checked) {
                ctx.fillStyle = 'rgba(255,255,255,0.8)';
                ctx.font = '11px Arial';
                ctx.fillText('Right Atrium', canvas.width/2 - 110, canvas.height/2 - 5);
                ctx.beginPath(); ctx.moveTo(canvas.width/2 - 110, canvas.height/2); ctx.lineTo(canvas.width/2 - 30, canvas.height/2); ctx.strokeStyle='rgba(255,255,255,0.3)'; ctx.lineWidth=1; ctx.stroke();
                
                ctx.fillText('Right Ventricle', canvas.width/2 - 120, canvas.height/2 + 35);
                
                ctx.fillText('Left Atrium', canvas.width/2 + 50, canvas.height/2 - 5);
                ctx.fillText('Left Ventricle', canvas.width/2 + 50, canvas.height/2 + 35);
                
                ctx.fillStyle = '#e74c3c';
                ctx.fillText('Aorta', canvas.width/2 + 70, canvas.height/2 - 50);
                
                ctx.fillStyle = '#3498db';
                ctx.fillText('Vena Cava', canvas.width/2 - 110, canvas.height/2 + 80);
            }
            
            animId = requestAnimationFrame(drawHeart);
        }
        
        // Stop animation if we switch simulator to avoid memory leaks
        const observer = new MutationObserver((mutations) => {
            if(!document.getElementById('heartCanvas')){
                cancelAnimationFrame(animId);
                observer.disconnect();
            }
        });
        observer.observe(simUI, {childList: true});
        
        drawHeart();
    }
});
</script>

<?php include_once '../includes/footer.php'; ?>
