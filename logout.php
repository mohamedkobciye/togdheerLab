<?php
// C:\xampp\htdocs\togdheerLab\logout.php
require_once 'includes/auth.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_ok()) {
    $_SESSION = [];
    session_destroy();
    setcookie('dugsilab', '', ['expires' => 1, 'path' => BASE . '/', 'httponly' => true, 'samesite' => 'Strict']);
}
header('Location: ' . BASE . '/index.php');
