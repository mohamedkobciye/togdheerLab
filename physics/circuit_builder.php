<?php
// C:\xampp\htdocs\togdheerLab\physics\circuit_builder.php
$pageTitle = "Electric Circuit Builder";
include_once '../includes/header.php';
?>

<style>
/* ===========================
   CIRCUIT BUILDER STYLES
   =========================== */
.circuit-page {
    background: linear-gradient(135deg, #0a1024 0%, #121b38 50%, #0a1024 100%);
    min-height: 100vh;
    padding: 0;
}

.circuit-header {
    background: linear-gradient(90deg, rgba(21,88,160,0.15) 0%, rgba(21,88,160,0.05) 100%);
    border-bottom: 1px solid rgba(21,88,160,0.3);
    padding: 12px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
}

.circuit-header h1 {
    font-size: 1.3rem;
    color: #fff;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 10px;
}

.circuit-header h1 span.badge-lab {
    background: linear-gradient(135deg, #1558A0, #60a5fa);
    color: #fff;
    font-size: 0.65rem;
    padding: 2px 8px;
    border-radius: 20px;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
}

.circuit-toolbar {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    align-items: center;
}

.btn-circuit {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.15);
    color: #ccc;
    font-size: 0.78rem;
    padding: 5px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    align-items: center;
    gap: 5px;
}
.btn-circuit:hover {
    background: rgba(21,88,160,0.3);
    border-color: #1558A0;
    color: #fff;
}
.btn-circuit.active {
    background: rgba(21,88,160,0.5);
    border-color: #60a5fa;
    color: #60a5fa;
}
.btn-circuit.danger {
    border-color: rgba(239,68,68,0.4);
    color: #f87171;
}
.btn-circuit.danger:hover {
    background: rgba(239,68,68,0.2);
    border-color: #ef4444;
}
.btn-circuit.run {
    background: linear-gradient(135deg, #1558A0, #60a5fa);
    border: none;
    color: #fff;
    font-weight: 700;
    padding: 5px 16px;
}
.btn-circuit.run:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 15px rgba(21,88,160,0.5);
}
.btn-circuit.run.running {
    background: linear-gradient(135deg, #dc2626, #f97316);
    animation: pulse-run 1.5s infinite;
}

@keyframes pulse-run {
    0%, 100% { box-shadow: 0 0 0 0 rgba(220,38,38,0.4); }
    50% { box-shadow: 0 0 0 8px rgba(220,38,38,0); }
}

/* ===========================
   MAIN LAYOUT
   =========================== */
.builder-layout {
    display: grid;
    grid-template-columns: 200px 1fr 250px;
    height: calc(100vh - 115px);
    gap: 0;
}

/* ===========================
   COMPONENT PALETTE
   =========================== */
.component-palette {
    background: rgba(10,13,34,0.9);
    border-right: 1px solid rgba(255,255,255,0.08);
    overflow-y: auto;
    padding: 12px;
}

.palette-section-title {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: rgba(52,211,153,0.7);
    padding: 6px 4px 4px;
    margin-top: 8px;
}

.palette-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 10px 8px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.04);
    margin-bottom: 8px;
    cursor: grab;
    transition: all 0.2s;
    user-select: none;
    text-align: center;
    position: relative;
}
.palette-item:active { cursor: grabbing; }
.palette-item:hover {
    background: rgba(21,88,160,0.2);
    border-color: rgba(21,88,160,0.6);
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(21,88,160,0.2);
}

.palette-item svg {
    width: 48px;
    height: 36px;
}
.palette-item-label {
    font-size: 0.7rem;
    color: #aaa;
    margin-top: 5px;
    font-weight: 500;
}
.palette-item-count {
    position: absolute;
    top: 4px;
    right: 6px;
    font-size: 0.6rem;
    color: #60a5fa;
    background: rgba(21,88,160,0.3);
    border-radius: 8px;
    padding: 1px 5px;
}

/* ===========================
   CANVAS AREA
   =========================== */
.canvas-area {
    position: relative;
    overflow: hidden;
    background: #080d1c;
    background-image:
        linear-gradient(rgba(21,88,160,0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(21,88,160,0.05) 1px, transparent 1px);
    background-size: 30px 30px;
}

#circuit-canvas {
    width: 100%;
    height: 100%;
    cursor: default;
}

.canvas-hint {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    text-align: center;
    pointer-events: none;
    opacity: 0.35;
    transition: opacity 0.5s;
}
.canvas-hint.hidden { opacity: 0; }
.canvas-hint h3 {
    color: #60a5fa;
    font-size: 1.1rem;
    margin-bottom: 8px;
}
.canvas-hint p {
    color: #aaa;
    font-size: 0.8rem;
    max-width: 280px;
    margin: 0 auto;
}

/* Floating current animation */
.current-flow {
    animation: flow 1s linear infinite;
}
@keyframes flow {
    0% { stroke-dashoffset: 20; }
    100% { stroke-dashoffset: 0; }
}

/* ===========================
   INFO / PROPERTIES PANEL
   =========================== */
.info-panel {
    background: rgba(10,13,34,0.95);
    border-left: 1px solid rgba(255,255,255,0.08);
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0;
}

.panel-section {
    border-bottom: 1px solid rgba(255,255,255,0.07);
    padding: 14px;
}

.panel-section-title {
    font-size: 0.65rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: rgba(52,211,153,0.7);
    margin-bottom: 10px;
}

