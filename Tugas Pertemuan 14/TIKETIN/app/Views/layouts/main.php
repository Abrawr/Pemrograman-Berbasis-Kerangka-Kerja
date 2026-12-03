<?php
$user = current_user();
$uri  = service('uri')->getPath();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'TIKETIN') ?></title>
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/tiketin.css') ?>">
</head>
<body>
<header class="tkt-no-print">
    <nav class="navbar navbar-expand-lg navbar-dark tkt-navbar py-2">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= site_url('/') ?>">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path d="M3 9a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V9z"/>
                    <path d="M13 7v10"/>
                </svg>
                <span>TIKETIN</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#tktNav" aria-controls="tktNav" aria-expanded="false" aria-label="Buka navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="tktNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link <?= $uri === '' || $uri === '/' ? 'active fw-semibold' : '' ?>" href="<?= site_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= str_starts_with($uri, 'events') ? 'active fw-semibold' : '' ?>" href="<?= site_url('events') ?>">Jelajah Event</a>
                    </li>
                    <?php if ($user): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= str_starts_with($uri, 'my-orders') || str_starts_with($uri, 'tickets') ? 'active fw-semibold' : '' ?>" href="<?= site_url('my-orders') ?>">Tiket Saya</a>
                        </li>
                        <?php if (is_role(['admin', 'organizer', 'officer'])): ?>
                            <li class="nav-item">
                                <a class="nav-link <?= str_starts_with($uri, 'panel') && $uri !== 'panel/checkin' ? 'active fw-semibold' : '' ?>" href="<?= site_url('panel') ?>">Panel</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $uri === 'panel/checkin' ? 'active fw-semibold' : '' ?>" href="<?= site_url('panel/checkin') ?>">Check-In Gate</a>
                            </li>
                        <?php endif; ?>
                    <?php endif; ?>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2">
                    <?php if ($user): ?>
                        <span class="badge bg-secondary-subtle text-dark px-2 py-2">
                            <?= esc($user['name']) ?> &middot; <?= esc(strtoupper($user['role'])) ?>
                        </span>
                        <form action="<?= site_url('logout') ?>" method="post" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-outline-light btn-sm">Keluar</button>
                        </form>
                    <?php else: ?>
                        <a href="<?= site_url('login') ?>" class="btn btn-outline-light btn-sm">Masuk</a>
                        <a href="<?= site_url('register') ?>" class="btn btn-primary btn-sm">Daftar</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="py-4">
    <div class="container">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show tkt-no-print" role="alert">
                <?= esc((string) session()->getFlashdata('success')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show tkt-no-print" role="alert">
                <?= esc((string) session()->getFlashdata('error')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        <?php endif; ?>
        <?php if (is_array(session()->getFlashdata('errors'))): ?>
            <div class="alert alert-danger tkt-no-print" role="alert">
                <ul class="mb-0 ps-3">
                    <?php foreach (session()->getFlashdata('errors') as $err): ?>
                        <li><?= esc((string) $err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </div>
</main>

<footer class="tkt-footer py-3 mt-auto tkt-no-print">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2 small">
        <span><strong>TIKETIN</strong> &mdash; Sistem Pemesanan &amp; Check-In Event CodeIgniter 4</span>
        <span>Abrar Maulana (5025241125) &middot; PBKK Kelas C</span>
    </div>
</footer>

<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
