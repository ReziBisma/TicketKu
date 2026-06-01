<?php
// Header/topbar dinamis — dipakai di semua halaman admin
$page_titles = [
    'dashboard_admin.php' => ['Dashboard',    'Ringkasan data kehadiran & tiket'],
    'export_import.php'   => ['Data Tamu',    'Kelola, import, dan export data tamu'],
    'scan.php'            => ['Scan Tiket',   'Verifikasi kehadiran via QR Code'],
    'kelola_acara.php'    => ['Kelola Acara', 'Tambah dan atur data acara'],
];
$current = basename($_SERVER['PHP_SELF']);
$title   = $page_titles[$current][0] ?? 'Admin';
$sub     = $page_titles[$current][1] ?? '';
?>
<div class="topbar">
    <div class="topbar-title">
        <i class="bi bi-grid-1x2 me-1" style="color:#a5b4fc"></i>
        <span style="color:#94a3b8;font-weight:500;font-size:.85rem">Admin</span>
        <span class="breadcrumb-sep">/</span>
        <span><?= $title ?></span>
    </div>
    <div class="topbar-right">
        <?php if ($sub): ?>
        <span class="topbar-badge"><?= $sub ?></span>
        <?php endif; ?>
        <span style="font-size:.8rem;color:#94a3b8">
            <?= date('d M Y') ?>
        </span>
    </div>
</div>
