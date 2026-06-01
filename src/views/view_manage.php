<?php
if (!isset($kotaQuery)) {
    $kotaQuery = mysqli_query($conn, "SELECT DISTINCT a.lokasi FROM tamu t LEFT JOIN acara a ON t.id_acara = a.id_acara WHERE a.lokasi IS NOT NULL ORDER BY a.lokasi ASC");
}
?>
<div class="page-content">

    <?php if (isset($_SESSION['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show mb-4">
        <i class="bi bi-check-circle me-2"></i><?= $_SESSION['msg']; unset($_SESSION['msg']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">

        <!-- Kolom kiri: Tambah + Import/Export -->
        <div class="col-lg-4">

            <!-- Form Tambah Tamu -->
            <div class="admin-card mb-4">
                <div class="admin-card-header">
                    <h5><i class="bi bi-person-plus" style="color:var(--primary)"></i> Tambah Tamu</h5>
                </div>
                <div class="admin-card-body">
                    <form action="controll.php" method="post">
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="Nama" class="form-control" placeholder="Nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lokasi Acara</label>
                            <input type="text" name="Lokasi" class="form-control" placeholder="Kota" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="Email" class="form-control" placeholder="email@contoh.com" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label">Jenis Tiket</label>
                            <select name="Role" class="form-select" required>
                                <option value="Reguler">Reguler</option>
                                <option value="VIP">VIP</option>
                            </select>
                        </div>
                        <button type="submit" name="action" value="add" class="btn-primary-custom w-100" style="justify-content:center">
                            <i class="bi bi-plus-lg"></i> Tambah Tamu
                        </button>
                    </form>
                </div>
            </div>

            <!-- Import / Export -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="bi bi-arrow-left-right" style="color:var(--primary)"></i> Import / Export</h5>
                </div>
                <div class="admin-card-body">
                    <!-- Import -->
                    <p class="form-label mb-2">Import Data</p>
                    <form action="controll.php" method="post" enctype="multipart/form-data" class="mb-4">
                        <small class="text-muted d-block mb-2">Format: .xlsx, .xls, .csv</small>
                        <div class="d-flex gap-2">
                            <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" class="form-control" style="font-size:.8rem" required>
                            <button type="submit" name="action" value="import_excel" class="btn-primary-custom" style="white-space:nowrap">
                                <i class="bi bi-upload"></i>
                            </button>
                        </div>
                    </form>

                    <!-- Export -->
                    <p class="form-label mb-2">Export PDF</p>
                    <form action="controll.php" method="post">
                        <small class="text-muted d-block mb-2">Filter berdasarkan kota/lokasi</small>
                        <select name="filter_kota" class="form-select mb-3">
                            <option value="semua">-- Semua Kota --</option>
                            <?php mysqli_data_seek($kotaQuery, 0); while ($kota = mysqli_fetch_assoc($kotaQuery)): ?>
                            <option value="<?= htmlspecialchars($kota['lokasi'] ?? '-') ?>">
                                <?= htmlspecialchars($kota['lokasi'] ?? '-') ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" name="action" value="export_pdf" class="btn-outline-custom w-100" style="justify-content:center">
                            <i class="bi bi-file-earmark-pdf"></i> Export PDF
                        </button>
                    </form>
                </div>
            </div>

        </div>

        <!-- Kolom kanan: Tabel Data Tamu -->
        <div class="col-lg-8">

            <!-- Stat ringkas -->
            <div class="row g-3 mb-4">
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:#dcfce7">✅</div>
                        <div>
                            <div class="stat-num"><?= $totalHadir ?? 0 ?></div>
                            <div class="stat-label">Hadir</div>
                        </div>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card">
                        <div class="stat-icon" style="background:#fee2e2">⏳</div>
                        <div>
                            <div class="stat-num"><?= $totalTidakHadir ?? 0 ?></div>
                            <div class="stat-label">Belum Hadir</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tabel -->
            <div class="admin-card">
                <div class="admin-card-header">
                    <h5><i class="bi bi-table" style="color:var(--primary)"></i> Semua Tamu</h5>
                </div>
                <div style="overflow-x:auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID Tamu</th>
                                <th>Nama</th>
                                <th>Acara / Lokasi</th>
                                <th>Email</th>
                                <th>Tiket</th>
                                <th>Status</th>
                                <th>QR</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (isset($result) && mysqli_num_rows($result) > 0):
                            mysqli_data_seek($result, 0);
                            while ($row = mysqli_fetch_assoc($result)): ?>
                            <tr>
                                <td style="font-family:monospace;font-size:.75rem;color:#94a3b8">
                                    <?= htmlspecialchars($row['id_tamu']) ?>
                                </td>
                                <td style="font-weight:600"><?= htmlspecialchars($row['nama']) ?></td>
                                <td style="font-size:.8rem"><?= htmlspecialchars($row['nama_acara'] ?? $row['lokasi'] ?? '-') ?></td>
                                <td style="font-family:monospace;font-size:.75rem;color:#64748b">
                                    <?= htmlspecialchars(encryptCaesar($row['email'], 3)) ?>
                                </td>
                                <td>
                                    <?= $row['role'] === 'VIP'
                                        ? '<span class="badge-vip">⭐ VIP</span>'
                                        : '<span class="badge-reg">Reguler</span>' ?>
                                </td>
                                <td>
                                    <?= $row['kehadiran'] === 'Hadir'
                                        ? '<span class="badge-hadir">✓ Hadir</span>'
                                        : '<span class="badge-tidak">✗ Belum</span>' ?>
                                </td>
                                <td style="text-align:center">
                                    <?php if (!empty($row['id_tamu']) && class_exists('\Endroid\QrCode\QrCode')): ?>
                                        <?php try {
                                            $qr = new \Endroid\QrCode\QrCode($row['id_tamu']);
                                            $w  = new \Endroid\QrCode\Writer\PngWriter();
                                            $r  = $w->write($qr);
                                        ?>
                                        <img src="<?= $r->getDataUri() ?>" width="48" height="48" style="border-radius:6px"><br>
                                        <a href="download_qr.php?id=<?= urlencode($row['id_tamu']) ?>"
                                           class="btn-icon btn-icon-edit mt-1" title="Download QR">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <?php } catch(Exception $e) { echo '<small class="text-danger">Error</small>'; } ?>
                                    <?php else: ?><span style="color:#cbd5e1;font-size:.75rem">-</span><?php endif; ?>
                                </td>
                                <td style="text-align:center;white-space:nowrap">
                                    <button class="btn-icon btn-icon-edit"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editModal<?= $row['id'] ?>"
                                            title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form action="controll.php" method="post" class="d-inline"
                                          onsubmit="return confirm('Hapus data ini?')">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <button type="submit" name="action" value="delete"
                                                class="btn-icon btn-icon-del" title="Hapus">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit -->
                            <div class="modal fade" id="editModal<?= $row['id'] ?>" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content" style="border-radius:16px;border:none">
                                        <form action="controll.php" method="post">
                                            <div class="modal-header" style="border-bottom:1px solid #f1f5f9;padding:20px 24px">
                                                <h5 class="modal-title fw-bold" style="font-size:.95rem">
                                                    Edit: <?= htmlspecialchars($row['nama']) ?>
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body" style="padding:24px">
                                                <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                                <div class="mb-3">
                                                    <label class="form-label">Nama</label>
                                                    <input type="text" name="Nama" class="form-control"
                                                           value="<?= htmlspecialchars($row['nama']) ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Lokasi Acara</label>
                                                    <input type="text" name="Lokasi" class="form-control"
                                                           value="<?= htmlspecialchars($row['nama_acara'] ?? $row['lokasi'] ?? '') ?>" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">Email</label>
                                                    <input type="email" name="Email" class="form-control"
                                                           value="<?= htmlspecialchars($row['email']) ?>" required>
                                                </div>
                                                <div class="mb-1">
                                                    <label class="form-label">Jenis Tiket</label>
                                                    <select name="Role" class="form-select">
                                                        <option value="Reguler" <?= $row['role'] === 'Reguler' ? 'selected' : '' ?>>Reguler</option>
                                                        <option value="VIP"     <?= $row['role'] === 'VIP'     ? 'selected' : '' ?>>VIP</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="border-top:1px solid #f1f5f9;padding:16px 24px;gap:8px">
                                                <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" name="action" value="update" class="btn-primary-custom">
                                                    <i class="bi bi-save"></i> Simpan
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" style="text-align:center;padding:48px;color:#94a3b8">
                                    <i class="bi bi-inbox" style="font-size:2rem;display:block;margin-bottom:8px;opacity:.4"></i>
                                    Belum ada data tamu.
                                </td>
                            </tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
