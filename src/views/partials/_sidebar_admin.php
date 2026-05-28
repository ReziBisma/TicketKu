<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$current = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar-fixed d-flex flex-column justify-content-between" style="width:200px">
    <div>
        <div class="bg-primary text-center py-4">
            <h5 class="text-white fw-bold mb-0 px-2">
                <i class="bi bi-shield-fill-check me-1"></i>Admin Panel
            </h5>
        </div>
        <div class="p-3">
            <ul class="nav nav-pills flex-column gap-1">
                <li>
                    <a href="../index.php" class="nav-link <?= in_array($current, ['index.php']) ? 'active' : '' ?>">
                        <i class="bi bi-house-door me-2"></i>Dashboard
                    </a>
                </li>
                <li>
                    <a href="kelola_acara.php" class="nav-link <?= ($current === 'kelola_acara.php') ? 'active' : '' ?>">
                        <i class="bi bi-calendar-plus me-2"></i>Kelola Acara
                    </a>
                </li>
                <li>
                    <a href="../export_import.php" class="nav-link <?= ($current === 'export_import.php') ? 'active' : '' ?>">
                        <i class="bi bi-people me-2"></i>Data Tamu
                    </a>
                </li>
                <li>
                    <a href="../scan.php" class="nav-link <?= ($current === 'scan.php') ? 'active' : '' ?>">
                        <i class="bi bi-qr-code-scan me-2"></i>Scan Tiket
                    </a>
                </li>
            </ul>
        </div>
    </div>
    <div class="p-3 border-top">
        <small class="text-muted d-block mb-2">
            Login sebagai<br><strong><?= htmlspecialchars($_SESSION['admin_nama'] ?? 'Admin') ?></strong>
        </small>
        <a href="../logout.php" class="btn btn-danger btn-sm w-100">
            <i class="bi bi-box-arrow-right me-1"></i>Logout
        </a>
    </div>
</div>
