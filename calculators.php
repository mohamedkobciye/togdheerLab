<?php
// C:\xampp\htdocs\togdheerLab\calculators.php
$pageTitle = "Scientific Calculators";
require_once 'includes/db_connect.php';

$activeTab = isset($_GET['type']) ? $_GET['type'] : 'scientific';

include_once 'includes/header.php';
?>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="display-5 font-weight-bold" style="color: var(--primary-color);">Scientific Calculator & Tools</h1>
        <p class="lead text-muted">A comprehensive toolbox containing equation solves, body index computations, and unit conversion matrices.</p>
        <div class="w-25 border-bottom border-3 border-success mx-auto" style="border-color: var(--primary-color) !important;"></div>
    </div>

    <div class="row g-4">
        <!-- Sidebar Navigation Tab Selectors -->
        <div class="col-lg-3 col-md-4">
            <div class="card border-0 shadow-sm glass-panel p-3">
                <ul class="nav flex-column nav-pills gap-2">
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $activeTab === 'scientific' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?type=scientific" style="<?php echo $activeTab === 'scientific' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-calculator-fill me-2"></i> Scientific Calculator
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $activeTab === 'converter' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?type=converter" style="<?php echo $activeTab === 'converter' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-arrow-left-right me-2"></i> Unit Converter
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $activeTab === 'bmi' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?type=bmi" style="<?php echo $activeTab === 'bmi' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-person-fill-check me-2"></i> BMI Calculator
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $activeTab === 'percentage' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?type=percentage" style="<?php echo $activeTab === 'percentage' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-percent me-2"></i> Percentage Calculator
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-start <?php echo $activeTab === 'age' ? 'active bg-success' : 'text-dark-emphasis'; ?>" href="?type=age" style="<?php echo $activeTab === 'age' ? 'background-color: var(--primary-color) !important;' : ''; ?>">
                            <i class="bi bi-calendar-event me-2"></i> Age Calculator
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Calculator Layout Body -->
        <div class="col-lg-9 col-md-8">
            <div class="card border-0 shadow-sm glass-card p-4">
                
                <!-- 1. SCIENTIFIC CALCULATOR -->
                <?php if ($activeTab === 'scientific'): ?>
                    <h3 class="font-weight-bold mb-4 text-dark-emphasis">Scientific Calculator</h3>
                    <div class="calc-container border border-light-subtle bg-dark rounded-4 shadow p-4 text-white">
                        <input type="text" id="calcDisplay" class="form-control calc-screen mb-3 text-end bg-black text-success font-monospace" disabled value="0">
                        
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('sin')">sin</button></div>
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('cos')">cos</button></div>
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('tan')">tan</button></div>
                            <div class="col-3"><button class="btn btn-danger calc-btn" onclick="calcClear()">C</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('log')">log</button></div>
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('ln')">ln</button></div>
                            <div class="col-3"><button class="btn btn-secondary calc-btn" onclick="calcPress('sqrt')">√</button></div>
                            <div class="col-3"><button class="btn btn-warning calc-btn" onclick="calcPress('/')">/</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('7')">7</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('8')">8</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('9')">9</button></div>
                            <div class="col-3"><button class="btn btn-warning calc-btn" onclick="calcPress('*')">*</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('4')">4</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('5')">5</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('6')">6</button></div>
                            <div class="col-3"><button class="btn btn-warning calc-btn" onclick="calcPress('-')">-</button></div>
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('1')">1</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('2')">2</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('3')">3</button></div>
                            <div class="col-3"><button class="btn btn-warning calc-btn" onclick="calcPress('+')">+</button></div>
                        </div>
                        <div class="row g-2">
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('0')">0</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('.')">.</button></div>
                            <div class="col-3"><button class="btn btn-light calc-btn text-dark" onclick="calcPress('pi')">π</button></div>
                            <div class="col-3"><button class="btn btn-success calc-btn" onclick="calcSolve()">=</button></div>
                        </div>
                    </div>

                    <script>
                        const display = document.getElementById('calcDisplay');
                        function calcPress(val) {
                            if (display.value === '0' || display.value === 'Error') {
                                display.value = '';
                            }
                            if (val === 'sin' || val === 'cos' || val === 'tan' || val === 'log' || val === 'ln' || val === 'sqrt') {
                                display.value += val + '(';
                            } else if (val === 'pi') {
                                display.value += Math.PI;
                            } else {
                                display.value += val;
                            }
                        }
                        function calcClear() {
                            display.value = '0';
                        }
                        function calcSolve() {
                            try {
                                let expr = display.value;
                                // Basic replacements for math constants/funcs
                                expr = expr.replace(/sin\(/g, 'Math.sin(');
                                expr = expr.replace(/cos\(/g, 'Math.cos(');
                                expr = expr.replace(/tan\(/g, 'Math.tan(');
                                expr = expr.replace(/log\(/g, 'Math.log10(');
                                expr = expr.replace(/ln\(/g, 'Math.log(');
                                expr = expr.replace(/sqrt\(/g, 'Math.sqrt(');
                                display.value = eval(expr);
                            } catch (e) {
                                display.value = 'Error';
                            }
                        }
                    </script>

                <!-- 2. UNIT CONVERTER -->
                <?php elseif ($activeTab === 'converter'): ?>
                    <h3 class="font-weight-bold mb-4 text-dark-emphasis">Multi-Unit Converter</h3>
                    
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">Select Category</label>
                            <select id="convCat" class="form-select">
                                <option value="length">Length</option>
                                <option value="weight">Weight/Mass</option>
                                <option value="temp">Temperature</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">Convert From</label>
                            <select id="convFrom" class="form-select"></select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label font-weight-bold">Convert To</label>
                            <select id="convTo" class="form-select"></select>
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="form-label font-weight-bold">Enter Value</label>
                            <input type="number" id="convInput" class="form-control" value="1">
                        </div>
                        <div class="col-md-6 mt-4">
                            <label class="form-label font-weight-bold">Converted Output</label>
                            <input type="text" id="convOutput" class="form-control bg-light font-monospace fw-bold" disabled>
                        </div>
                    </div>

                    <script>
                        const convCat = document.getElementById('convCat');
                        const convFrom = document.getElementById('convFrom');
                        const convTo = document.getElementById('convTo');
                        const convInput = document.getElementById('convInput');
                        const convOutput = document.getElementById('convOutput');

                        const units = {
                            length: {
                                meters: 1,
                                kilometers: 1000,
                                centimeters: 0.01,
                                miles: 1609.34
                            },
                            weight: {
                                grams: 1,
                                kilograms: 1000,
                                pounds: 453.592,
                                ounces: 28.3495
                            },
                            temp: {
                                celsius: 'C',
                                fahrenheit: 'F',
                                kelvin: 'K'
                            }
                        };

                        function populateUnits() {
                            const cat = convCat.value;
                            convFrom.innerHTML = '';
                            convTo.innerHTML = '';
                            
                            Object.keys(units[cat]).forEach(u => {
                                convFrom.innerHTML += `<option value="${u}">${u}</option>`;
                                convTo.innerHTML += `<option value="${u}">${u}</option>`;
                            });
                            // select next unit by default for conversion to
                            if (convTo.options.length > 1) {
                                convTo.selectedIndex = 1;
                            }
                            performConversion();
                        }

                        function performConversion() {
                            const cat = convCat.value;
                            const from = convFrom.value;
                            const to = convTo.value;
                            const val = parseFloat(convInput.value);

                            if (isNaN(val)) {
                                convOutput.value = '';
                                return;
                            }

                            if (cat === 'temp') {
                                if (from === to) {
                                    convOutput.value = val;
                                } else if (from === 'celsius' && to === 'fahrenheit') {
                                    convOutput.value = ((val * 9/5) + 32).toFixed(2);
                                } else if (from === 'celsius' && to === 'kelvin') {
                                    convOutput.value = (val + 273.15).toFixed(2);
                                } else if (from === 'fahrenheit' && to === 'celsius') {
                                    convOutput.value = ((val - 32) * 5/9).toFixed(2);
                                } else if (from === 'fahrenheit' && to === 'kelvin') {
                                    convOutput.value = (((val - 32) * 5/9) + 273.15).toFixed(2);
                                } else if (from === 'kelvin' && to === 'celsius') {
                                    convOutput.value = (val - 273.15).toFixed(2);
                                } else if (from === 'kelvin' && to === 'fahrenheit') {
                                    convOutput.value = (((val - 273.15) * 9/5) + 32).toFixed(2);
                                }
                            } else {
                                // convert to base unit, then convert to target unit
                                const fromScale = units[cat][from];
                                const toScale = units[cat][to];
                                const result = (val * fromScale) / toScale;
                                convOutput.value = result.toFixed(6).replace(/\.?0+$/, '');
                            }
                        }

                        convCat.addEventListener('change', populateUnits);
                        convFrom.addEventListener('change', performConversion);
                        convTo.addEventListener('change', performConversion);
                        convInput.addEventListener('input', performConversion);
                        
                        populateUnits();
                    </script>

                <!-- 3. BMI CALCULATOR -->
                <?php elseif ($activeTab === 'bmi'): ?>
                    <h3 class="font-weight-bold mb-4 text-dark-emphasis">BMI Calculator</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Weight (kg)</label>
                            <input type="number" id="bmiWeight" class="form-control" placeholder="e.g. 70" value="65">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Height (cm)</label>
                            <input type="number" id="bmiHeight" class="form-control" placeholder="e.g. 175" value="170">
                        </div>
                        <div class="col-12 mt-4">
                            <button class="btn btn-grad px-4" onclick="solveBMI()"><i class="bi bi-person-fill-check"></i> Calculate BMI</button>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="p-3 bg-light rounded text-dark font-monospace" id="bmiOutput">
                                Enter parameters and calculate.
                            </div>
                        </div>
                    </div>

                    <script>
                        function solveBMI() {
                            const w = parseFloat(document.getElementById('bmiWeight').value);
                            const h = parseFloat(document.getElementById('bmiHeight').value) / 100;
                            const output = document.getElementById('bmiOutput');

                            if (isNaN(w) || isNaN(h) || h === 0) {
                                output.innerText = "Please enter valid values.";
                                return;
                            }

                            const bmi = w / (h * h);
                            let category = '';
                            if (bmi < 18.5) category = '<span class="text-warning">Underweight</span>';
                            else if (bmi < 25) category = '<span class="text-success">Normal weight</span>';
                            else if (bmi < 30) category = '<span class="text-warning">Overweight</span>';
                            else category = '<span class="text-danger">Obesity</span>';

                            output.innerHTML = `Your Body Mass Index (BMI) is: <strong>${bmi.toFixed(1)}</strong><br>Category: <strong>${category}</strong>`;
                        }
                    </script>

                <!-- 4. PERCENTAGE CALCULATOR -->
                <?php elseif ($activeTab === 'percentage'): ?>
                    <h3 class="font-weight-bold mb-4 text-dark-emphasis">Percentage Calculator</h3>
                    <div class="row g-3 align-items-center">
                        <div class="col-auto">What is</div>
                        <div class="col-md-3">
                            <input type="number" id="pctP" class="form-control" value="15">
                        </div>
                        <div class="col-auto">% of</div>
                        <div class="col-md-3">
                            <input type="number" id="pctW" class="form-control" value="200">
                        </div>
                        <div class="col-auto">?</div>
                        <div class="col-12">
                            <button class="btn btn-grad" onclick="solvePct()">Calculate</button>
                        </div>
                        <div class="col-12">
                            <div id="pctOutput" class="p-3 bg-light rounded font-monospace mt-3">Ready.</div>
                        </div>
                    </div>

                    <script>
                        function solvePct() {
                            const p = parseFloat(document.getElementById('pctP').value);
                            const w = parseFloat(document.getElementById('pctW').value);
                            const output = document.getElementById('pctOutput');
                            if (isNaN(p) || isNaN(w)) {
                                output.innerText = "Error: invalid values.";
                                return;
                            }
                            const res = (p / 100) * w;
                            output.innerHTML = `Result: <strong>${p}%</strong> of <strong>${w}</strong> is <strong>${res}</strong>.`;
                        }
                    </script>

                <!-- 5. AGE CALCULATOR -->
                <?php elseif ($activeTab === 'age'): ?>
                    <h3 class="font-weight-bold mb-4 text-dark-emphasis">Age Calculator</h3>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label font-weight-bold">Select Date of Birth</label>
                            <input type="date" id="dobInput" class="form-control" value="2005-01-01">
                        </div>
                        <div class="col-12 mt-4">
                            <button class="btn btn-grad px-4" onclick="solveAge()"><i class="bi bi-calendar-check"></i> Calculate Exact Age</button>
                        </div>
                        <div class="col-12 mt-4">
                            <div class="p-3 bg-light rounded text-dark font-monospace" id="ageOutput">
                                Select date and calculate.
                            </div>
                        </div>
                    </div>

                    <script>
                        function solveAge() {
                            const dobStr = document.getElementById('dobInput').value;
                            const output = document.getElementById('ageOutput');
                            if (!dobStr) {
                                output.innerText = "Please choose a valid date.";
                                return;
                            }

                            const dob = new Date(dobStr);
                            const now = new Date();

                            let years = now.getFullYear() - dob.getFullYear();
                            let months = now.getMonth() - dob.getMonth();
                            let days = now.getDate() - dob.getDate();

                            if (days < 0) {
                                months--;
                                // get days in previous month
                                const prevMonth = new Date(now.getFullYear(), now.getMonth(), 0);
                                days += prevMonth.getDate();
                            }
                            if (months < 0) {
                                years--;
                                months += 12;
                            }

                            output.innerHTML = `Exact Age: <strong>${years} years, ${months} months, and ${days} days</strong>.`;
                        }
                    </script>

                <?php endif; ?>

            </div>
        </div>
    </div>
</div>

<?php include_once 'includes/footer.php'; ?>
