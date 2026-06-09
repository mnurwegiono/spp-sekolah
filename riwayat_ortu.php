<?php
$pageTitle = 'Riwayat Pembayaran Anak';
require_once 'header.php';
require_once 'sidebar.php';

// Auth check (Allows parents, admins, and bendahara)
requireRole(['admin', 'bendahara', 'orang_tua']);

$role = $_SESSION['role'];
$user_id = $_SESSION['user_id'];

// Get children
if ($role === 'orang_tua') {
    $stmt = $pdo->prepare("SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id WHERE s.ortu_user_id = ?");
    $stmt->execute([$user_id]);
    $children = $stmt->fetchAll();
} else {
    // Admins/Bendahara can view history of all active students
    $stmt = $pdo->query("SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id WHERE s.status = 'aktif'");
    $children = $stmt->fetchAll();
}

// Select active child ID
$selected_siswa_id = intval($_GET['siswa_id'] ?? ($children[0]['id'] ?? 0));

// Fetch active child information
$child_info = null;
foreach ($children as $child) {
    if ($child['id'] == $selected_siswa_id) {
        $child_info = $child;
        break;
    }
}

// Fetch active academic year
$activeTA = getActiveAcademicYear($pdo);
$ta_id = $activeTA ? $activeTA['id'] : 0;

// Fetch payments for selected child
$payments = [];
if ($selected_siswa_id > 0) {
    $stmt = $pdo->prepare("SELECT p.*, ta.tahun_ajaran, u.nama_lengkap as nama_bendahara 
                           FROM pembayaran p 
                           JOIN tahun_ajaran ta ON p.tahun_ajaran_id = ta.id 
                           LEFT JOIN pengguna u ON p.bendahara_id = u.id 
                           WHERE p.siswa_id = ? 
                           ORDER BY p.tanggal_bayar DESC");
    $stmt->execute([$selected_siswa_id]);
    $payments = $stmt->fetchAll();
}
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Riwayat Pembayaran SPP</h5>
        </div>
    </header>

    <main class="flex-grow-1 p-4">
        <div class="row g-4">
            <!-- Left: Select Student -->
            <div class="col-12 col-md-4">
                <div class="card p-3">
                    <h6 class="fw-bold text-primary-navy mb-3">Pilih Siswa / Anak</h6>
                    <ul class="list-group">
                        <?php foreach ($children as $c): ?>
                            <a href="?siswa_id=<?= $c['id'] ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center <?= $c['id'] == $selected_siswa_id ? 'active bg-primary-navy border-primary-navy' : '' ?>">
                                <div>
                                    <div class="fw-bold fs-7"><?= htmlspecialchars($c['nama_siswa']) ?></div>
                                    <small class="fs-8 <?= $c['id'] == $selected_siswa_id ? 'text-white-50' : 'text-muted' ?>">NIS: <?= htmlspecialchars($c['nis']) ?></small>
                                </div>
                                <span class="badge bg-secondary-teal text-white rounded-pill fs-9"><?= htmlspecialchars($c['nama_kelas']) ?></span>
                            </a>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>

            <!-- Right: Payment Logs -->
            <div class="col-12 col-md-8">
                <?php if ($child_info): ?>
                    <div class="card p-3 mb-4 bg-primary-navy text-white">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-white text-primary-navy rounded-circle d-flex align-items-center justify-content-center fw-bold fs-4" style="width: 52px; height: 52px;">
                                <?= strtoupper(substr($child_info['nama_siswa'], 0, 1)) ?>
                            </div>
                            <div>
                                <h5 class="mb-0 fw-bold"><?= htmlspecialchars($child_info['nama_siswa']) ?></h5>
                                <small class="text-white-50">NIS: <?= htmlspecialchars($child_info['nis']) ?> | Kelas: <?= htmlspecialchars($child_info['nama_kelas']) ?></small>
                            </div>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header bg-white py-3">
                            <h6 class="mb-0 fw-bold text-primary-navy">Histori Setoran SPP</h6>
                        </div>
                        <div class="table-responsive">
                            <table class="table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th class="px-3">Tanggal Bayar</th>
                                        <th>Bulan Dibayar</th>
                                        <th>Tahun Ajaran</th>
                                        <th>Jumlah Bayar</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (count($payments) > 0): ?>
                                        <?php foreach ($payments as $pay): ?>
                                            <tr>
                                                <td class="px-3"><?= date('d-m-Y', strtotime($pay['tanggal_bayar'])) ?></td>
                                                <td class="fw-bold"><?= htmlspecialchars($pay['bulan']) ?></td>
                                                <td><?= htmlspecialchars($pay['tahun_ajaran']) ?></td>
                                                <td class="fw-bold text-success"><?= formatRupiah($pay['jumlah_bayar']) ?></td>
                                                <td>
                                                    <span class="badge bg-success badge-pill fs-8">LUNAS</span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-muted">Belum ada catatan transaksi pembayaran untuk siswa ini.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">
                        Silakan pilih siswa terlebih dahulu.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<?php
require_once 'footer.php';
?>
