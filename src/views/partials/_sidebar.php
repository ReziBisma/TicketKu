<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current_page = basename($_SERVER['PHP_SELF']);
$isAdmin = isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true;
$adminNama = $_SESSION['admin_nama'] ?? 'Admin';
$adminInitial = strtoupper(substr($adminNama, 0, 1));
?>
<div class="sidebar-fixed">

    <!-- Brand -->
    <div class="sidebar-brand">
        <a href="dashboard_admin.php" class="brand-logo">
            <i class="bi bi-ticket-perforated-fill" style="color:#a5b4fc"></i>
            Tiket<span>Ku</span>
        </a>
        <small>Admin Panel</small>
    </div>

    <!-- Admin Info -->
    <div class="sidebar-admin-info">
        <div class="sidebar-admin-avatar"><?= $adminInitial ?></div>
        <div style="min-width:0">
            <div class="sidebar-admin-name"><?= htmlspecialchars($adminNama) ?></div>
            <div class="sidebar-admin-role">Administrator</div>
        </div>
    </div>

    <!-- Menu -->
    <div class="sidebar-menu">
        <div class="sidebar-section-label">Menu Utama</div>
        <a href="dashboard_admin.php"
           class="nav-link <?= $current_page === 'dashboard_admin.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="admin/kelola_acara.php"
           class="nav-link <?= $current_page === 'kelola_acara.php' ? 'active' : '' ?>">
            <i class="bi bi-calendar-plus"></i> Kelola Acara
        </a>
        <a href="export_import.php"
           class="nav-link <?= $current_page === 'export_import.php' ? 'active' : '' ?>">
            <i class="bi bi-people"></i> Data Tamu
        </a>
        <a href="scan.php"
           class="nav-link <?= $current_page === 'scan.php' ? 'active' : '' ?>">
            <i class="bi bi-qr-code-scan"></i> Scan Tiket
        </a>

        <div class="sidebar-section-label mt-3">Lainnya</div>
        <a href="index.php" class="nav-link">
            <i class="bi bi-house"></i> Lihat Landing
        </a>
    </div>

    <!-- Footer -->
    <div class="sidebar-footer">
        <a href="logout.php" class="btn-logout">
            <i class="bi bi-box-arrow-right"></i> Keluar
        </a>
    </div>
</div>
