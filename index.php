<?php
// C:\xampp\htdocs\togdheerLab\index.php
// Public landing page. The lab home page (with the side menu) is home.php.
require_once __DIR__ . '/includes/auth.php';
$siteTitle = 'Orbit International College | Virtual Science Lab';
$img = BASE . '/assets/images/landing/';

// [folder, name, picture, alt text, description, [[link, label], ...]]
$labs = [
    ['physics', 'Physics', 'electromagnet', 'Electromagnet simulator lifting paper clips', 'All the Form 1 and Form 2 practicals, from density to thermal expansion, plus a circuit builder.', [
        ['physics/index.php?topic=hookes_law', "Hooke's law"],
        ['physics/index.php?topic=electromagnetism', 'Electromagnetism'],
        ['physics/index.php?topic=brownian_motion', 'Brownian motion'],
        ['physics/index.php?topic=surface_tension', 'Surface tension'],
        ['physics/circuit_builder.php', 'Circuit builder'],
    ]],
    ['chemistry', 'Chemistry', 'distil', 'Simple distillation simulator collecting pure water', 'Separate mixtures, prepare gases and test solutions, with nothing to spill or break.', [
        ['chemistry/index.php?topic=distillation', 'Distillation'],
        ['chemistry/index.php?topic=prep_oxygen', 'Preparing oxygen'],
        ['chemistry/index.php?topic=titration', 'Titration'],
        ['chemistry/index.php?topic=electrolysis', 'Electrolysis'],
        ['chemistry/index.php?topic=periodic', 'Periodic table'],
    ]],
    ['biology', 'Biology', 'microscope', 'Onion cells seen through the virtual microscope', 'Bring six microscope slides into focus, then see how the heart and digestion work.', [
        ['biology/index.php?topic=microscope', 'Microscope'],
        ['biology/index.php?topic=cells', 'Animal and plant cells'],
        ['biology/index.php?topic=systems', 'Heart and circulation'],
        ['biology/index.php?topic=digestion', 'Digestion'],
        ['biology/index.php?topic=genetics', 'Genetics'],
    ]],
    ['mathematics', 'Mathematics', 'plot', 'Sine wave drawn by the graph plotter', 'Plot functions, solve quadratic equations and measure angles.', [
        ['mathematics/index.php?topic=plotter', 'Graph plotter'],
        ['mathematics/index.php?topic=quadratic', 'Quadratic solver'],
        ['mathematics/index.php?topic=geometry', 'Geometry and angles'],
    ]],
];

