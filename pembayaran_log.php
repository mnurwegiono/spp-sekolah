<?php
$pageTitle = 'Log Transaksi Pembayaran';
require_once 'header.php';
require_once 'sidebar.php';

// Auth checks
requireRole(['admin', 'bendahara']);

// Search & Filter parameters
$search = $_GET['search'] ?? '';
$filter_bulan = $_GET['bulan'] ?? '';

// Build Query
$query = "SELECT p.*, s.nama_siswa, s.nis, k.nama_kelas, ta.tahun_ajaran, u.nama_lengkap as nama_bendahara 
          FROM pembayaran p 
          JOIN siswa s ON p.siswa_id = s.id 
          JOIN kelas k ON s.kelas_id = k.id 
          JOIN tahun_ajaran ta ON p.tahun_ajaran_id = ta.id 
          LEFT JOIN pengguna u ON p.bendahara_id = u.id 
          WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (s.nama_siswa LIKE ? OR s.nis LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filter_bulan)) {
    $query .= " AND p.bulan = ?";
    $params[] = $filter_bulan;
}

$query .= " ORDER BY p.tanggal_bayar DESC, p.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$payments = $stmt->fetchAll();

$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Log Transaksi Pembayaran</h5>
        </div>
    </header>

    <main class="flex-grow-1 p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold text-primary-navy mb-1">Riwayat Penerimaan SPP</h4>
                <p class="text-muted small mb-0 font-label-md">Daftar lengkap seluruh pembayaran SPP siswa yang masuk.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card p-3 mb-4">
            <form action="" method="GET" class="row g-3">
                <div class="col-12 col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><span class="material-symbols-outlined text-muted fs-5">search</span></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama Siswa..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-12 col-sm-8 col-md-4">
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        <?php foreach ($months as $m): ?>
                            <option value="<?= $m ?>" <?= $filter_bulan === $m ? 'selected' : '' ?>><?= $m ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-4 col-md-2 d-grid">
                    <button type="submit" class="btn btn-secondary-teal text-white fw-bold">Filter</button>
                </div>
            </form>
        </div>

        <!-- Log Table Card -->
        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3" style="width: 60px;">No</th>
                            <th>Tanggal Bayar</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Bulan SPP</th>
                            <th>Jumlah</th>
                            <th>Penerima (Bendahara)</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($payments) > 0): ?>
                            <?php $no = 1; foreach ($payments as $pay): ?>
                                <tr>
                                    <td class="px-3 text-muted small"><?= $no++ ?></td>
                                    <td><?= date('d-m-Y', strtotime($pay['tanggal_bayar'])) ?></td>
                                    <td>
                                        <div class="fw-bold text-primary-navy"><?= htmlspecialchars($pay['nama_siswa']) ?></div>
                                        <small class="text-muted font-mono fs-8">NIS: <?= htmlspecialchars($pay['nis']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($pay['nama_kelas']) ?></td>
                                    <td>
                                        <span class="badge bg-secondary-subtle text-dark border border-secondary-subtle rounded-pill">
                                            <?= htmlspecialchars($pay['bulan']) ?> (T.A. <?= htmlspecialchars($pay['tahun_ajaran']) ?>)
                                        </span>
                                    </td>
                                    <td class="fw-bold text-success"><?= formatRupiah($pay['jumlah_bayar']) ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($pay['nama_bendahara'] ?? 'Sistem') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada catatan transaksi pembayaran.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<?php
require_once 'footer.php';
?>
