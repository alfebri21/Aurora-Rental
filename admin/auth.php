<?php
session_start();
require_once __DIR__ . '/../config/database.php';
if (empty($_SESSION['admin_id'])) { header('Location: login.php'); exit; }
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rupiah($value) { return 'Rp' . number_format((int)$value, 0, ',', '.'); }
