<?php
session_start(); require_once __DIR__ . '/../config/database.php';
if (!empty($_SESSION['admin_id'])) { header('Location: index.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $stmt=$pdo->prepare('SELECT * FROM admins WHERE username=? LIMIT 1'); $stmt->execute([trim($_POST['username']??'')]); $admin=$stmt->fetch();
  if ($admin && password_verify($_POST['password']??'', $admin['password_hash'])) { session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_username']=$admin['username']; header('Location: index.php'); exit; }
  $error='Username atau password salah.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin - Aurora Rental</title><link rel="stylesheet" href="assets/admin.css"></head><body class="login-page"><form class="login-card" method="post"><div class="brand-mark big">A</div><p class="eyebrow">AURORA RENTAL</p><h1>Admin Portal</h1><p class="muted">Masuk untuk mengelola armada mobil.</p><?php if($error): ?><div class="alert error"><?= htmlspecialchars($error) ?></div><?php endif; ?><label>Username<input name="username" required autocomplete="username"></label><label>Password<input type="password" name="password" required autocomplete="current-password"></label><button class="btn primary full">Masuk Dashboard</button><p class="hint">Akun awal setelah impor database: admin / password</p></form></body></html>