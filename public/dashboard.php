<?php
declare(strict_types=1);
// ITCS333 A6 starter — protected dashboard. See README rubric.

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
session_start();

// TODO: if the user is not logged in, redirect (302) to login.php.
//       Otherwise greet the user (do NOT display the password).
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php', true, 302);
    exit;
}

$username = isset($_SESSION['username']) ? (string) $_SESSION['username'] : 'User';
?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><title>Dashboard</title></head>
<body>
  <h1>Dashboard</h1>
  <p>Welcome, <?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?>.</p>
  <p><a href="logout.php">Logout</a></p>
</body></html>
