<?php
// evooting/includes/header.php
if (!isset($page_title)) { $page_title = 'eVo(o)ting'; }
$user = current_user();
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($page_title) ?> • eVoting</title>
  <link rel="icon" href="<?= base_url('/assets/img/favicon.svg') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= base_url('/assets/css/styles.css') ?>">
</head>
<body>
<header class="topbar">
  <div class="container nav">
    <div class="brand">
      <img src="<?= base_url('/assets/img/logo.svg') ?>" alt="logo" class="logo">
      <span class="brand-name">e<b>vooting</b></span>
    </div>
    <nav class="menu">
      <?php if ($user): ?>
        <a href="<?= base_url('/index.php') ?>" class="link">Beranda</a>
        <?php if ($user['role'] === 'admin'): ?>
          <a href="<?= base_url('/admin/dashboard.php') ?>" class="link">Dashboard</a>
          <a href="<?= base_url('/admin/candidates.php') ?>" class="link">Kandidat</a>
          <a href="<?= base_url('/admin/voters.php') ?>" class="link">Pemilih</a>
          <a href="<?= base_url('/admin/results.php') ?>" class="link">Hasil</a>
        <?php else: ?>
          <a href="<?= base_url('/voter/vote.php') ?>" class="link">Pilih</a>
        <?php endif; ?>
      <?php endif; ?>
    </nav>
    <div class="user">
      <?php if ($user): ?>
        <span class="user-name">👤 <?= e($user['name']) ?> <small class="badge"><?= e(strtoupper($user['role'])) ?></small></span>
        <a class="btn-out" href="<?= base_url('/auth/logout.php') ?>">Keluar</a>
      <?php else: ?>
        <a class="btn" href="<?= base_url('/index.php#login') ?>">Masuk</a>
      <?php endif; ?>
    </div>
  </div>
</header>
<main class="container page">
  <?php if ($msg = flash('success')): ?>
    <div class="alert success"><?= e($msg) ?></div>
  <?php endif; ?>
  <?php if ($msg = flash('error')): ?>
    <div class="alert error"><?= e($msg) ?></div>
  <?php endif; ?>
