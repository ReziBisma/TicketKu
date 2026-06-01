<div class="page-content">

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#dcfce7">✅</div>
                <div>
                    <div class="stat-num"><?= $total_hadir ?></div>
                    <div class="stat-label">Tamu Hadir</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#fee2e2">❌</div>
                <div>
                    <div class="stat-num"><?= $total_tidak ?></div>
                    <div class="stat-label">Belum Hadir</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#ede9fe">⭐</div>
                <div>
                    <div class="stat-num"><?= $total_vip ?></div>
                    <div class="stat-label">Tiket VIP</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-icon" style="background:#f1f5f9">🎟️</div>
                <div>
                    <div class="stat-num"><?= $total_reg ?></div>
                    <div class="stat-label">Tiket Reguler</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Tamu -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h5><i class="bi bi-table" style="color:var(--primary)"></i> Daftar Tamu
                <span style="font-size:.75rem;font-weight:500;color:#94a3b8;margin-left:6px"><?= $total_data ?> data</span>
            </h5>
            <a href="export_import.php" class="btn-outline-custom" style="font-size:.78rem;padding:6px 14px">
                <i class="bi bi-box-arrow-up-right"></i> Kelola Data
            </a>
        </div>
        <div style="overflow-x:auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>Acara</th>
                        <th>Email</th>
                        <th>Tiket</th>
                        <th>Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <div style="font-weight:600;color:#1e293b"><?= htmlspecialchars($row['nama']) ?></div>
                            </td>
                            <td><?= htmlspecialchars($row['nama_acara'] ?? $row['lokasi'] ?? '-') ?></td>
                            <td style="font-family:monospace;font-size:.78rem;color:#64748b">
                                <?= htmlspecialchars(encryptCaesar($row['email'], 3)) ?>
                            </td>
                            <td>
                                <?php if ($row['role'] === 'VIP'): ?>
                                    <span class="badge-vip">⭐ VIP</span>
                                <?php else: ?>
                                    <span class="badge-reg">Reguler</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($row['kehadiran'] === 'Hadir'): ?>
                                    <span class="badge-hadir">✓ Hadir</span>
                                <?php else: ?>
                                    <span class="badge-tidak">✗ Belum</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align:center;padding:40px;color:#94a3b8">
                                <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4"></i>
                                Belum ada data tamu.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Pagination -->
    <?php if ($total_pages > 1): ?>
    <nav class="mt-4">
        <ul class="pagination justify-content-center flex-wrap">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page - 1 ?>"><i class="bi bi-chevron-left"></i></a>
            </li>
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= $page == $i ? 'active' : '' ?>">
                <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
            </li>
            <?php endfor; ?>
            <li class="page-item <?= $page >= $total_pages ? 'disabled' : '' ?>">
                <a class="page-link" href="?page=<?= $page + 1 ?>"><i class="bi bi-chevron-right"></i></a>
            </li>
        </ul>
    </nav>
    <?php endif; ?>

</div>
