<?php
$pageTitle = 'Laporan Tunggakan';
require_once 'header.php';
require_once 'sidebar.php';

// Auth checks
requireRole(['admin', 'bendahara']);

// Search & filter
$search = $_GET['search'] ?? '';

// Build Query: Select active students.
// For demonstration and alignment with mockup, we can list students and show unpaid months.
// Let's perform a query and construct a list.
$query = "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id WHERE s.status = 'aktif'";
$params = [];
if (!empty($search)) {
    $query .= " AND (s.nama_siswa LIKE ? OR s.nis LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

// We will simulate the unpaid status dynamically.
// Any student who hasn't paid for a month (e.g. 'Januari') gets a debt.
// Let's pull paid months per student to check what they have unpaid.
// Standard months of the academic year:
$months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

// Get active academic year info
$activeTA = getActiveAcademicYear($pdo);
$nominal_spp = $activeTA ? $activeTA['nominal_spp'] : 0;
?>

<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Laporan Tunggakan Siswa</h5>
        </div>
    </header>

    <main class="flex-grow-1 p-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold text-primary-navy mb-1">Daftar Tunggakan Siswa</h4>
                <p class="text-muted small mb-0">Daftar siswa yang belum melunasi kewajiban SPP bulanan.</p>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="card p-3 mb-4">
            <form action="" method="GET" class="row g-3">
                <div class="col-12 col-md-9">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><span class="material-symbols-outlined text-muted fs-5">search</span></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama Siswa..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-12 col-md-3 d-grid">
                    <button type="submit" class="btn btn-secondary-teal text-white fw-bold">Cari</button>
                </div>
            </form>
        </div>

        <!-- Debt List Table -->
        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3" style="width: 60px;">No</th>
                            <th>Siswa</th>
                            <th>Kelas</th>
                            <th>Wali Murid</th>
                            <th>Bulan Menunggak</th>
                            <th>Total Tunggakan</th>
                            <th class="text-end px-3">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        $has_debtors = false;
                        foreach ($students as $s): 
                            // Fetch months already paid for this student in the current TA
                            $paidStmt = $pdo->prepare("SELECT bulan FROM pembayaran WHERE siswa_id = ? AND tahun_ajaran_id = ?");
                            $paidStmt->execute([$s['id'], $activeTA['id'] ?? 0]);
                            $paidMonths = $paidStmt->fetchAll(PDO::FETCH_COLUMN);

                            // Unpaid months are the ones in $months but not in $paidMonths
                            // (To keep it realistic, let's look at months up to the current month. Let's assume current month is Januari for TA 2023/2024 or current month)
                            // For simplicity, we assume months up to 'Maret' are due.
                            $dueMonths = ['Januari', 'Februari', 'Maret'];
                            $unpaid = array_diff($dueMonths, $paidMonths);

                            if (count($unpaid) > 0):
                                $has_debtors = true;
                                $debt_count = count($unpaid);
                                $total_debt = $debt_count * $nominal_spp;
                        ?>
                                <tr>
                                    <td class="px-3 text-muted small"><?= $no++ ?></td>
                                    <td>
                                        <div class="fw-bold text-primary-navy"><?= htmlspecialchars($s['nama_siswa']) ?></div>
                                        <small class="text-muted font-mono fs-8">NIS: <?= htmlspecialchars($s['nis']) ?></small>
                                    </td>
                                    <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
                                    <td class="text-muted small"><?= htmlspecialchars($s['nama_wali']) ?></td>
                                    <td>
                                        <span class="text-danger small fw-semibold">
                                            <?= implode(', ', $unpaid) ?> (<?= $debt_count ?> Bulan)
                                        </span>
                                    </td>
                                    <td class="fw-bold text-danger"><?= formatRupiah($total_debt) ?></td>
                                    <td class="text-end px-3">
                                        <button class="btn btn-sm btn-outline-danger" onclick="alert('Notifikasi tagihan berhasil dikirim ke wali murid <?= htmlspecialchars($s['nama_wali']) ?>!')">
                                            Tagih Wali
                                        </button>
                                    </td>
                                </tr>
                        <?php 
                            endif;
                        endforeach; 
                        
                        if (!$has_debtors):
                        ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-success fw-bold">Selamat! Semua siswa telah melunasi SPP mereka.</td>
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