/* Readings */
.reading-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 5px 0;
    border-bottom: 1px solid rgba(255,255,255,0.04);
}
.reading-label {
    font-size: 0.72rem;
    color: #888;
}
.reading-value {
    font-size: 0.82rem;
    font-weight: 700;
    color: #60a5fa;
    font-family: 'Courier New', monospace;
}
.reading-value.off { color: #555; }
.reading-value.warn { color: #f59e0b; }

/* Status indicator */
.circuit-status {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 8px;
    background: rgba(239,68,68,0.1);
    border: 1px solid rgba(239,68,68,0.25);
    margin-top: 8px;
    font-size: 0.72rem;
    color: #f87171;
}
.circuit-status.closed {
    background: rgba(21,88,160,0.15);
    border-color: rgba(21,88,160,0.4);
    color: #60a5fa;
}
.status-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #ef4444;
    flex-shrink: 0;
}
.circuit-status.closed .status-dot {
    background: #7db8f5;
    animation: blink 1.5s infinite;
}
@keyframes blink {
    0%,100% { opacity: 1; }
    50% { opacity: 0.3; }
}

/* Properties form */
.prop-group {
    margin-bottom: 10px;
}
.prop-group label {
    font-size: 0.68rem;
    color: #888;
    display: block;
    margin-bottom: 3px;
}
.prop-group input[type="range"],
.prop-group input[type="number"] {
    width: 100%;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 6px;
    color: #fff;
    padding: 4px 8px;
    font-size: 0.75rem;
}
.prop-group input[type="range"] {
    padding: 0;
    -webkit-appearance: none;
    height: 4px;
    border: none;
    accent-color: #60a5fa;
}
.prop-value-display {
    font-size: 0.7rem;
    color: #60a5fa;
    text-align: right;
    margin-top: 2px;
    font-family: monospace;
}

/* ===========================
   SELECTED COMPONENT HIGHLIGHT
   =========================== */
.comp-selected {
    filter: drop-shadow(0 0 6px #60a5fa);
}

/* ===========================
   MODE BUTTON BAR
   =========================== */
.mode-bar {
    display: flex;
    gap: 0;
    background: rgba(255,255,255,0.04);
    border-radius: 8px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,0.1);
}
.mode-btn {
    flex: 1;
    padding: 4px 10px;
    font-size: 0.7rem;
    cursor: pointer;
    background: transparent;
    border: none;
    color: #888;
    transition: all 0.2s;
    white-space: nowrap;
}
.mode-btn:hover { color: #fff; background: rgba(255,255,255,0.06); }
.mode-btn.active { background: rgba(21,88,160,0.35); color: #60a5fa; }

/* ===========================
   BULB GLOW ANIMATION
   =========================== */
.bulb-lit {
    animation: glow-pulse 1.5s ease-in-out infinite alternate;
}
@keyframes glow-pulse {
    from { filter: drop-shadow(0 0 4px #fbbf24) drop-shadow(0 0 10px #f59e0b); }
    to   { filter: drop-shadow(0 0 10px #fde68a) drop-shadow(0 0 20px #fbbf24); }
}

/* ===========================
   WIRE MODE CURSOR
   =========================== */
.canvas-area.wire-mode { cursor: crosshair; }

/* ===========================
   TOAST MESSAGE
   =========================== */
.toast-msg {
    position: fixed;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(21,88,160,0.95);
    color: #fff;
    padding: 8px 20px;
    border-radius: 20px;
    font-size: 0.8rem;
    z-index: 9999;
    pointer-events: none;
    opacity: 0;
    transition: opacity 0.3s;
}
.toast-msg.show { opacity: 1; }

/* ===========================
   LEGEND
   =========================== */
.legend-row {
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 6px;
    font-size: 0.7rem;
    color: #888;
}
.legend-swatch {
    width: 28px;
    height: 3px;
    border-radius: 2px;
    flex-shrink: 0;
}

/* ===========================
   INSTRUCTIONS
   =========================== */
.instruction-step {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    margin-bottom: 7px;
    font-size: 0.7rem;
    color: #888;
    line-height: 1.4;
}
.step-num {
    background: rgba(21,88,160,0.3);
    color: #60a5fa;
    border-radius: 50%;
    width: 18px;
    height: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.6rem;
    font-weight: 700;
    flex-shrink: 0;
    margin-top: 1px;
}

/* ===========================
   RESPONSIVE
   =========================== */
@media (max-width: 900px) {
    .builder-layout {
        grid-template-columns: 140px 1fr;
        grid-template-rows: 1fr auto;
    }
    .info-panel {
        grid-column: 1 / -1;
        display: flex;
        flex-direction: row;
        flex-wrap: wrap;
        max-height: 200px;
    }
    .panel-section { flex: 1; min-width: 160px; }
}
@media (max-width: 600px) {
    .builder-layout { grid-template-columns: 1fr; }
    .component-palette { display: flex; flex-direction: row; overflow-x: auto; overflow-y: hidden; padding: 8px; gap: 8px; border-right: none; border-bottom: 1px solid rgba(255,255,255,0.08); }
    .palette-item { min-width: 80px; margin-bottom: 0; }
    .info-panel { display: none; }
}
</style>

<div class="circuit-page">
    <!-- Header Bar -->
    <div class="circuit-header">
        <h1>
            <i class="bi bi-lightning-charge-fill text-warning"></i>
            Electric Circuit Builder
            <span class="badge-lab">Physics Lab</span>
        </h1>
        <div class="circuit-toolbar">
            <div class="mode-bar" id="modeBar">
                <button class="mode-btn active" id="modeSelect" onclick="setMode('select')" title="Select & Move Components">
                    <i class="bi bi-cursor-fill"></i> Select
                </button>
                <button class="mode-btn" id="modeWire" onclick="setMode('wire')" title="Draw Wires">
                    <i class="bi bi-vector-pen"></i> Wire
                </button>
                <button class="mode-btn" id="modeDelete" onclick="setMode('delete')" title="Delete Elements">
                    <i class="bi bi-eraser-fill"></i> Delete
                </button>
            </div>
            <button class="btn-circuit run" id="btnRun" onclick="toggleSimulation()">
                <i class="bi bi-play-fill" id="runIcon"></i>
                <span id="runLabel">Run Circuit</span>
            </button>
            <button class="btn-circuit" onclick="autoArrangeCircuit()" title="Auto-arrange components">
                <i class="bi bi-grid-3x3"></i> Auto Layout
            </button>
            <button class="btn-circuit danger" onclick="clearAll()" title="Clear the whole canvas">
                <i class="bi bi-trash3-fill"></i> Clear
            </button>
            <a href="/togdheerLab/physics/index.php" class="btn-circuit">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Main Builder Layout -->
    <div class="builder-layout">

        <!-- Component Palette (Left) -->
        <div class="component-palette" id="palette">
            <div class="palette-section-title">Power Source</div>
            <div class="palette-item" draggable="true" data-type="battery" ondragstart="paletteDragStart(event)" ondblclick="addComponent('battery')">
                <svg viewBox="0 0 80 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Battery body -->
                    <rect x="5" y="15" width="55" height="20" rx="3" fill="#2d3748" stroke="#e2e8f0" stroke-width="2"/>
                    <rect x="60" y="19" width="8" height="12" rx="2" fill="#e2e8f0"/>
                    <!-- + and - -->
                    <text x="20" y="29" fill="#ef4444" font-size="14" font-weight="bold" text-anchor="middle">+</text>
                    <text x="44" y="29" fill="#3b82f6" font-size="14" font-weight="bold" text-anchor="middle">−</text>
                    <!-- Terminals -->
                    <line x1="0" y1="25" x2="5" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                    <line x1="68" y1="25" x2="75" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                </svg>
                <span class="palette-item-label">Battery Cell</span>
            </div>

            <div class="palette-section-title">Components</div>
            <div class="palette-item" draggable="true" data-type="bulb" ondragstart="paletteDragStart(event)" ondblclick="addComponent('bulb')">
                <svg viewBox="0 0 80 55" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Bulb glass -->
                    <circle cx="40" cy="22" r="16" fill="#2d3748" stroke="#e2e8f0" stroke-width="2"/>
                    <!-- Filament -->
                    <path d="M32 22 Q36 16 40 22 Q44 28 48 22" stroke="#fbbf24" stroke-width="2" fill="none"/>
                    <!-- Base -->
                    <rect x="33" y="36" width="14" height="8" rx="1" fill="#4a5568" stroke="#e2e8f0" stroke-width="1.5"/>
                    <rect x="30" y="43" width="20" height="4" rx="1" fill="#374151" stroke="#e2e8f0" stroke-width="1.5"/>
                    <!-- Terminals -->
                    <line x1="37" y1="47" x2="37" y2="52" stroke="#e2e8f0" stroke-width="2.5"/>
                    <line x1="43" y1="47" x2="43" y2="52" stroke="#e2e8f0" stroke-width="2.5"/>
                    <line x1="25" y1="52" x2="55" y2="52" stroke="#e2e8f0" stroke-width="2.5"/>
                </svg>
                <span class="palette-item-label">Light Bulb</span>
            </div>

            <div class="palette-item" draggable="true" data-type="switch" ondragstart="paletteDragStart(event)" ondblclick="addComponent('switch')">
                <svg viewBox="0 0 80 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <!-- Left terminal -->
                    <line x1="0" y1="20" x2="18" y2="20" stroke="#e2e8f0" stroke-width="2.5"/>
                    <circle cx="18" cy="20" r="3" fill="#34d399" stroke="#10b981" stroke-width="1.5"/>
                    <!-- Right terminal -->
                    <line x1="62" y1="20" x2="80" y2="20" stroke="#e2e8f0" stroke-width="2.5"/>
                    <circle cx="62" cy="20" r="3" fill="#34d399" stroke="#10b981" stroke-width="1.5"/>
                    <!-- Switch arm (open) -->
                    <line x1="18" y1="20" x2="58" y2="8" stroke="#fbbf24" stroke-width="2.5" stroke-linecap="round"/>
                </svg>
                <span class="palette-item-label">Switch (Open)</span>
            </div>

            <div class="palette-item" draggable="true" data-type="resistor" ondragstart="paletteDragStart(event)" ondblclick="addComponent('resistor')">
                <svg viewBox="0 0 80 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="20" x2="12" y2="20" stroke="#e2e8f0" stroke-width="2.5"/>
                    <rect x="12" y="12" width="56" height="16" rx="3" fill="#2d3748" stroke="#e2e8f0" stroke-width="2"/>
                    <path d="M20 20 L26 12 L32 28 L38 12 L44 28 L50 12 L56 28 L62 20" stroke="#f59e0b" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                    <line x1="68" y1="20" x2="80" y2="20" stroke="#e2e8f0" stroke-width="2.5"/>
                </svg>
                <span class="palette-item-label">Resistor</span>
            </div>

            <div class="palette-section-title">Measuring</div>
            <div class="palette-item" draggable="true" data-type="ammeter" ondragstart="paletteDragStart(event)" ondblclick="addComponent('ammeter')">
                <svg viewBox="0 0 80 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="25" x2="16" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                    <circle cx="40" cy="25" r="20" fill="#2d3748" stroke="#3b82f6" stroke-width="2"/>
                    <text x="40" y="30" fill="#3b82f6" font-size="14" font-weight="bold" text-anchor="middle">A</text>
                    <line x1="64" y1="25" x2="80" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                </svg>
                <span class="palette-item-label">Ammeter</span>
            </div>

            <div class="palette-item" draggable="true" data-type="voltmeter" ondragstart="paletteDragStart(event)" ondblclick="addComponent('voltmeter')">
                <svg viewBox="0 0 80 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <line x1="0" y1="25" x2="16" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                    <circle cx="40" cy="25" r="20" fill="#2d3748" stroke="#a855f7" stroke-width="2"/>
                    <text x="40" y="30" fill="#a855f7" font-size="14" font-weight="bold" text-anchor="middle">V</text>
                    <line x1="64" y1="25" x2="80" y2="25" stroke="#e2e8f0" stroke-width="2.5"/>
                </svg>
                <span class="palette-item-label">Voltmeter</span>
            </div>
        </div>

        <!-- Canvas Area (Center) -->
        <div class="canvas-area" id="canvasArea"
             ondragover="event.preventDefault()"
             ondrop="canvasDrop(event)">
            <svg id="circuit-canvas" xmlns="http://www.w3.org/2000/svg">
                <!-- Defs for glow effects -->
                <defs>
                    <filter id="glow-yellow">
                        <feGaussianBlur stdDeviation="4" result="coloredBlur"/>
                        <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                    </filter>
                    <filter id="glow-green">
                        <feGaussianBlur stdDeviation="3" result="coloredBlur"/>
                        <feMerge><feMergeNode in="coloredBlur"/><feMergeNode in="SourceGraphic"/></feMerge>
                    </filter>
                    <marker id="arrowhead" markerWidth="8" markerHeight="6" refX="6" refY="3" orient="auto">
                        <polygon points="0 0, 8 3, 0 6" fill="#34d399" opacity="0.8"/>
                    </marker>
                </defs>
                <!-- Wire layer (drawn below components) -->
                <g id="wire-layer"></g>
                <!-- Wire being drawn (preview) -->
                <line id="wire-preview" x1="0" y1="0" x2="0" y2="0" stroke="#34d399" stroke-width="2" stroke-dasharray="6,4" opacity="0" pointer-events="none"/>
                <!-- Components layer -->
                <g id="component-layer"></g>
                <!-- Connection node highlights -->
                <g id="node-layer"></g>
            </svg>
            <!-- Empty state hint -->
            <div class="canvas-hint" id="canvasHint">
                <i class="bi bi-lightning-charge" style="font-size: 2.5rem; color: #60a5fa;"></i>
                <h3>Build Your Circuit</h3>
                <p>Drag components from the left panel onto the canvas, then use <strong>Wire mode</strong> to connect them.</p>
                <br>
                <small style="color:#555;">Tip: Double-click palette items to quickly add them</small>
            </div>
        </div>

        <!-- Info / Properties Panel (Right) -->
        <div class="info-panel">

            <!-- Live Readings -->
            <div class="panel-section">
                <div class="panel-section-title">📊 Live Readings</div>
                <div class="reading-row">
                    <span class="reading-label">Total Voltage</span>
                    <span class="reading-value off" id="readVoltage">— V</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Total Current</span>
                    <span class="reading-value off" id="readCurrent">— A</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Total Resistance</span>
                    <span class="reading-value off" id="readResistance">— Ω</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Circuit Type</span>
                    <span class="reading-value off" id="readType">—</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Bulbs ON</span>
                    <span class="reading-value off" id="readBulbs">—</span>
                </div>

                <div class="circuit-status" id="circuitStatus">
                    <div class="status-dot"></div>
                    <span id="statusText">Circuit Open — not running</span>
                </div>
            </div>

            <!-- Selected Component Properties -->
            <div class="panel-section" id="propPanel">
                <div class="panel-section-title">⚙️ Properties</div>
                <div id="propContent" style="color:#555; font-size:0.72rem;">
                    <i class="bi bi-cursor-fill me-1"></i> Click a component to edit its properties.
                </div>
            </div>

            <!-- Instructions -->
            <div class="panel-section">
                <div class="panel-section-title">📖 How To Use</div>
                <div class="instruction-step">
                    <span class="step-num">1</span>
                    <span>Drag components from the left palette onto the canvas.</span>
                </div>
                <div class="instruction-step">
                    <span class="step-num">2</span>
                    <span>Switch to <strong style="color:#60a5fa">Wire</strong> mode and click a component terminal, then click another to connect them.</span>
                </div>
                <div class="instruction-step">
                    <span class="step-num">3</span>
                    <span>Click a <strong style="color:#fbbf24">Switch</strong> to toggle it open/closed.</span>
                </div>
                <div class="instruction-step">
                    <span class="step-num">4</span>
                    <span>Press <strong style="color:#60a5fa">Run Circuit</strong> to simulate and see bulbs light up!</span>
                </div>
                <div class="instruction-step">
                    <span class="step-num">5</span>
                    <span>Use <strong>Delete</strong> mode to remove components or wires.</span>
                </div>
            </div>

            <!-- Legend -->
            <div class="panel-section">
                <div class="panel-section-title">🔍 Wire Legend</div>
                <div class="legend-row">
                    <div class="legend-swatch" style="background:#475569;"></div>
                    <span>Normal wire (no current)</span>
                </div>
                <div class="legend-row">
                    <div class="legend-swatch" style="background:#34d399;"></div>
                    <span>Live wire (current flowing)</span>
                </div>
                <div class="legend-row">
                    <div class="legend-swatch" style="background:#ef4444;"></div>
                    <span>Short circuit detected</span>
                </div>
            </div>

            <!-- Component Count -->
            <div class="panel-section">
                <div class="panel-section-title">📦 Components</div>
                <div class="reading-row">
                    <span class="reading-label">Batteries</span>
                    <span class="reading-value" id="cntBattery">0</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Bulbs</span>
                    <span class="reading-value" id="cntBulb">0</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Switches</span>
                    <span class="reading-value" id="cntSwitch">0</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Resistors</span>
                    <span class="reading-value" id="cntResistor">0</span>
                </div>
                <div class="reading-row">
                    <span class="reading-label">Wires</span>
                    <span class="reading-value" id="cntWire">0</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Toast -->
<div class="toast-msg" id="toastMsg"></div>

<script>
// ==========================================
// CIRCUIT BUILDER - Full Implementation
// ==========================================

const svg = document.getElementById('circuit-canvas');
const wireLayer = document.getElementById('wire-layer');
const compLayer = document.getElementById('component-layer');
const nodeLayer = document.getElementById('node-layer');
const wirePreview = document.getElementById('wire-preview');
const canvasHint = document.getElementById('canvasHint');
const canvasArea = document.getElementById('canvasArea');

// State
let mode = 'select';
let components = [];
let wires = [];
let selectedComp = null;
let draggingComp = null;
let dragOffset = { x: 0, y: 0 };
let wireStart = null;
let isSimulating = false;
let idCounter = 0;
let paletteDragType = null;

// Component definitions (type → defaults)
const COMP_DEFS = {
    battery:   { w: 80, h: 50, voltage: 6.0,  label: 'Battery (6V)' },
    bulb:      { w: 70, h: 65, resistance: 5,  label: 'Bulb (5Ω)' },
    switch:    { w: 80, h: 40, closed: false,  label: 'Switch' },
    resistor:  { w: 80, h: 40, resistance: 10, label: 'Resistor (10Ω)' },
    ammeter:   { w: 60, h: 60, label: 'Ammeter' },
    voltmeter: { w: 60, h: 60, label: 'Voltmeter' },
};

// ==========================================
// MODE MANAGEMENT
// ==========================================
function setMode(m) {
    mode = m;
    wireStart = null;
    wirePreview.setAttribute('opacity', '0');
    canvasArea.className = 'canvas-area' + (m === 'wire' ? ' wire-mode' : '');
    document.querySelectorAll('.mode-btn').forEach(b => b.classList.remove('active'));
    document.getElementById('mode' + m.charAt(0).toUpperCase() + m.slice(1)).classList.add('active');
    // Deselect
    if (m !== 'select') deselectAll();
    // Highlight nodes in wire mode
    renderNodeHighlights();
    showToast(m === 'wire' ? '🔌 Wire mode: click a terminal to start drawing' :
              m === 'delete' ? '🗑️ Delete mode: click a component or wire to remove' :
              '👆 Select mode: click and drag components');
}

// ==========================================
// UTILITY
// ==========================================
function getSVGPoint(e) {
    const rect = svg.getBoundingClientRect();
    return {
        x: (e.clientX - rect.left),
        y: (e.clientY - rect.top)
    };
}

function snapToGrid(v, g = 15) {
    return Math.round(v / g) * g;
}

function newId() { return 'c' + (++idCounter); }

function showToast(msg, dur = 2200) {
    const t = document.getElementById('toastMsg');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(t._timer);
    t._timer = setTimeout(() => t.classList.remove('show'), dur);
}

// ==========================================
// PALETTE DRAG & DROP
// ==========================================
function paletteDragStart(e) {
    paletteDragType = e.currentTarget.dataset.type;
    e.dataTransfer.effectAllowed = 'copy';
    e.dataTransfer.setData('text/plain', paletteDragType);
}

function canvasDrop(e) {
    e.preventDefault();
    const type = paletteDragType || e.dataTransfer.getData('text/plain');
    if (!type) return;
    const rect = svg.getBoundingClientRect();
    const x = snapToGrid(e.clientX - rect.left - 40);
    const y = snapToGrid(e.clientY - rect.top - 25);
    addComponent(type, x, y);
    paletteDragType = null;
}

// ==========================================
// ADD COMPONENT
// ==========================================
function addComponent(type, x, y) {
    const def = COMP_DEFS[type];
    if (!def) return;
    // Default position if not given
    if (x === undefined) {
        x = snapToGrid(100 + Math.random() * 300);
        y = snapToGrid(100 + Math.random() * 200);
    }
    const comp = {
        id: newId(),
        type,
        x, y,
        w: def.w,
        h: def.h,
        label: def.label,
        // Properties copy
        voltage:    def.voltage    ?? undefined,
        resistance: def.resistance ?? undefined,
        closed:     def.closed     ?? undefined,
        // Runtime
        current: 0,
        lit: false,
    };
    components.push(comp);
    renderComponent(comp);
    updateHint();
    updateCounts();
}

// ==========================================
// GET TERMINALS (connection points)
// ==========================================
function getTerminals(comp) {
    const cx = comp.x + comp.w / 2;
    const cy = comp.y + comp.h / 2;
    switch (comp.type) {
        case 'battery':
            return [
                { id: comp.id + '_L', x: comp.x,          y: cy, role: 'negative' },
                { id: comp.id + '_R', x: comp.x + comp.w, y: cy, role: 'positive' }
            ];
        case 'bulb':
            return [
                { id: comp.id + '_L', x: comp.x,          y: comp.y + comp.h - 6 },
                { id: comp.id + '_R', x: comp.x + comp.w, y: comp.y + comp.h - 6 }
            ];
        case 'switch':
            return [
                { id: comp.id + '_L', x: comp.x,          y: cy },
                { id: comp.id + '_R', x: comp.x + comp.w, y: cy }
            ];
        case 'resistor':
            return [
                { id: comp.id + '_L', x: comp.x,          y: cy },
                { id: comp.id + '_R', x: comp.x + comp.w, y: cy }
            ];
        case 'ammeter':
        case 'voltmeter':
            return [
                { id: comp.id + '_L', x: comp.x,          y: cy },
                { id: comp.id + '_R', x: comp.x + comp.w, y: cy }
            ];
        default:
            return [
                { id: comp.id + '_L', x: comp.x,          y: cy },
                { id: comp.id + '_R', x: comp.x + comp.w, y: cy }
            ];
    }
}

// Find terminal near a point
function findNearestTerminal(x, y, radius = 18) {
    let best = null, bestDist = radius;
    for (const comp of components) {
        for (const t of getTerminals(comp)) {
            const d = Math.hypot(t.x - x, t.y - y);
            if (d < bestDist) { bestDist = d; best = { ...t, comp }; }
        }
    }
    return best;
}

// ==========================================
// RENDER COMPONENT SVG
// ==========================================
function renderComponent(comp) {
    const existing = document.getElementById('g_' + comp.id);
    if (existing) existing.remove();

    const g = document.createElementNS('http://www.w3.org/2000/svg', 'g');
    g.id = 'g_' + comp.id;
    g.setAttribute('transform', `translate(${comp.x}, ${comp.y})`);
    g.style.cursor = mode === 'select' ? 'move' : mode === 'delete' ? 'not-allowed' : 'default';

    const w = comp.w, h = comp.h;
    const mid = { x: w / 2, y: h / 2 };

    switch (comp.type) {
        case 'battery':
            g.innerHTML = `
              <rect x="2" y="${mid.y - 12}" width="${w - 12}" height="24" rx="3" fill="#1e293b" stroke="#94a3b8" stroke-width="1.5"/>
              <rect x="${w - 10}" y="${mid.y - 8}" width="10" height="16" rx="2" fill="#64748b" stroke="#94a3b8" stroke-width="1.5"/>
              <text x="18" y="${mid.y + 5}" fill="#ef4444" font-size="13" font-weight="bold" font-family="sans-serif">+</text>
              <text x="${w - 30}" y="${mid.y + 5}" fill="#60a5fa" font-size="15" font-weight="bold" font-family="sans-serif">−</text>
              <line x1="0" y1="${mid.y}" x2="2" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="${w}" y1="${mid.y}" x2="${w + 2}" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <text x="${mid.x}" y="${h + 12}" fill="#888" font-size="9" text-anchor="middle" font-family="sans-serif">${comp.voltage}V</text>
            `;
            break;

        case 'bulb':
            const litFill = comp.lit ? '#fbbf24' : '#374151';
            const glassStroke = comp.lit ? '#fde68a' : '#64748b';
            const glowFilter = comp.lit ? 'filter:url(#glow-yellow)' : '';
            g.innerHTML = `
              <g style="${glowFilter}">
              <circle cx="${mid.x}" cy="${h * 0.38}" r="${h * 0.32}" fill="${litFill}" fill-opacity="${comp.lit ? 0.25 : 0.15}" stroke="${glassStroke}" stroke-width="2"/>
              <path d="M${mid.x - 9} ${h*0.38} Q${mid.x - 4} ${h*0.24} ${mid.x} ${h*0.38} Q${mid.x + 4} ${h*0.52} ${mid.x + 9} ${h*0.38}" stroke="${comp.lit ? '#fde68a' : '#fbbf24'}" stroke-width="2" fill="none"/>
              </g>
              <rect x="${mid.x - 10}" y="${h*0.67}" width="20" height="11" rx="1" fill="#334155" stroke="#64748b" stroke-width="1.5"/>
              <rect x="${mid.x - 13}" y="${h*0.77}" width="26" height="6" rx="1" fill="#1e293b" stroke="#64748b" stroke-width="1.5"/>
              <line x1="${mid.x - 5}" y1="${h*0.83}" x2="${mid.x - 5}" y2="${h}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="${mid.x + 5}" y1="${h*0.83}" x2="${mid.x + 5}" y2="${h}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="0" y1="${h}" x2="${w}" y2="${h}" stroke="#64748b" stroke-width="2.5"/>
              <text x="${mid.x}" y="${h + 13}" fill="#888" font-size="9" text-anchor="middle" font-family="sans-serif">${comp.resistance}Ω</text>
            `;
            break;

        case 'switch':
            const swArmY2 = comp.closed ? mid.y : mid.y - 13;
            const swArmX2 = comp.closed ? w - 14 : w - 16;
            const armColor = comp.closed ? '#34d399' : '#fbbf24';
            g.innerHTML = `
              <line x1="0" y1="${mid.y}" x2="14" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <circle cx="14" cy="${mid.y}" r="3.5" fill="${comp.closed ? '#34d399' : '#475569'}" stroke="#94a3b8" stroke-width="1.5"/>
              <circle cx="${w - 14}" cy="${mid.y}" r="3.5" fill="${comp.closed ? '#34d399' : '#475569'}" stroke="#94a3b8" stroke-width="1.5"/>
              <line x1="${w - 14}" y1="${mid.y}" x2="${w}" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="14" y1="${mid.y}" x2="${swArmX2}" y2="${swArmY2}" stroke="${armColor}" stroke-width="2.5" stroke-linecap="round"/>
              <text x="${mid.x}" y="${h + 10}" fill="#888" font-size="9" text-anchor="middle" font-family="sans-serif">${comp.closed ? 'CLOSED' : 'OPEN'}</text>
            `;
            // Invisible click area
            const swHit = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
            swHit.setAttribute('x', '0'); swHit.setAttribute('y', '0');
            swHit.setAttribute('width', w); swHit.setAttribute('height', h);
            swHit.setAttribute('fill', 'transparent');
            swHit.style.cursor = 'pointer';
            swHit.addEventListener('click', (e) => {
                if (mode === 'select') { e.stopPropagation(); toggleSwitch(comp.id); }
            });
            g.appendChild(swHit);
            break;

        case 'resistor':
            g.innerHTML = `
              <line x1="0" y1="${mid.y}" x2="10" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <rect x="10" y="${mid.y - 10}" width="${w - 20}" height="20" rx="3" fill="#1e293b" stroke="#94a3b8" stroke-width="1.5"/>
              <path d="M18 ${mid.y} L24 ${mid.y - 8} L30 ${mid.y + 8} L36 ${mid.y - 8} L42 ${mid.y + 8} L48 ${mid.y - 8} L54 ${mid.y + 8} L60 ${mid.y}" stroke="#f59e0b" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="${w - 10}" y1="${mid.y}" x2="${w}" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <text x="${mid.x}" y="${h + 12}" fill="#888" font-size="9" text-anchor="middle" font-family="sans-serif">${comp.resistance}Ω</text>
            `;
            break;

        case 'ammeter':
            g.innerHTML = `
              <circle cx="${mid.x}" cy="${mid.y}" r="${mid.x - 2}" fill="#1e293b" stroke="#3b82f6" stroke-width="2"/>
              <text x="${mid.x}" y="${mid.y + 5}" fill="#60a5fa" font-size="15" font-weight="bold" text-anchor="middle" font-family="sans-serif">A</text>
              <line x1="0" y1="${mid.y}" x2="5" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="${w - 5}" y1="${mid.y}" x2="${w}" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <text x="${mid.x}" y="${h + 12}" fill="#60a5fa" font-size="9" text-anchor="middle" font-family="sans-serif">${isSimulating ? (comp.current || 0).toFixed(2) + 'A' : '—'}</text>
            `;
            break;

        case 'voltmeter':
            g.innerHTML = `
              <circle cx="${mid.x}" cy="${mid.y}" r="${mid.x - 2}" fill="#1e293b" stroke="#a855f7" stroke-width="2"/>
              <text x="${mid.x}" y="${mid.y + 5}" fill="#c084fc" font-size="15" font-weight="bold" text-anchor="middle" font-family="sans-serif">V</text>
              <line x1="0" y1="${mid.y}" x2="5" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <line x1="${w - 5}" y1="${mid.y}" x2="${w}" y2="${mid.y}" stroke="#94a3b8" stroke-width="2.5"/>
              <text x="${mid.x}" y="${h + 12}" fill="#c084fc" font-size="9" text-anchor="middle" font-family="sans-serif">${isSimulating ? (comp.voltage || 0).toFixed(2) + 'V' : '—'}</text>
            `;
            break;
    }

    // Label (top, faint)
    if (comp.label) {
        const lbl = document.createElementNS('http://www.w3.org/2000/svg', 'text');
        lbl.setAttribute('x', mid.x);
        lbl.setAttribute('y', -6);
        lbl.setAttribute('text-anchor', 'middle');
        lbl.setAttribute('fill', '#4b5563');
        lbl.setAttribute('font-size', '9');
        lbl.setAttribute('font-family', 'sans-serif');
        lbl.textContent = comp.label;
        g.appendChild(lbl);
    }

    // Selection highlight rect (invisible unless selected)
    const selRect = document.createElementNS('http://www.w3.org/2000/svg', 'rect');
    selRect.id = 'sel_' + comp.id;
    selRect.setAttribute('x', -4);
    selRect.setAttribute('y', -12);
    selRect.setAttribute('width', comp.w + 8);
    selRect.setAttribute('height', comp.h + 22);
    selRect.setAttribute('rx', '6');
    selRect.setAttribute('fill', 'none');
    selRect.setAttribute('stroke', selectedComp === comp.id ? '#34d399' : 'none');
    selRect.setAttribute('stroke-width', '2');
    selRect.setAttribute('stroke-dasharray', '5,3');
    selRect.setAttribute('pointer-events', 'none');
    g.appendChild(selRect);

    // Interaction
    g.addEventListener('mousedown', (e) => onCompMouseDown(e, comp.id));
    g.addEventListener('click', (e) => onCompClick(e, comp.id));

    compLayer.appendChild(g);
}

function rerenderAll() {
    compLayer.innerHTML = '';
    components.forEach(c => renderComponent(c));
    renderAllWires();
    renderNodeHighlights();
}

// ==========================================
// WIRE RENDERING
// ==========================================
function renderAllWires() {
    wireLayer.innerHTML = '';
    wires.forEach(w => renderWire(w));
}

function renderWire(wire) {
    const el = document.createElementNS('http://www.w3.org/2000/svg', 'line');
    el.id = 'wire_' + wire.id;
    el.setAttribute('x1', wire.x1); el.setAttribute('y1', wire.y1);
    el.setAttribute('x2', wire.x2); el.setAttribute('y2', wire.y2);
    el.setAttribute('stroke', isSimulating && wire.live ? '#34d399' : '#475569');
    el.setAttribute('stroke-width', '2.5');
    el.setAttribute('stroke-linecap', 'round');
    if (isSimulating && wire.live) {
        el.setAttribute('stroke-dasharray', '10,5');
        el.classList.add('current-flow');
        el.setAttribute('marker-mid', 'url(#arrowhead)');
    }
    // Wider invisible hit area for clicking
    const hit = document.createElementNS('http://www.w3.org/2000/svg', 'line');
    hit.setAttribute('x1', wire.x1); hit.setAttribute('y1', wire.y1);
    hit.setAttribute('x2', wire.x2); hit.setAttribute('y2', wire.y2);
    hit.setAttribute('stroke', 'transparent');
    hit.setAttribute('stroke-width', '14');
    hit.style.cursor = mode === 'delete' ? 'not-allowed' : 'pointer';
    hit.addEventListener('click', (e) => { if (mode === 'delete') { e.stopPropagation(); deleteWire(wire.id); } });
    wireLayer.appendChild(hit);
    wireLayer.appendChild(el);
}

// ==========================================
// NODE HIGHLIGHTS (terminals in wire mode)
// ==========================================
function renderNodeHighlights() {
    nodeLayer.innerHTML = '';
    if (mode !== 'wire') return;
    components.forEach(comp => {
        getTerminals(comp).forEach(t => {
            const circle = document.createElementNS('http://www.w3.org/2000/svg', 'circle');
            circle.setAttribute('cx', t.x); circle.setAttribute('cy', t.y); circle.setAttribute('r', '7');
            circle.setAttribute('fill', 'rgba(52,211,153,0.15)');
            circle.setAttribute('stroke', '#34d399');
            circle.setAttribute('stroke-width', '1.5');
            circle.setAttribute('stroke-dasharray', '3,2');
            circle.style.cursor = 'crosshair';
            circle.style.pointerEvents = 'none';
            nodeLayer.appendChild(circle);
        });
    });
}

// ==========================================
// COMPONENT INTERACTION
// ==========================================
function onCompMouseDown(e, id) {
    if (mode !== 'select') return;
    e.stopPropagation();
    selectComp(id);
    const comp = components.find(c => c.id === id);
    if (!comp) return;
    const pt = getSVGPoint(e);
    dragOffset = { x: pt.x - comp.x, y: pt.y - comp.y };
    draggingComp = id;
}

function onCompClick(e, id) {
    if (mode === 'delete') {
        e.stopPropagation();
        deleteComponent(id);
    } else if (mode === 'select') {
        e.stopPropagation();
        selectComp(id);
    }
}

function selectComp(id) {
    selectedComp = id;
    rerenderAll();
    showProperties(id);
}

function deselectAll() {
    selectedComp = null;
    rerenderAll();
    document.getElementById('propContent').innerHTML = '<i class="bi bi-cursor-fill me-1"></i> Click a component to edit its properties.';
}

function toggleSwitch(id) {
    const comp = components.find(c => c.id === id);
    if (!comp) return;
    comp.closed = !comp.closed;
    comp.label = 'Switch';
    renderComponent(comp);
    if (isSimulating) runSimulation();
    showToast(comp.closed ? '🟢 Switch CLOSED' : '🔴 Switch OPEN');
}

// ==========================================
// PROPERTIES PANEL
// ==========================================
function showProperties(id) {
    const comp = components.find(c => c.id === id);
    if (!comp) return;
    let html = '';
    if (comp.type === 'battery') {
        html = `
          <div class="prop-group">
            <label>Voltage (V)</label>
            <input type="range" min="1.5" max="24" step="1.5" value="${comp.voltage}"
              oninput="updateProp('${id}','voltage',parseFloat(this.value)); document.getElementById('vv_${id}').textContent=this.value+'V'">
            <div class="prop-value-display" id="vv_${id}">${comp.voltage}V</div>
          </div>
          <div class="prop-group">
            <label>Label</label>
            <input type="text" value="${comp.label}" style="padding:3px 6px;" oninput="updateProp('${id}','label',this.value)">
          </div>
        `;
    } else if (comp.type === 'bulb' || comp.type === 'resistor') {
        html = `
          <div class="prop-group">
            <label>Resistance (Ω)</label>
            <input type="range" min="1" max="100" step="1" value="${comp.resistance}"
              oninput="updateProp('${id}','resistance',parseFloat(this.value)); document.getElementById('rv_${id}').textContent=this.value+'Ω'">
            <div class="prop-value-display" id="rv_${id}">${comp.resistance}Ω</div>
          </div>
          <div class="prop-group">
            <label>Label</label>
            <input type="text" value="${comp.label}" style="padding:3px 6px;" oninput="updateProp('${id}','label',this.value)">
          </div>
        `;
    } else if (comp.type === 'switch') {
        html = `
          <div style="display:flex;gap:8px;margin-bottom:8px;">
            <button class="btn-circuit ${comp.closed ? '' : 'active'}" onclick="updateProp('${id}','closed',false);toggleSwitch('${id}')">Open</button>
            <button class="btn-circuit ${comp.closed ? 'active' : ''}" onclick="updateProp('${id}','closed',true);rerenderAll()">Close</button>
          </div>
          <div class="prop-group">
            <label>Label</label>
            <input type="text" value="${comp.label}" style="padding:3px 6px;" oninput="updateProp('${id}','label',this.value)">
          </div>
        `;
    } else {
        html = `<div class="prop-group"><label>Label</label>
          <input type="text" value="${comp.label}" style="padding:3px 6px;" oninput="updateProp('${id}','label',this.value)">
        </div>`;
    }

    html += `<div style="margin-top:10px;">
        <button class="btn-circuit danger" style="width:100%;justify-content:center;" onclick="deleteComponent('${id}')">
            <i class="bi bi-trash3-fill"></i> Delete Component
        </button>
    </div>`;

    document.getElementById('propContent').innerHTML = html;
}

function updateProp(id, prop, val) {
    const comp = components.find(c => c.id === id);
    if (comp) {
        comp[prop] = val;
        if (prop === 'voltage') comp.label = `Battery (${val}V)`;
        if (prop === 'resistance' && comp.type === 'bulb') comp.label = `Bulb (${val}Ω)`;
        if (prop === 'resistance' && comp.type === 'resistor') comp.label = `Resistor (${val}Ω)`;
        renderComponent(comp);
        renderAllWires();
        if (isSimulating) runSimulation();
    }
}

// ==========================================
// DELETE OPERATIONS
// ==========================================
function deleteComponent(id) {
    components = components.filter(c => c.id !== id);
    // Remove connected wires
    wires = wires.filter(w => !w.fromId.startsWith(id) && !w.toId.startsWith(id));
    selectedComp = null;
    document.getElementById('propContent').innerHTML = '<i class="bi bi-cursor-fill me-1"></i> Click a component to edit its properties.';
    rerenderAll();
    updateCounts();
    updateHint();
    if (isSimulating) runSimulation();
    showToast('Component deleted');
}

function deleteWire(id) {
    wires = wires.filter(w => w.id !== id);
    renderAllWires();
    updateCounts();
    if (isSimulating) runSimulation();
    showToast('Wire removed');
}

function clearAll() {
    if (!confirm('Clear the entire circuit? This cannot be undone.')) return;
    components = [];
    wires = [];
    selectedComp = null;
    wireStart = null;
    compLayer.innerHTML = '';
    wireLayer.innerHTML = '';
    nodeLayer.innerHTML = '';
    stopSimulation();
    updateCounts();
    updateHint();
    document.getElementById('propContent').innerHTML = '<i class="bi bi-cursor-fill me-1"></i> Click a component to edit its properties.';
    showToast('Canvas cleared');
}

// ==========================================
// WIRE DRAWING (click terminal → click terminal)
// ==========================================
svg.addEventListener('mousemove', (e) => {
    if (mode !== 'wire') return;
    const pt = getSVGPoint(e);
    // Snap preview to nearby terminal
    const snap = findNearestTerminal(pt.x, pt.y);
    if (wireStart) {
        wirePreview.setAttribute('opacity', '1');
        wirePreview.setAttribute('x1', wireStart.x);
        wirePreview.setAttribute('y1', wireStart.y);
        wirePreview.setAttribute('x2', snap ? snap.x : pt.x);
        wirePreview.setAttribute('y2', snap ? snap.y : pt.y);
    } else {
        wirePreview.setAttribute('opacity', '0');
    }
});

svg.addEventListener('click', (e) => {
    if (mode !== 'wire') return;
    const pt = getSVGPoint(e);
    const terminal = findNearestTerminal(pt.x, pt.y);
    if (!terminal) {
        if (wireStart) { wireStart = null; wirePreview.setAttribute('opacity', '0'); showToast('❌ No terminal found — click closer to a connection point'); }
        return;
    }
    if (!wireStart) {
        wireStart = terminal;
        showToast('🔗 Terminal selected — now click another terminal to complete the wire');
        return;
    }
    // Prevent same terminal or same component connection
    if (wireStart.id === terminal.id) { showToast('⚠️ Same terminal — select a different one'); return; }
    if (wireStart.comp.id === terminal.comp.id) { showToast('⚠️ Cannot connect a component to itself'); wireStart = null; wirePreview.setAttribute('opacity', '0'); return; }
    // Prevent duplicate wires
    const dup = wires.find(w =>
        (w.fromId === wireStart.id && w.toId === terminal.id) ||
        (w.fromId === terminal.id && w.toId === wireStart.id)
    );
    if (dup) { showToast('⚠️ Wire already exists'); wireStart = null; wirePreview.setAttribute('opacity', '0'); return; }

    // Create wire
    const wire = {
        id: newId(),
        fromId: wireStart.id, fromComp: wireStart.comp.id,
        toId: terminal.id, toComp: terminal.comp.id,
        x1: wireStart.x, y1: wireStart.y,
        x2: terminal.x, y2: terminal.y,
        live: false
    };
    wires.push(wire);
    wireStart = null;
    wirePreview.setAttribute('opacity', '0');
    renderWire(wire);
    updateCounts();
    if (isSimulating) runSimulation();
    showToast('✅ Wire connected!');
});

svg.addEventListener('mouseleave', () => {
    wirePreview.setAttribute('opacity', '0');
});

// ==========================================
// COMPONENT DRAGGING
// ==========================================
svg.addEventListener('mousemove', (e) => {
    if (!draggingComp || mode !== 'select') return;
    const pt = getSVGPoint(e);
    const comp = components.find(c => c.id === draggingComp);
    if (!comp) return;
    comp.x = snapToGrid(pt.x - dragOffset.x);
    comp.y = snapToGrid(pt.y - dragOffset.y);
    // Keep in bounds
    comp.x = Math.max(0, Math.min(comp.x, svg.clientWidth - comp.w));
    comp.y = Math.max(10, Math.min(comp.y, svg.clientHeight - comp.h - 30));
    renderComponent(comp);
    updateWirePositions(comp);
});

svg.addEventListener('mouseup', () => { draggingComp = null; });
svg.addEventListener('mouseleave', () => { draggingComp = null; });

function updateWirePositions(comp) {
    const terminals = getTerminals(comp);
    const tMap = {};
    terminals.forEach(t => { tMap[t.id] = t; });
    let changed = false;
    wires.forEach(w => {
        if (tMap[w.fromId]) {
            w.x1 = tMap[w.fromId].x;
            w.y1 = tMap[w.fromId].y;
            changed = true;
        }
        if (tMap[w.toId]) {
            w.x2 = tMap[w.toId].x;
            w.y2 = tMap[w.toId].y;
            changed = true;
        }
    });
    if (changed) renderAllWires();
}

// ==========================================
// CIRCUIT SIMULATION ENGINE
// ==========================================
function toggleSimulation() {
    if (isSimulating) stopSimulation();
    else startSimulation();
}

function startSimulation() {
    if (components.length === 0) { showToast('⚠️ Add components first!'); return; }
    isSimulating = true;
    const btn = document.getElementById('btnRun');
    btn.classList.add('running');
    document.getElementById('runIcon').className = 'bi bi-stop-fill';
    document.getElementById('runLabel').textContent = 'Stop';
    runSimulation();
    showToast('⚡ Circuit simulation started!');
}

function stopSimulation() {
    isSimulating = false;
    const btn = document.getElementById('btnRun');
    btn.classList.remove('running');
    document.getElementById('runIcon').className = 'bi bi-play-fill';
    document.getElementById('runLabel').textContent = 'Run Circuit';
    // Reset all
    components.forEach(c => { c.lit = false; c.current = 0; if (c.type !== 'battery') c.voltage = undefined; });
    wires.forEach(w => { w.live = false; });
    updateReadings(0, 0, 0, false);
    rerenderAll();
}

function runSimulation() {
    const result = analyzeCircuit();
    updateReadingsFromResult(result);
    rerenderAll();
}

function analyzeCircuit() {
    const batteries = components.filter(c => c.type === 'battery');
    const bulbs     = components.filter(c => c.type === 'bulb');
    const switches  = components.filter(c => c.type === 'switch');
    const resistors = components.filter(c => c.type === 'resistor');
    const ammeters  = components.filter(c => c.type === 'ammeter');
    const voltmeters = components.filter(c => c.type === 'voltmeter');

    if (batteries.length === 0) {
        return { valid: false, reason: 'No battery in circuit', voltage: 0, current: 0, resistance: 0 };
    }

    // Check for open switches
    const openSwitches = switches.filter(s => !s.closed);
    if (openSwitches.length > 0 && switches.length > 0) {
        const allSwitchesOpen = switches.every(s => !s.closed);
        if (allSwitchesOpen) {
            return { valid: false, reason: 'Switch is open — circuit broken', voltage: 0, current: 0, resistance: 0 };
        }
    }

    // Build adjacency graph from wires
    // Determine if components are in series or parallel using topology
    const adjMap = buildAdjacency();
    const { isConnected, circuitType } = detectCircuitTopology(adjMap);

    if (!isConnected) {
        return { valid: false, reason: 'Incomplete circuit — not all components connected', voltage: 0, current: 0, resistance: 0 };
    }

    // Calculate total voltage
    const totalVoltage = batteries.reduce((sum, b) => sum + (b.voltage || 6), 0);

    // Calculate total resistance
    const loadResistors = [...bulbs, ...resistors];
    let totalResistance = 0;

    if (circuitType === 'series' || loadResistors.length <= 1) {
        // Series: R_total = R1 + R2 + ...
        totalResistance = loadResistors.reduce((sum, r) => sum + (r.resistance || 10), 0);
        if (totalResistance === 0) totalResistance = 0.1;
        const totalCurrent = totalVoltage / totalResistance;
        // Each component gets full current, voltage divides
        loadResistors.forEach(r => {
            r.current = totalCurrent;
            r.voltage = totalCurrent * (r.resistance || 10);
            if (r.type === 'bulb') r.lit = true;
        });
        ammeters.forEach(a => { a.current = totalCurrent; });
        voltmeters.forEach(v => { v.voltage = totalVoltage; });
        wires.forEach(w => { w.live = true; });
        return { valid: true, circuitType: 'Series', voltage: totalVoltage, current: totalCurrent, resistance: totalResistance };
    } else {
        // Parallel: 1/R_total = 1/R1 + 1/R2 + ...
        let invR = loadResistors.reduce((sum, r) => sum + 1 / (r.resistance || 10), 0);
        totalResistance = invR > 0 ? 1 / invR : 0.1;
        const totalCurrent = totalVoltage / totalResistance;
        // Each component gets full voltage, current divides
        loadResistors.forEach(r => {
            r.voltage = totalVoltage;
            r.current = totalVoltage / (r.resistance || 10);
            if (r.type === 'bulb') r.lit = true;
        });
        ammeters.forEach(a => { a.current = totalCurrent; });
        voltmeters.forEach(v => { v.voltage = totalVoltage; });
        wires.forEach(w => { w.live = true; });
        return { valid: true, circuitType: 'Parallel', voltage: totalVoltage, current: totalCurrent, resistance: totalResistance };
    }
}

function buildAdjacency() {
    const adj = {};
    components.forEach(c => { adj[c.id] = new Set(); });
    wires.forEach(w => {
        if (adj[w.fromComp] && adj[w.toComp]) {
            adj[w.fromComp].add(w.toComp);
            adj[w.toComp].add(w.fromComp);
        }
    });
    return adj;
}

function detectCircuitTopology(adjMap) {
    const ids = components.map(c => c.id);
    if (ids.length === 0) return { isConnected: false, circuitType: 'unknown' };

    // BFS connectivity check
    const visited = new Set();
    const queue = [ids[0]];
    visited.add(ids[0]);
    while (queue.length > 0) {
        const curr = queue.shift();
        (adjMap[curr] || new Set()).forEach(nb => {
            if (!visited.has(nb)) { visited.add(nb); queue.push(nb); }
        });
    }
    const isConnected = visited.size === ids.length;

    // Determine series vs parallel:
    // If any component node has degree > 2 → parallel branches exist
    const maxDegree = Math.max(...Object.values(adjMap).map(s => s.size));
    const circuitType = maxDegree > 2 ? 'parallel' : 'series';

    return { isConnected, circuitType };
}

function updateReadingsFromResult(result) {
    const status = document.getElementById('circuitStatus');
    const statusText = document.getElementById('statusText');
    if (!result.valid) {
        updateReadings(0, 0, 0, false);
        status.className = 'circuit-status';
        statusText.textContent = result.reason || 'Circuit open';
        return;
    }
    updateReadings(result.voltage, result.current, result.resistance, true);
    status.className = 'circuit-status closed';
    statusText.textContent = `Circuit CLOSED — ${result.circuitType} (${result.voltage.toFixed(1)}V)`;

    document.getElementById('readType').textContent = result.circuitType;
    document.getElementById('readType').className = 'reading-value';

    const litBulbs = components.filter(c => c.type === 'bulb' && c.lit).length;
    const totalBulbs = components.filter(c => c.type === 'bulb').length;
    document.getElementById('readBulbs').textContent = `${litBulbs}/${totalBulbs}`;
    document.getElementById('readBulbs').className = 'reading-value';
}

function updateReadings(v, i, r, isOn) {
    const cls = isOn ? 'reading-value' : 'reading-value off';
    document.getElementById('readVoltage').textContent   = isOn ? v.toFixed(2) + ' V' : '— V';
    document.getElementById('readVoltage').className = cls;
    document.getElementById('readCurrent').textContent   = isOn ? i.toFixed(3) + ' A' : '— A';
    document.getElementById('readCurrent').className = cls;
    document.getElementById('readResistance').textContent = isOn ? r.toFixed(2) + ' Ω' : '— Ω';
    document.getElementById('readResistance').className = cls;
    if (!isOn) {
        document.getElementById('readType').textContent = '—';
        document.getElementById('readType').className = 'reading-value off';
        document.getElementById('readBulbs').textContent = '—';
        document.getElementById('readBulbs').className = 'reading-value off';
        const status = document.getElementById('circuitStatus');
        const statusText = document.getElementById('statusText');
        if (!isSimulating) {
            status.className = 'circuit-status';
            statusText.textContent = 'Circuit stopped';
        }
    }
}

// ==========================================
// AUTO-ARRANGE
// ==========================================
function autoArrangeCircuit() {
    if (components.length === 0) { showToast('⚠️ No components to arrange'); return; }
    const cx = svg.clientWidth / 2;
    const cy = svg.clientHeight / 2;
    const batteries = components.filter(c => c.type === 'battery');
    const others = components.filter(c => c.type !== 'battery');

    // Place battery at left-center
    batteries.forEach((b, i) => {
        b.x = 80; b.y = snapToGrid(cy - 25 + i * 70);
    });

    // Arrange others in a row/grid
    const cols = Math.ceil(Math.sqrt(others.length));
    others.forEach((c, i) => {
        const col = i % cols;
        const row = Math.floor(i / cols);
        c.x = snapToGrid(220 + col * 120);
        c.y = snapToGrid(cy - 60 + row * 100);
    });

    // Rebuild wires based on positions if connected
    wires.forEach(w => {
        const fromComp = components.find(c => c.id === w.fromComp);
        const toComp = components.find(c => c.id === w.toComp);
        if (fromComp && toComp) {
            const fromT = getTerminals(fromComp).find(t => t.id === w.fromId);
            const toT = getTerminals(toComp).find(t => t.id === w.toId);
            if (fromT && toT) {
                w.x1 = fromT.x; w.y1 = fromT.y;
                w.x2 = toT.x; w.y2 = toT.y;
            }
        }
    });

    rerenderAll();
    showToast('✨ Components arranged!');
}

// ==========================================
// QUICK CIRCUIT TEMPLATES
// ==========================================
function loadSeriesTemplate() {
    clearAll();
    // Battery
    addComponent('battery', 60, 150);
    addComponent('switch', 200, 150);
    addComponent('bulb', 330, 130);
    addComponent('bulb', 460, 130);
    addComponent('ammeter', 590, 150);

    setTimeout(() => {
        // Connect in series: battery_R → switch_L, switch_R → bulb1_L, bulb1_R → bulb2_L, bulb2_R → ammeter_L, ammeter_R → battery_L
        const [bat, sw, b1, b2, am] = components;
        const addW = (fromId, toId, fromComp, toComp) => {
            const ft = getTerminals(fromComp).find(t => t.id === fromId);
            const tt = getTerminals(toComp).find(t => t.id === toId);
            if (!ft || !tt) return;
            wires.push({ id: newId(), fromId, fromComp: fromComp.id, toId, toComp: toComp.id, x1: ft.x, y1: ft.y, x2: tt.x, y2: tt.y, live: false });
        };
        addW(bat.id+'_R', sw.id+'_L', bat, sw);
        addW(sw.id+'_R', b1.id+'_L', sw, b1);
        addW(b1.id+'_R', b2.id+'_L', b1, b2);
        addW(b2.id+'_R', am.id+'_L', b2, am);
        addW(am.id+'_R', bat.id+'_L', am, bat);
        renderAllWires();
        updateCounts();
        showToast('📋 Series circuit loaded! Toggle the switch to run.');
    }, 100);
}

function loadParallelTemplate() {
    clearAll();
    addComponent('battery', 60, 180);
    addComponent('switch', 200, 180);
    addComponent('bulb', 370, 100);
    addComponent('bulb', 370, 240);
    addComponent('ammeter', 510, 180);

    setTimeout(() => {
        const [bat, sw, b1, b2, am] = components;
        const addW = (fromId, toId, fromComp, toComp) => {
            const ft = getTerminals(fromComp).find(t => t.id === fromId);
            const tt = getTerminals(toComp).find(t => t.id === toId);
            if (!ft || !tt) return;
            wires.push({ id: newId(), fromId, fromComp: fromComp.id, toId, toComp: toComp.id, x1: ft.x, y1: ft.y, x2: tt.x, y2: tt.y, live: false });
        };
        // battery+ → switch → both bulbs in parallel
        addW(bat.id+'_R', sw.id+'_L', bat, sw);
        addW(sw.id+'_R', b1.id+'_L', sw, b1);
        addW(sw.id+'_R', b2.id+'_L', sw, b2);
        addW(b1.id+'_R', am.id+'_L', b1, am);
        addW(b2.id+'_R', am.id+'_L', b2, am);
        addW(am.id+'_R', bat.id+'_L', am, bat);
        renderAllWires();
        updateCounts();
        showToast('📋 Parallel circuit loaded! Toggle the switch to run.');
    }, 100);
}

// ==========================================
// CANVAS CLICK (deselect)
// ==========================================
svg.addEventListener('click', () => {
    if (mode === 'select') deselectAll();
});

// ==========================================
// COUNTS & HINT
// ==========================================
function updateCounts() {
    document.getElementById('cntBattery').textContent  = components.filter(c => c.type === 'battery').length;
    document.getElementById('cntBulb').textContent     = components.filter(c => c.type === 'bulb').length;
    document.getElementById('cntSwitch').textContent   = components.filter(c => c.type === 'switch').length;
    document.getElementById('cntResistor').textContent = components.filter(c => c.type === 'resistor').length;
    document.getElementById('cntWire').textContent     = wires.length;
}

function updateHint() {
    const hint = document.getElementById('canvasHint');
    if (components.length > 0) hint.classList.add('hidden');
    else hint.classList.remove('hidden');
}

// ==========================================
// KEYBOARD SHORTCUTS
// ==========================================
document.addEventListener('keydown', (e) => {
    if (document.activeElement.tagName === 'INPUT') return;
    if (e.key === 'w' || e.key === 'W') setMode('wire');
    if (e.key === 's' || e.key === 'S') setMode('select');
    if (e.key === 'd' || e.key === 'D') setMode('delete');
    if (e.key === 'r' || e.key === 'R') toggleSimulation();
    if (e.key === 'Escape') { setMode('select'); wireStart = null; wirePreview.setAttribute('opacity', '0'); }
    if (e.key === 'Delete' && selectedComp) deleteComponent(selectedComp);
});

</script>

<!-- Template Quick-Start Bar (below header) -->
<div style="background:rgba(10,20,14,0.9); border-bottom:1px solid rgba(255,255,255,0.07); padding:8px 16px; display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
    <span style="font-size:0.7rem; color:#555; text-transform:uppercase; letter-spacing:1px; font-weight:600;">Quick Templates:</span>
    <button class="btn-circuit" onclick="loadSeriesTemplate()">
        <i class="bi bi-arrow-right"></i> Series Circuit
    </button>
    <button class="btn-circuit" onclick="loadParallelTemplate()">
        <i class="bi bi-diagram-3"></i> Parallel Circuit
    </button>
    <span style="font-size:0.65rem; color:#444; margin-left:auto;">
        Shortcuts: <kbd style="background:#1e293b;color:#94a3b8;padding:1px 5px;border-radius:3px;font-size:0.6rem;">W</kbd> Wire &nbsp;
        <kbd style="background:#1e293b;color:#94a3b8;padding:1px 5px;border-radius:3px;font-size:0.6rem;">S</kbd> Select &nbsp;
        <kbd style="background:#1e293b;color:#94a3b8;padding:1px 5px;border-radius:3px;font-size:0.6rem;">D</kbd> Delete &nbsp;
        <kbd style="background:#1e293b;color:#94a3b8;padding:1px 5px;border-radius:3px;font-size:0.6rem;">R</kbd> Run &nbsp;
        <kbd style="background:#1e293b;color:#94a3b8;padding:1px 5px;border-radius:3px;font-size:0.6rem;">Del</kbd> Remove Selected
    </span>
</div>

<?php include_once '../includes/footer.php'; ?>
