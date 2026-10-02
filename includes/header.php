<?php
require_once __DIR__ . "/auth.php";
require_login();
$page = basename($_SERVER['PHP_SELF']);
$user_name = $_SESSION['user_name'] ?? 'Administrator';
$user_role = $_SESSION['role'] ?? 'admin';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= htmlspecialchars($page_title ?? "ResultFlow") ?> · ResultFlow</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app">
<aside class="sidebar">
  <a class="brand" href="dashboard.php">
    <span class="brand-logo">R</span>
    <span><b>ResultFlow</b><small>Academic Management</small></span>
  </a>
  <nav class="nav">
    <a class="<?= $page==='dashboard.php'?'active':'' ?>" href="dashboard.php">▦ <span>Dashboard</span></a>
    <a class="<?= in_array($page,['students.php','student_form.php','student_view.php'])?'active':'' ?>" href="students.php">◉ <span>Students</span></a>
    <a class="<?= in_array($page,['subjects.php','subject_form.php'])?'active':'' ?>" href="subjects.php">▤ <span>Subjects</span></a>
    <a class="<?= in_array($page,['results.php','result_form.php','result_view.php'])?'active':'' ?>" href="results.php">✓ <span>Results</span></a>
    <a class="<?= $page==='analytics.php'?'active':'' ?>" href="analytics.php">◒ <span>Analytics</span></a>
  </nav>
  <div class="sidebar-foot">
    <div class="user-mini">
      <div class="avatar"><?= strtoupper(substr($user_name,0,1)) ?></div>
      <div><b><?= htmlspecialchars($user_name) ?></b><small><?= htmlspecialchars(ucfirst($user_role)) ?></small></div>
    </div>
    <a class="logout" href="logout.php">↪ Sign out</a>
  </div>
</aside>
<main class="main">
<header class="mobile-bar">
  <a class="brand" href="dashboard.php"><span class="brand-logo">R</span><b>ResultFlow</b></a>
  <a class="icon-btn" href="logout.php">↪</a>
</header>
