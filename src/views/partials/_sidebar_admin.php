<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
$adminNama = $_SESSION['admin_nama'] ?? 'Admin';
$adminInitial = strtoupper(substr($adminNama, 0, 1));
?>
<div class="sidebar-fixed">

    <div class="sidebar-brand">
        <a href="../dashboard_admin.php" class="brand-logo">
            <i class="bi bi-ticket-perforated-fill" style="color:#a5b4fc"></i>
            Tiket<span>Ku</span>
        </a>
        <small>Admin Panel</small>
    </div>

    <div class="sidebar-admin-info">
        <div class="sidebar-admin-avatar"><?= $adminInitial ?></div>
        <div style="min-width:0">
            <div class="sidebar-admin-name"><?= htmlspecialchars($adminNama) ?></div>
            <div class="sidebar-admin-role">Administrator</div>
        </div>
    </div>

    <div class="sidebar-menu">
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="../dashboard_admin.php"
           class="nav-link <?= $current === 'dashboard_admin.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="kelola_acara.php"
           class="nav-link <?= $current === 'kelola_acara.php' ? 'active' : '' ?>">
            <i class="bi bi-calendar-plus"></i> Kelola Acara
        </a>
        <a href="../export_import.php"
           class="nav-link <?= $current === 'export_import.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Data Tamu
        </a>
        <a href="../scan.php"
           class="nav-link <?= $current === 'scan.php' ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i> Scan Tiket
        </a>

        <div class="sidebar-section-label mt-3">Lainnya</div>
        <a href="../index.php" class="nav-link">
            <i class="bi bi-house"></i> Lihat Landing
        </a>
    </div>

    <div class="sidebar-footer">
        <a href="../logout.php" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>
