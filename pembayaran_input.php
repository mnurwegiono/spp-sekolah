<?php
$pageTitle = 'Input Pembayaran SPP';
require_once 'header.php';
require_once 'sidebar.php';

// Auth checks
requireRole(['admin', 'bendahara']);

$success_msg = '';
$error_msg = '';

// Get active academic year
$activeTA = getActiveAcademicYear($pdo);

// Handle new payment input
if (isset($_POST['submit_pembayaran'])) {
    $siswa_id = intval($_POST['siswa_id'] ?? 0);
    $bulan = trim($_POST['bulan'] ?? '');
    $jumlah_bayar = floatval($_POST['jumlah_bayar'] ?? 0);
    $tanggal_bayar = $_POST['tanggal_bayar'] ?? date('Y-m-d');
    $catatan = trim($_POST['catatan'] ?? '');
    $bendahara_id = $_SESSION['user_id'];

    if ($siswa_id > 0 && !empty($bulan) && $jumlah_bayar > 0 && $activeTA) {
        // Check if student already paid for this academic year and month
        $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM pembayaran WHERE siswa_id = ? AND tahun_ajaran_id = ? AND bulan = ?");
        $checkStmt->execute([$siswa_id, $activeTA['id'], $bulan]);
        $exists = $checkStmt->fetchColumn() > 0;

        if ($exists) {
            $error_msg = "Siswa ini sudah melunasi SPP untuk bulan $bulan pada Tahun Ajaran " . htmlspecialchars($activeTA['tahun_ajaran']) . "!";
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO pembayaran (siswa_id, tahun_ajaran_id, bulan, jumlah_bayar, tanggal_bayar, status_pembayaran, bendahara_id, catatan) VALUES (?, ?, ?, ?, ?, 'lunas', ?, ?)");
                $stmt->execute([$siswa_id, $activeTA['id'], $bulan, $jumlah_bayar, $tanggal_bayar, $bendahara_id, $catatan]);
                $success_msg = "Pembayaran SPP berhasil dicatat!";
            } catch (\PDOException $e) {
                $error_msg = "Gagal mencatat pembayaran: " . $e->getMessage();
            }
        }
    } else {
        $error_msg = "Pastikan semua input data terisi dengan benar!";
    }
}

// Fetch active students for selection
$students = $pdo->query("SELECT s.id, s.nis, s.nama_siswa, k.nama_kelas 
                         FROM siswa s 
                         JOIN kelas k ON s.kelas_id = k.id 
                         WHERE s.status = 'aktif' 
                         ORDER BY s.nama_siswa ASC")->fetchAll();

$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Catat Transaksi SPP</h5>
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

        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                <div class="card p-4">
                    <div class="border-bottom pb-3 mb-4 text-center text-lg-start">
                        <h4 class="fw-bold text-primary-navy mb-1">Penerimaan Pembayaran SPP</h4>
                        <p class="text-muted small mb-0">Catat pembayaran uang sekolah bulanan siswa.</p>
                    </div>

                    <?php if (!$activeTA): ?>
                        <div class="alert alert-warning">
                            Belum ada Tahun Ajaran aktif! Harap aktifkan Tahun Ajaran di Pengaturan terlebih dahulu.
                        </div>
                    <?php else: ?>
                        <form action="" method="POST" class="row g-3">
                            <div class="col-12">
                                <label for="siswa_id" class="form-label small fw-bold">Pilih Siswa</label>
                                <select name="siswa_id" id="siswa_id" class="form-select" required>
                                    <option value="">-- Pilih Siswa --</option>
                                    <?php foreach ($students as $std): ?>
                                        <option value="<?= $std['id'] ?>" data-nominal="<?= $activeTA['nominal_spp'] ?>">
                                            <?= htmlspecialchars($std['nama_siswa']) ?> (<?= htmlspecialchars($std['nis']) ?>) - <?= htmlspecialchars($std['nama_kelas']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="tahun_ajaran" class="form-label small fw-bold">Tahun Ajaran Aktif</label>
                                <input type="text" id="tahun_ajaran" class="form-control" value="<?= htmlspecialchars($activeTA['tahun_ajaran']) ?>" disabled>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="bulan" class="form-label small fw-bold">Untuk Pembayaran Bulan</label>
                                <select name="bulan" id="bulan" class="form-select" required>
                                    <option value="">-- Pilih Bulan --</option>
                                    <?php foreach ($months as $m): ?>
                                        <option value="<?= $m ?>"><?= $m ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="jumlah_bayar" class="form-label small fw-bold">Nominal Pembayaran</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" name="jumlah_bayar" id="jumlah_bayar" class="form-control" value="<?= intval($activeTA['nominal_spp']) ?>" required>
                                </div>
                            </div>

                            <div class="col-12 col-md-6">
                                <label for="tanggal_bayar" class="form-label small fw-bold">Tanggal Pembayaran</label>
                                <input type="date" name="tanggal_bayar" id="tanggal_bayar" class="form-control" value="<?= date('Y-m-d') ?>" required>
                            </div>

                            <div class="col-12">
                                <label for="catatan" class="form-label small fw-bold">Catatan / Keterangan Tambahan</label>
                                <textarea name="catatan" id="catatan" rows="3" class="form-control" placeholder="Isi catatan pembayaran jika diperlukan..."></textarea>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" name="submit_pembayaran" class="btn btn-success w-100 py-3 fw-bold d-flex align-items-center justify-content-center gap-2">
                                    <span class="material-symbols-outlined">payments</span>
                                    Catat & Selesaikan Pembayaran
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once 'footer.php';
?>
