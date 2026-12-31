<footer class="site-foot">
    <div class="wrap">
        <div class="foot">
            <div>
                <a class="foot-brand" href="<?php echo BASE; ?>/index.php"><img src="<?php echo BASE; ?>/assets/images/logo/orbit.png" alt="" width="56" height="56"> Orbit International College</a>
                <p>Virtual science lab for physics, chemistry, biology and mathematics. Burao, Somaliland.</p>
            </div>
            <div>
                <h4>Laboratories</h4>
                <a href="<?php echo BASE; ?>/physics/index.php">Physics</a>
                <a href="<?php echo BASE; ?>/chemistry/index.php">Chemistry</a>
                <a href="<?php echo BASE; ?>/biology/index.php">Biology</a>
                <a href="<?php echo BASE; ?>/mathematics/index.php">Mathematics</a>
            </div>
            <div>
                <h4>More</h4>
                <a href="<?php echo BASE; ?>/quizzes/quiz.php">Quizzes</a>
                <a href="<?php echo BASE; ?>/downloads.php">Downloads</a>
                <a href="<?php echo BASE; ?>/about.php">About</a>
                <a href="<?php echo BASE; ?>/contact.php">Contact</a>
            </div>
        </div>
        <div class="foot-bottom">&copy; <?php echo date('Y'); ?> Orbit International College</div>
    </div>
</footer>
<script src="<?php echo BASE; ?>/assets/vendor/bootstrap.bundle.min.js"></script>
<script src="<?php echo BASE; ?>/assets/js/main.js"></script>
<script>addEventListener('scroll', function () { document.getElementById('siteNav').classList.toggle('scrolled', scrollY > 10); }, { passive: true });</script>
</body>
</html>