// [subject, link, picture, title, note, label]
$experiments = [
    ['physics', 'physics/index.php?topic=density_irregular', 'density', 'Density of a pebble', 'Weigh it, lower it into water, work out the density.', 'Form 1'],
    ['chemistry', 'chemistry/index.php?topic=filtration', 'filter', 'Filtration', 'Separate sand from water with filter paper.', 'Chemistry'],
    ['biology', 'biology/index.php?topic=cells', 'cells', 'Animal and plant cells', 'Click each organelle to learn what it does.', 'Biology'],
    ['physics', 'physics/index.php?topic=magnetic_force', 'magnet', 'Magnetic force', 'Watch iron filings follow the magnetic field.', 'Form 1'],
    ['chemistry', 'chemistry/index.php?topic=chromatography', 'chroma', 'Chromatography', 'See the dyes in ink separate into bands.', 'Chemistry'],
    ['physics', 'physics/index.php?topic=hookes_law', 'hooke', "Hooke's law", 'Add weight to a spring and plot the extension.', 'Form 1'],
    ['biology', 'biology/index.php?topic=photosynthesis', 'photo', 'Photosynthesis', 'Change the light and count the bubbles.', 'Biology'],
    ['mathematics', 'mathematics/index.php?topic=plotter', 'plot', 'Graph plotter', 'Draw a function and read its coordinates.', 'Mathematics'],
    ['chemistry', 'chemistry/index.php?topic=prep_oxygen', 'oxygen', 'Preparing oxygen', 'Make the gas and test it with a glowing splint.', 'Chemistry'],
    ['physics', 'physics/index.php?topic=diffusion_gases', 'diffusion', 'Diffusion in gases', 'Follow carbon dioxide into a second jar.', 'Form 2'],
    ['biology', 'biology/index.php?topic=genetics', 'genetics', 'Punnett square', 'Cross two parents and read the ratios.', 'Biology'],
    ['chemistry', 'chemistry/index.php?topic=neutralization_reaction', 'neutral', 'Neutralization', 'Mix acid and alkali, then read the temperature.', 'Chemistry'],
    ['mathematics', 'mathematics/index.php?topic=geometry', 'geo', 'Geometry and angles', 'Turn the protractor to measure an angle.', 'Mathematics'],
    ['chemistry', 'chemistry/index.php?topic=crystallization', 'crystal', 'Crystallization', 'Heat, cool and collect the crystals.', 'Chemistry'],
    ['biology', 'biology/index.php?topic=digestion', 'digestion', 'Digestive system', 'Click an organ to see how it breaks down food.', 'Biology'],
    ['biology', 'biology/index.php?topic=growth', 'growth', 'Plant growth', 'Set light and water, then grow a plant.', 'Biology'],
];
include 'includes/site_top.php';
?>
<main>
    <!-- HERO -->
    <header class="hero" id="top">
        <span class="blob b1"></span><span class="blob b2"></span>
        <div class="wrap hero-grid">
            <div class="rv">
                <span class="eyebrow">Virtual Science Lab</span>
                <h1>Run the experiment, <em>see the science</em></h1>
                <p>Physics, chemistry, biology and maths experiments you can repeat as many times as you need. It is free, and students don't need an account.</p>
                <div class="actions">
                    <a class="site-btn" href="<?php echo BASE; ?>/home.php">Open the labs</a>
                    <a class="site-btn site-btn-ghost" href="#experiments">Browse experiments</a>
                </div>
            </div>
            <div class="hero-visual rv">
                <div class="ph ph-a"><img src="<?php echo $img; ?>glassware.webp" alt="Glass beakers and a pipette on a laboratory bench"></div>
                <div class="ph ph-b"><img src="<?php echo $img; ?>distil.webp" alt="Distillation simulator collecting pure water"></div>
                <div class="float f1"><span class="dot"><i class="bi bi-clipboard2-pulse-fill"></i></span><div><strong>26</strong>guided practicals</div></div>
                <div class="float f2"><span class="dot"><i class="bi bi-mortarboard-fill"></i></span><div><strong>2012</strong>college founded</div></div>
            </div>
        </div>
    </header>

    <div class="wrap">
        <div class="stats rv">
            <div class="stat"><b data-count="4">4</b><span>Laboratories</span></div>
            <div class="stat"><b data-count="15">15</b><span>Physics practicals</span></div>
            <div class="stat"><b data-count="11">11</b><span>Chemistry practicals</span></div>
            <div class="stat"><b data-count="5">5</b><span>Calculators</span></div>
        </div>
    </div>

    <!-- MOVING STRIP -->
    <div class="strip" aria-hidden="true">
        <div class="strip-track">
            <?php foreach ([0, 1] as $copy): foreach ($experiments as $e): ?>
            <img src="<?php echo $img . $e[2]; ?>.webp" alt="" width="220" height="150">
            <?php endforeach; endforeach; ?>
        </div>
    </div>

    <!-- LABS -->
    <section id="labs">
        <div class="wrap">
            <div class="sec-head rv">
                <div><span class="eyebrow">Four laboratories</span><h2>Choose your lab</h2></div>
                <p class="lead">Every lab opens in the browser. Pick a subject, or go straight to one of its experiments.</p>
            </div>
            <div class="lab-grid">
                <?php foreach ($labs as $k => [$slug, $name, $pic, $alt, $text, $topics]): ?>
                <article class="lab <?php echo $k % 3 ? 'gold' : 'blue'; ?> rv">
                    <div class="lab-img">
                        <img src="<?php echo $img . $pic; ?>.webp" alt="<?php echo htmlspecialchars($alt); ?>" loading="lazy">
                        <span class="tag"><?php echo $name; ?></span>
                    </div>
                    <div class="lab-body">
                        <h3><a href="<?php echo BASE; ?>/<?php echo $slug; ?>/index.php"><?php echo $name; ?> laboratory</a></h3>
                        <p><?php echo $text; ?></p>
                        <div class="chips"><?php foreach ($topics as [$url, $label]): ?><a class="chip" href="<?php echo BASE; ?>/<?php echo htmlspecialchars($url); ?>"><?php echo htmlspecialchars($label); ?></a><?php endforeach; ?></div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS + PH BENCH -->
    <section class="white" id="how">
        <div class="wrap story">
            <div class="rv">
                <span class="eyebrow">How it works</span>
                <h2>From the aim to the result</h2>
                <ol class="timeline">
                    <li><b>Read</b><p>The experiment page gives the aim, theory, materials and procedure.</p></li>
                    <li class="am"><b>Run</b><p>Pour, heat, weigh or connect. If something goes wrong, press reset and try again.</p></li>
                    <li><b>Record</b><p>Take readings from the screen and compare them with the expected observation.</p></li>
                    <li class="am"><b>Test yourself</b><p>Finish with a short quiz to find out what to revise.</p></li>
                </ol>
            </div>
            <div class="bench rv" id="bench">
                <svg class="beaker" viewBox="0 0 260 240" aria-hidden="true">
                    <path class="beaker-liquid" d="M45 112 q21 -9 42 0 t43 0 t43 0 t42 0 V196 a18 18 0 0 1 -18 18 H63 a18 18 0 0 1 -18 -18 Z"/>
                    <g class="beaker-bubbles"><circle cx="92" cy="190" r="5"/><circle cx="138" cy="198" r="7"/><circle cx="172" cy="184" r="4"/></g>
                    <path class="beaker-glass" d="M30 30 q15 3 15 18 V196 a18 18 0 0 0 18 18 H197 a18 18 0 0 0 18 -18 V48 q0 -15 15 -18 Z"/>
                    <path class="beaker-marks" d="M190 92h25M200 118h15M190 144h25M200 170h15"/>
                </svg>
                <div class="bench-read" aria-live="polite">
                    <strong>pH <span id="phValue">11</span></strong>
                    <span id="phName">Ammonia solution, an alkali</span>
                </div>
                <div class="ph-control">
                    <label for="phRange">Try it: slide along the pH scale</label>
                    <input type="range" id="phRange" min="0" max="14" step="1" value="11">
                    <div class="ph-ends"><span>0 acid</span><span>7 neutral</span><span>14 alkali</span></div>
                </div>
                <a class="bench-link" href="<?php echo BASE; ?>/chemistry/index.php?topic=acids">Open the full pH experiment</a>
            </div>
        </div>
    </section>

    <!-- EXPERIMENTS -->
    <section id="experiments">
        <div class="wrap">
            <div class="sec-head rv">
                <div><span class="eyebrow">Experiments</span><h2>What you can try today</h2></div>
                <div class="filters" id="filters" role="group" aria-label="Filter experiments by subject">
                    <button type="button" class="on" data-f="all" aria-pressed="true">All</button>
                    <?php foreach ($labs as $l): ?><button type="button" data-f="<?php echo $l[0]; ?>" aria-pressed="false"><?php echo $l[1]; ?></button><?php endforeach; ?>
                </div>
            </div>
            <div class="exp-grid">
                <?php foreach ($experiments as [$g, $url, $pic, $title, $note, $label]): ?>
                <a class="exp" data-g="<?php echo $g; ?>" href="<?php echo BASE; ?>/<?php echo htmlspecialchars($url); ?>">
                    <span class="exp-img"><img src="<?php echo $img . $pic; ?>.webp" alt="" loading="lazy"></span>
                    <span class="exp-body"><strong><?php echo htmlspecialchars($title); ?></strong><small><?php echo htmlspecialchars($note); ?></small><span class="cat"><?php echo $label; ?></span></span>
                </a>
                <?php endforeach; ?>
            </div>
            <p class="more"><a class="site-btn site-btn-ghost" href="<?php echo BASE; ?>/experiments/index.php">See all experiments</a></p>
        </div>
    </section>

    <!-- AFTER THE EXPERIMENT -->
    <section class="tight">
        <div class="wrap">
            <div class="sec-head rv"><div><span class="eyebrow">After the experiment</span><h2>Keep your results</h2></div></div>
            <div class="podium">
                <a class="pod pod1 rv" href="<?php echo BASE; ?>/experiments/index.php"><img src="<?php echo $img; ?>report.webp" alt="" loading="lazy"><h3>Print the lab report</h3><p>Aim, theory, materials, procedure and conclusion on a printable report.</p></a>
                <a class="pod pod2 rv" href="<?php echo BASE; ?>/quizzes/quiz.php"><img src="<?php echo $img; ?>certificate.webp" alt="" loading="lazy"><h3>Earn a certificate</h3><p>Five questions in three minutes. Score 60% or more to download it.</p></a>
                <a class="pod pod3 rv" href="<?php echo BASE; ?>/calculators.php"><img src="<?php echo $img; ?>calculator.webp" alt="" loading="lazy"><h3>Check your numbers</h3><p>Scientific calculator, unit converter and percentage calculator.</p></a>
            </div>
        </div>
    </section>

    <!-- CIRCUITS -->
    <section class="tight">
        <div class="wrap">
            <div class="feature rv">
                <div>
                    <span class="eyebrow">Electric circuits</span>
                    <h2>See the current, not only the formula</h2>
                    <p>Change the cell voltage or lamp resistance and every ammeter updates at once. Switch between series and parallel to compare how the current divides.</p>
                    <div class="actions">
                        <a class="site-btn site-btn-gold" href="<?php echo BASE; ?>/physics/index.php?topic=current_series_parallel">Try the circuit</a>
                        <a class="site-btn site-btn-line" href="<?php echo BASE; ?>/physics/circuit_builder.php">Build your own</a>
                    </div>
                </div>
                <img src="<?php echo $img; ?>circuit.webp" width="1500" height="791" alt="Series circuit simulator with two lamps, three ammeters and live current readings" loading="lazy">
            </div>
        </div>
    </section>

    <!-- TEACHERS + QUESTIONS -->
    <section class="white">
        <div class="wrap two">
            <div class="panel teach rv" style="background-image: linear-gradient(160deg, rgba(20,32,79,.94) 35%, rgba(21,88,160,.78)), url('<?php echo $img; ?>formulas.webp')">
                <span class="eyebrow">For teachers</span>
                <h2>Teach with it in class</h2>
                <p>Show an experiment on a projector, or let students repeat it on their own after the lesson. Log in to manage experiments, quiz questions, videos and downloads.</p>
                <?php if (current_admin()): ?>
                <a class="site-btn site-btn-gold" href="<?php echo BASE; ?>/admin/index.php">Open the admin panel</a>
                <?php else: ?>
                <a class="site-btn site-btn-gold" href="<?php echo BASE; ?>/login.php">Teacher login</a>
                <?php endif; ?>
            </div>
            <div class="faq rv">
                <span class="eyebrow">Questions</span>
                <h2>Before you start</h2>
                <details open><summary>Do students need an account?</summary><p>No. Every lab, quiz and calculator opens without logging in. Only teachers who manage the content need an account.</p></details>
                <details><summary>Which classes is it for?</summary><p>Secondary school. Physics practicals are arranged by Form 1 and Form 2. Chemistry, biology and mathematics are arranged by topic.</p></details>
                <details><summary>Can I use it on a phone?</summary><p>Yes, it opens in a phone browser. A tablet or computer is better for the simulators, because the diagrams and readings are larger.</p></details>
                <details><summary>Does it replace the real laboratory?</summary><p>No. Use it to prepare before a practical, to repeat one afterwards, or when the equipment is not available.</p></details>
            </div>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact">
        <div class="wrap contact">
            <div class="rv">
                <span class="eyebrow">Contact</span>
                <h2>Have a question?</h2>
                <p class="lead">Ask about an experiment, a quiz or using the lab with your class. Your message goes to the college's admin panel.</p>
            </div>
            <form class="form rv" method="post" action="<?php echo BASE; ?>/contact.php">
                <div class="row2">
                    <label>Name<input name="name" maxlength="100" autocomplete="name" required></label>
                    <label>Email<input type="email" name="email" maxlength="100" autocomplete="email" required></label>
                </div>
                <label>Message<textarea name="message" rows="4" required></textarea></label>
                <button class="site-btn" type="submit">Send message</button>
            </form>
        </div>
    </section>
