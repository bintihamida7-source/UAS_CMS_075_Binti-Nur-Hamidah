<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Alumni</title>
    <link href="<?= base_url('assets/bootstrap.min.css?v=1') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/style.css?v=20261215') ?>" rel="stylesheet">
</head>
<body class="bg-light d-flex flex-column min-vh-100">
<?php
$controller = strtolower($this->router->fetch_class());
$method = strtolower($this->router->fetch_method());
$berandaAktif = ($controller === 'home' && $method === 'index');
$daftarAktif = ($controller === 'alumni');
$tentangAktif = ($controller === 'home' && $method === 'tentang');
$masukAktif = ($controller === 'auth' && $method === 'login');
$adminLogin = (bool)$this->session->userdata('admin');
$alumniId = (int)$this->session->userdata('alumni_id');
$namaAkun = $this->session->userdata('alumni_nama');
$inisial = 'A';
if ($adminLogin) { $inisial = 'A'; }
elseif ($namaAkun) {
    $namaBagian = preg_split('/\s+/', trim($namaAkun));
    $inisial = strtoupper(substr($namaBagian[0], 0, 1));
    if (isset($namaBagian[1])) $inisial .= strtoupper(substr($namaBagian[1], 0, 1));
}
?>
<nav class="navbar navbar-dark">
    <div class="container navbar-inner">
        <a class="navbar-brand fw-bold" href="<?= base_url() ?>">🎓 Data Alumni</a>
        <div class="navbar-menu d-flex flex-wrap align-items-center gap-2">
            <a class="nav-link <?= $berandaAktif ? 'active' : '' ?>" href="<?= base_url() ?>">Beranda</a>
            <a class="nav-link <?= $daftarAktif ? 'active' : '' ?>" href="<?= base_url('alumni') ?>">Daftar Alumni</a>
            <a class="nav-link <?= $tentangAktif ? 'active' : '' ?>" href="<?= base_url('home/tentang') ?>">Tentang</a>
            <?php if ($adminLogin): ?>
                <span class="account-label"><span class="account-avatar"><?= html_escape($inisial) ?></span><span>Admin</span></span>
                <a class="nav-link nav-logout" href="<?= base_url('auth/logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')">Keluar</a>
            <?php elseif ($alumniId): ?>
                <a class="account-label account-link <?= $daftarAktif && $method === 'detail' ? 'account-active' : '' ?>" href="<?= base_url('alumni/detail/'.$alumniId) ?>"><span class="account-avatar"><?= html_escape($inisial) ?></span><span>Profil Saya</span></a>
                <a class="nav-link nav-logout" href="<?= base_url('auth/logout') ?>" onclick="return confirm('Apakah Anda yakin ingin keluar dari akun?')">Keluar</a>
            <?php else: ?>
                <a class="nav-link <?= $masukAktif ? 'active' : '' ?>" href="<?= base_url('auth/login') ?>">Masuk</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
<main class="container my-4 flex-grow-1">
