<?php
$pageTitle = 'Laporan Keuangan';
require_once 'header.php';
require_once 'sidebar.php';

// Auth checks
requireRole(['admin', 'bendahara']);

// Get active academic year
$activeTA = getActiveAcademicYear($pdo);
$ta_id = $activeTA ? $activeTA['id'] : 0;
$nominal_spp = $activeTA ? $activeTA['nominal_spp'] : 0;

// Total Collected SPP
$stmt = $pdo->prepare("SELECT SUM(jumlah_bayar) FROM pembayaran WHERE tahun_ajaran_id = ?");
$stmt->execute([$ta_id]);
$totalDiterima = $stmt->fetchColumn() ?: 0;

// Total active students
$stmt = $pdo->query("SELECT COUNT(*) FROM siswa WHERE status = 'aktif'");
$totalSiswa = $stmt->fetchColumn();

// Expected total SPP target for active academic year (Januari - Desember = 12 months)
// Target = 12 * active students * nominal spp
$targetTahunan = 12 * $totalSiswa * $nominal_spp;

// Collection rate percentage
$collectionRate = $targetTahunan > 0 ? round(($totalDiterima / $targetTahunan) * 100, 1) : 0;

// Payments group by class
$stmt = $pdo->prepare("SELECT k.nama_kelas, SUM(p.jumlah_bayar) as total_kelas 
                       FROM pembayaran p 
                       JOIN siswa s ON p.siswa_id = s.id 
                       JOIN kelas k ON s.kelas_id = k.id 
                       WHERE p.tahun_ajaran_id = ? 
                       GROUP BY k.id");
$stmt->execute([$ta_id]);
$paymentsByClass = $stmt->fetchAll();

// Payments group by month
$stmt = $pdo->prepare("SELECT p.bulan, SUM(p.jumlah_bayar) as total_bulan 
                       FROM pembayaran p 
                       WHERE p.tahun_ajaran_id = ? 
                       GROUP BY p.bulan");
$stmt->execute([$ta_id]);
$paymentsByMonth = $stmt->fetchAll();
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Laporan Ringkasan Keuangan</h5>
        </div>
    </header>

    <main class="flex-grow-1 p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold text-primary-navy mb-1">Ikhtisar Laporan Keuangan SPP</h4>
                <p class="text-muted small mb-0">Analisis dana masuk dan pencapaian target SPP sekolah.</p>
            </div>
        </div>

        <!-- KPI Financial Summary Cards -->
        <div class="row g-4 mb-4">
            <div class="col-12 col-md-4">
                <div class="card p-3 text-center">
                    <small class="text-muted text-uppercase fw-bold fs-8">Total Dana Diterima (T.A. <?= htmlspecialchars($activeTA['tahun_ajaran'] ?? '-') ?>)</small>
                    <h3 class="fw-bold text-success mt-2 mb-0"><?= formatRupiah($totalDiterima) ?></h3>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card p-3 text-center">
                    <small class="text-muted text-uppercase fw-bold fs-8">Target Dana Tahunan</small>
                    <h3 class="fw-bold text-primary-navy mt-2 mb-0"><?= formatRupiah($targetTahunan) ?></h3>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card p-3 text-center">
                    <small class="text-muted text-uppercase fw-bold fs-8">Tingkat Kolektibilitas</small>
                    <h3 class="fw-bold text-primary-navy mt-2 mb-0"><?= $collectionRate ?>%</h3>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Table Class break down -->
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-primary-navy">Distribusi Pemasukan Per Kelas</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-3">Nama Kelas</th>
                                    <th class="text-end px-3">Total SPP Diterima</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($paymentsByClass) > 0): ?>
                                    <?php foreach ($paymentsByClass as $pbc): ?>
                                        <tr>
                                            <td class="px-3 fw-semibold"><?= htmlspecialchars($pbc['nama_kelas']) ?></td>
                                            <td class="text-end px-3 fw-bold text-success"><?= formatRupiah($pbc['total_kelas']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">Belum ada transaksi per kelas.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Table Monthly break down -->
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header bg-white py-3">
                        <h6 class="mb-0 fw-bold text-primary-navy">Laporan Akumulasi Bulanan</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="px-3">Bulan</th>
                                    <th class="text-end px-3">Total SPP Diterima</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (count($paymentsByMonth) > 0): ?>
                                    <?php foreach ($paymentsByMonth as $pbm): ?>
                                        <tr>
                                            <td class="px-3 fw-semibold"><?= htmlspecialchars($pbm['bulan']) ?></td>
                                            <td class="text-end px-3 fw-bold text-success"><?= formatRupiah($pbm['total_bulan']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="2" class="text-center py-4 text-muted">Belum ada transaksi bulanan.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
require_once 'footer.php';
?>