</main>
<script>
(function () {
    // [solution colour with universal indicator, example substance]
    var scale = [
        ['#C81D3A', 'Dilute hydrochloric acid, a strong acid'], ['#D93A2B', 'Stomach acid, a strong acid'],
        ['#E85D25', 'Lemon juice, an acid'], ['#F07F1E', 'Vinegar, a weak acid'],
        ['#F5A21C', 'Tomato juice, a weak acid'], ['#F4C020', 'Black coffee, a weak acid'],
        ['#D3CB2E', 'Milk, very slightly acidic'], ['#2F9A4A', 'Pure water, neutral'],
        ['#1F8C6C', 'Sea water, slightly alkaline'], ['#1B8089', 'Baking soda solution, a weak alkali'],
        ['#2070A4', 'Milk of magnesia, a weak alkali'], ['#2B5AAE', 'Ammonia solution, an alkali'],
        ['#3B47AB', 'Limewater, an alkali'], ['#4C3799', 'Oven cleaner, a strong alkali'],
        ['#54287F', 'Sodium hydroxide solution, a strong alkali']
    ];
    var bench = document.getElementById('bench'), range = document.getElementById('phRange');
    function show() {
        var ph = +range.value;
        bench.style.setProperty('--solution', scale[ph][0]);
        bench.classList.toggle('bench-light', ph >= 2 && ph <= 6);
        document.getElementById('phValue').textContent = ph;
        document.getElementById('phName').textContent = scale[ph][1];
        range.setAttribute('aria-valuetext', 'pH ' + ph + ', ' + scale[ph][1]);
    }
    range.addEventListener('input', show);
    show();
})();

