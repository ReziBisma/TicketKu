<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current_page = basename($_SERVER['PHP_SELF']);
$isAdmin = isset($_SESSION['admin_login']) && $_SESSION['admin_login'] === true;
$isLogin = $isAdmin;
?>
<div class="sidebar-fixed d-flex flex-column justify-content-between">
    <div>
        <div class="bg-primary text-light text-center py-4">
            <h4 class="fw-bold px-3 mb-1">
                <a class="navbar-brand text-light text-decoration-none" href="index.php">
                    <i class="bi bi-ticket-perforated-fill me-1"></i>TiketKu
                </a>
            </h4>
            <small class="text-white-50">Admin Panel</small>
        </div>
        <div class="p-3">
            <ul class="nav nav-pills flex-column gap-1">
                <li>
                    <a href="index.php" class="nav-link <?= ($current_page == 'index.php') ? 'active' : '' ?>">
                        <i class="bi bi-house-door me-2"></i>Dashboard
                    </a>
                </li>
                <?php if ($isAdmin): ?>
                <li>
                    <a href="admin/kelola_acara.php" class="nav-link <?= ($current_page == 'kelola_acara.php') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-plus me-2"></i>Kelola Acara
                    </a>
                </li>
                <li>
                    <a href="export_import.php" class="nav-link <?= ($current_page == 'export_import.php') ? 'active' : '' ?>">
                        <i class="bi bi-people me-2"></i>Data Tamu
                    </a>
                </li>
                <li>
                    <a href="scan.php" class="nav-link <?= ($current_page == 'scan.php') ? 'active' : '' ?>">
                        <i class="bi bi-qr-code-scan me-2"></i>Scan Tiket
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <div class="p-3 border-top">
        <?php if (!$isLogin): ?>
            <a href="login.php" class="btn btn-outline-primary w-100 mb-2">
                <i class="bi bi-shield-lock me-1"></i>Login Admin
            </a>
            <a href="login_user.php" class="btn btn-outline-success w-100">
                <i class="bi bi-person me-1"></i>Login Pengguna
            </a>
        <?php else: ?>
            <small class="text-muted d-block mb-2">Login sebagai<br>
                <strong><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></strong>
            </small>
            <a href="logout.php" class="btn btn-danger w-100 btn-sm">
                <i class="bi bi-box-arrow-right me-1"></i>Logout
            </a>
        <?php endif; ?>
    </div>
</div>
