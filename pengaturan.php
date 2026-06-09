<?php
$pageTitle = 'Pengaturan Tahun Ajaran';
require_once 'header.php';
require_once 'sidebar.php';

// Auth checks - Only admin can manage settings
requireRole('admin');

$success_msg = '';
$error_msg = '';

// Handle add new Academic Year
if (isset($_POST['add_ta'])) {
    $ta = trim($_POST['tahun_ajaran'] ?? '');
    $nominal = floatval($_POST['nominal_spp'] ?? 0);

    if (!empty($ta) && $nominal > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO tahun_ajaran (tahun_ajaran, nominal_spp, status) VALUES (?, ?, 'nonaktif')");
            $stmt->execute([$ta, $nominal]);
            $success_msg = "Tahun Ajaran baru berhasil ditambahkan!";
        } catch (\PDOException $e) {
            $error_msg = "Gagal menambah Tahun Ajaran: " . $e->getMessage();
        }
    } else {
        $error_msg = "Form input data Tahun Ajaran tidak valid!";
    }
}

// Handle Activation
if (isset($_GET['activate'])) {
    $id = intval($_GET['activate']);
    if ($id > 0) {
        try {
            $pdo->beginTransaction();
            // Deactivate all first
            $pdo->query("UPDATE tahun_ajaran SET status = 'nonaktif'");
            // Activate the selected one
            $stmt = $pdo->prepare("UPDATE tahun_ajaran SET status = 'aktif' WHERE id = ?");
            $stmt->execute([$id]);
            $pdo->commit();
            $success_msg = "Tahun Ajaran berhasil diaktifkan!";
        } catch (\PDOException $e) {
            $pdo->rollBack();
            $error_msg = "Gagal mengaktifkan Tahun Ajaran: " . $e->getMessage();
        }
    }
}

// Fetch all Academic Years
$stmt = $pdo->query("SELECT * FROM tahun_ajaran ORDER BY tahun_ajaran DESC");
$years = $stmt->fetchAll();
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Pengaturan Tahun Ajaran</h5>
        </div>
    </header>

    <main class="flex-grow-1 p-4">
        <!-- Messages -->
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($success_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($error_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Left: Config list -->
            <div class="col-12 col-lg-8">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-primary-navy">Data Tahun Ajaran & Tarif SPP</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-3">Tahun Ajaran</th>
                                    <th>Nominal Tarif SPP Bulanan</th>
                                    <th>Status</th>
                                    <th class="text-end px-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($years as $y): ?>
                                    <tr>
                                        <td class="px-3 fw-bold text-primary-navy"><?= htmlspecialchars($y['tahun_ajaran']) ?></td>
                                        <td class="fw-bold"><?= formatRupiah($y['nominal_spp']) ?></td>
                                        <td>
                                            <?php if ($y['status'] === 'aktif'): ?>
                                                <span class="badge bg-success badge-pill fs-8">AKTIF (SEKARANG)</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary badge-pill fs-8">NONAKTIF</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end px-3">
                                            <?php if ($y['status'] !== 'aktif'): ?>
                                                <a href="?activate=<?= $y['id'] ?>" class="btn btn-sm btn-success fw-bold">Aktifkan</a>
                                            <?php else: ?>
                                                <button class="btn btn-sm btn-outline-secondary" disabled>Aktif</button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Right: Add Form -->
            <div class="col-12 col-lg-4">
                <div class="card p-3">
                    <h6 class="fw-bold text-primary-navy mb-3">Tambah Tahun Ajaran</h6>
                    <form action="" method="POST">
                        <div class="mb-3">
                            <label for="tahun_ajaran" class="form-label small fw-bold">Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" id="tahun_ajaran" class="form-control" placeholder="Contoh: 2024/2025" required>
                        </div>
                        <div class="mb-3">
                            <label for="nominal_spp" class="form-label small fw-bold">Nominal SPP Bulanan</label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" name="nominal_spp" id="nominal_spp" class="form-control" placeholder="Contoh: 350000" required>
                            </div>
                        </div>
                        <button type="submit" name="add_ta" class="btn btn-primary w-100 fw-bold">Tambah Tahun Ajaran</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once 'footer.php';
?>