// Experiment filters
document.getElementById('filters').addEventListener('click', function (e) {
    var b = e.target.closest('button');
    if (!b) return;
    this.querySelectorAll('button').forEach(function (x) { x.classList.toggle('on', x === b); x.setAttribute('aria-pressed', x === b); });
    document.querySelectorAll('.exp').forEach(function (p) { p.hidden = b.dataset.f !== 'all' && p.dataset.g !== b.dataset.f; });
});

// Sections fade in and the numbers count up as they come into view
(function () {
    var still = matchMedia('(prefers-reduced-motion: reduce)').matches, items = document.querySelectorAll('.rv');
    if (still || !('IntersectionObserver' in window)) { items.forEach(function (el) { el.classList.add('in'); }); return; }
    var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
            if (!en.isIntersecting) return;
            en.target.classList.add('in');
            io.unobserve(en.target);
            en.target.querySelectorAll('[data-count]').forEach(function (el) {
                var end = +el.dataset.count, t0 = performance.now();
                (function tick(t) {
                    var k = Math.min(1, Math.max(0, (t - t0) / 1200));
                    el.textContent = Math.round(end * (1 - Math.pow(1 - k, 3)));
                    if (k < 1) requestAnimationFrame(tick);
                })(t0);
            });
        });
    }, { threshold: 0.12 });
    items.forEach(function (el) { io.observe(el); });
})();
</script>
<?php include 'includes/site_bottom.php'; ?>
