<?php
// C:\xampp\htdocs\togdheerLab\login.php
require_once 'includes/auth.php';
auth_session();

$next = $_POST['next'] ?? $_GET['next'] ?? '';
if (!is_string($next) || !preg_match('#^' . preg_quote(BASE, '#') . '/admin/([a-z]+\.php)?$#', $next)) {
    $next = BASE . '/admin/index.php';
}
if (current_admin()) { header('Location: ' . $next); exit(); }

$error = '';
$setup = false;
$ready = false;
$username = '';
// The first account can only be created on the computer that runs the site.
$isLocal = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);

function start_admin_session($name, $next) {
    session_regenerate_id(true);
    unset($_SESSION['csrf']);
    $_SESSION['admin_name'] = $name;
    header('Location: ' . $next);
    exit();
}

try {
    require_once 'includes/db_connect.php';
    $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(60) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        failed_attempts INT NOT NULL DEFAULT 0,
        locked_until DATETIME NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $setup = (int)$pdo->query("SELECT COUNT(*) FROM admins")->fetchColumn() === 0;
    $ready = true;

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $username = is_string($_POST['username'] ?? null) ? trim($_POST['username']) : '';
        $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';

        if (!csrf_ok()) {
            $error = 'This page expired. Please try again.';
        } elseif ($setup) {
            if (!$isLocal) {
                $error = 'The first account must be created on the computer that runs this site.';
            } elseif ($username === '' || mb_strlen($username) > 60) {
                $error = 'Enter a username of up to 60 characters.';
            } elseif (strlen($password) < 8) {
                $error = 'Use a password with at least 8 characters.';
            } elseif ($password !== ($_POST['confirm'] ?? '')) {
                $error = 'The two passwords do not match.';
            } else {
                $pdo->prepare("INSERT INTO admins (username, password_hash) VALUES (?, ?)")
                    ->execute([$username, password_hash($password, PASSWORD_DEFAULT)]);
                start_admin_session($username, $next);
            }
        } else {
            $stmt = $pdo->prepare("SELECT *, (locked_until IS NOT NULL AND locked_until > NOW()) AS locked FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && $admin['locked']) {
                $error = 'Too many wrong passwords. Wait 5 minutes, then try again.';
            } elseif ($admin && password_verify($password, $admin['password_hash'])) {
                $pdo->prepare("UPDATE admins SET failed_attempts = 0, locked_until = NULL WHERE id = ?")->execute([$admin['id']]);
                start_admin_session($admin['username'], $next);
            } else {
                if ($admin) {
                    // Five wrong passwords in a row lock the account for 5 minutes.
                    $fails = $admin['failed_attempts'] + 1;
                    $pdo->prepare("UPDATE admins SET failed_attempts = ?, locked_until = IF(?, DATE_ADD(NOW(), INTERVAL 5 MINUTE), NULL) WHERE id = ?")
                        ->execute([$fails >= 5 ? 0 : $fails, $fails >= 5 ? 1 : 0, $admin['id']]);
                }
                $error = 'Wrong username or password.';
            }
        }
    }
} catch (Exception $e) {
    $error = 'Cannot reach the database. Start MySQL in XAMPP, then reload this page.';
}

$siteTitle = ($setup ? 'Create admin account' : 'Login') . ' | Orbit International College';
include 'includes/site_top.php';
?>
<main class="login-page">
    <div class="login-box">
        <h1><?php echo $setup ? 'Create the admin account' : 'Login'; ?></h1>
        <p class="login-note">
            <?php if ($setup && $isLocal): ?>
                This site has no admin yet. Choose a username and password for managing experiments, quizzes and downloads.
            <?php elseif ($setup): ?>
                This site has no admin yet. Open this page on the computer that runs the site to create one.
            <?php else: ?>
                For teachers who manage experiments, quizzes and downloads. Students can use every lab without an account.
            <?php endif; ?>
        </p>

        <?php if ($error): ?><div class="login-error" role="alert"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>

        <?php if ($ready && (!$setup || $isLocal)): ?>
        <form method="post" action="<?php echo BASE; ?>/login.php">
            <input type="hidden" name="csrf" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="next" value="<?php echo htmlspecialchars($next); ?>">
            <label for="username">Username</label>
            <input class="form-control" id="username" name="username" maxlength="60" autocomplete="username" value="<?php echo htmlspecialchars($username); ?>" required autofocus>
            <label for="password">Password</label>
            <input class="form-control" id="password" name="password" type="password" autocomplete="<?php echo $setup ? 'new-password' : 'current-password'; ?>" <?php echo $setup ? 'minlength="8"' : ''; ?> required>
            <?php if ($setup): ?>
            <label for="confirm">Repeat password</label>
            <input class="form-control" id="confirm" name="confirm" type="password" autocomplete="new-password" minlength="8" required>
            <?php endif; ?>
            <button type="submit" class="site-btn w-100"><?php echo $setup ? 'Create account' : 'Login'; ?></button>
        </form>
        <?php endif; ?>
        <a class="login-back" href="<?php echo BASE; ?>/home.php">Go to the labs without logging in</a>
    </div>
</main>
<?php include 'includes/site_bottom.php'; ?>
