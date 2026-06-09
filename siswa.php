<?php
$pageTitle = 'Manajemen Siswa';
require_once 'header.php';
require_once 'sidebar.php';

// Authorization check (Only admin & bendahara can manage students)
requireRole(['admin', 'bendahara']);

$role = $_SESSION['role'];
$success_msg = '';
$error_msg = '';

// Handle Add Student
if (isset($_POST['add_siswa'])) {
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_siswa'] ?? '');
    $kelas_id = intval($_POST['kelas_id'] ?? 0);
    $wali = trim($_POST['nama_wali'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if (!empty($nis) && !empty($nama) && $kelas_id > 0 && !empty($wali)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO siswa (nis, nama_siswa, kelas_id, nama_wali, status) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nis, $nama, $kelas_id, $wali, $status]);
            $success_msg = "Siswa berhasil ditambahkan!";
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                $error_msg = "NIS '$nis' sudah terdaftar!";
            } else {
                $error_msg = "Gagal menambah siswa: " . $e->getMessage();
            }
        }
    } else {
        $error_msg = "Semua field input wajib diisi!";
    }
}

// Handle Edit Student
if (isset($_POST['edit_siswa'])) {
    $id = intval($_POST['id'] ?? 0);
    $nis = trim($_POST['nis'] ?? '');
    $nama = trim($_POST['nama_siswa'] ?? '');
    $kelas_id = intval($_POST['kelas_id'] ?? 0);
    $wali = trim($_POST['nama_wali'] ?? '');
    $status = $_POST['status'] ?? 'aktif';

    if ($id > 0 && !empty($nis) && !empty($nama) && $kelas_id > 0 && !empty($wali)) {
        try {
            $stmt = $pdo->prepare("UPDATE siswa SET nis = ?, nama_siswa = ?, kelas_id = ?, nama_wali = ?, status = ? WHERE id = ?");
            $stmt->execute([$nis, $nama, $kelas_id, $wali, $status, $id]);
            $success_msg = "Siswa berhasil diupdate!";
        } catch (\PDOException $e) {
            $error_msg = "Gagal memperbarui data siswa: " . $e->getMessage();
        }
    } else {
        $error_msg = "Field input tidak valid!";
    }
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM siswa WHERE id = ?");
            $stmt->execute([$id]);
            $success_msg = "Siswa berhasil dihapus!";
        } catch (\PDOException $e) {
            $error_msg = "Gagal menghapus siswa: " . $e->getMessage();
        }
    }
}

// Search and Filter variables
$search = $_GET['search'] ?? '';
$filter_kelas = $_GET['kelas'] ?? '';
$filter_status = $_GET['status'] ?? '';

// Build query
$query = "SELECT s.*, k.nama_kelas FROM siswa s JOIN kelas k ON s.kelas_id = k.id WHERE 1=1";
$params = [];

if (!empty($search)) {
    $query .= " AND (s.nis LIKE ? OR s.nama_siswa LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if (!empty($filter_kelas)) {
    $query .= " AND s.kelas_id = ?";
    $params[] = $filter_kelas;
}

if (!empty($filter_status)) {
    $query .= " AND s.status = ?";
    $params[] = $filter_status;
}

$query .= " ORDER BY s.id DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

// Fetch all classes for selects
$classes = $pdo->query("SELECT * FROM kelas ORDER BY nama_kelas ASC")->fetchAll();
?>

<!-- Content Area -->
<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Manajemen Siswa</h5>
        </div>
        <div class="d-flex align-items-center gap-3">
            <span class="small fw-bold text-primary-navy"><?= htmlspecialchars($_SESSION['nama_lengkap']) ?></span>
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

        <!-- Action & Summary -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold text-primary-navy mb-1">Daftar Siswa</h4>
                <p class="text-muted small mb-0">Manajemen data murid PAUD Mandiri secara dinamis.</p>
            </div>
            <button class="btn btn-primary fw-bold d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addSiswaModal">
                <span class="material-symbols-outlined">person_add</span>
                Tambah Siswa
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="card p-3 mb-4">
            <form action="" method="GET" class="row g-3">
                <div class="col-12 col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><span class="material-symbols-outlined text-muted fs-5">search</span></span>
                        <input type="text" name="search" class="form-control" placeholder="Cari NIS atau Nama..." value="<?= htmlspecialchars($search) ?>">
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-md-3">
                    <select name="kelas" class="form-select">
                        <option value="">Semua Kelas</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $filter_kelas == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['nama_kelas']) ?></option>
                        <?php endfont; ?>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-12 col-sm-6 col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Status</option>
                        <option value="aktif" <?= $filter_status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
                        <option value="nonaktif" <?= $filter_status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
                    </select>
                </div>
                <div class="col-12 col-md-2 d-grid">
                    <button type="submit" class="btn btn-secondary-teal text-white fw-bold">Filter</button>
                </div>
            </form>
        </div>

        <!-- Student Table -->
        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3" style="width: 60px;">No</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Wali Murid</th>
                            <th>Status</th>
                            <th class="text-end px-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($students) > 0): ?>
                            <?php $no = 1; foreach ($students as $s): ?>
                                <tr>
                                    <td class="px-3 text-muted small"><?= $no++ ?></td>
                                    <td class="fw-semibold text-primary-navy font-mono"><?= htmlspecialchars($s['nis']) ?></td>
                                    <td class="fw-bold"><?= htmlspecialchars($s['nama_siswa']) ?></td>
                                    <td><?= htmlspecialchars($s['nama_kelas']) ?></td>
                                    <td class="text-muted"><?= htmlspecialchars($s['nama_wali']) ?></td>
                                    <td>
                                        <?php if ($s['status'] === 'aktif'): ?>
                                            <span class="badge bg-success-subtle text-success border border-success-subtle badge-pill fs-8">AKTIF</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle badge-pill fs-8">NONAKTIF</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-end px-3">
                                        <button class="btn btn-sm btn-outline-secondary btn-edit me-1" 
                                                data-id="<?= $s['id'] ?>"
                                                data-nis="<?= htmlspecialchars($s['nis']) ?>"
                                                data-nama="<?= htmlspecialchars($s['nama_siswa']) ?>"
                                                data-kelas="<?= $s['kelas_id'] ?>"
                                                data-wali="<?= htmlspecialchars($s['nama_wali']) ?>"
                                                data-status="<?= $s['status'] ?>">
                                            Edit
                                        </button>
                                        <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Yakin ingin menghapus siswa ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Data siswa tidak ditemukan.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Add Siswa -->
<div class="modal fade" id="addSiswaModal" tabindex="-1" aria-labelledby="addSiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addSiswaModalLabel">Tambah Siswa Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="add_nis" class="form-label small fw-bold">NIS</label>
                    <input type="text" name="nis" id="add_nis" class="form-control" placeholder="Contoh: 20230006" required>
                </div>
                <div class="mb-3">
                    <label for="add_nama" class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_siswa" id="add_nama" class="form-control" placeholder="Nama siswa..." required>
                </div>
                <div class="mb-3">
                    <label for="add_kelas" class="form-label small fw-bold">Kelas</label>
                    <select name="kelas_id" id="add_kelas" class="form-select" required>
                        <option value="">Pilih Kelas</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="add_wali" class="form-label small fw-bold">Nama Wali Murid</label>
                    <input type="text" name="nama_wali" id="add_wali" class="form-control" placeholder="Nama bapak/ibu wali..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Status Keaktifan</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_aktif" value="aktif" checked>
                            <label class="form-check-label" for="status_aktif">Aktif</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="status_nonaktif" value="nonaktif">
                            <label class="form-check-label" for="status_nonaktif">Nonaktif</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="add_siswa" class="btn btn-primary">Simpan Siswa</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Siswa -->
<div class="modal fade" id="editSiswaModal" tabindex="-1" aria-labelledby="editSiswaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editSiswaModalLabel">Edit Data Siswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_nis" class="form-label small fw-bold">NIS</label>
                    <input type="text" name="nis" id="edit_nis" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="edit_nama" class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_siswa" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="edit_kelas" class="form-label small fw-bold">Kelas</label>
                    <select name="kelas_id" id="edit_kelas" class="form-select" required>
                        <option value="">Pilih Kelas</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nama_kelas']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="edit_wali" class="form-label small fw-bold">Nama Wali Murid</label>
                    <input type="text" name="nama_wali" id="edit_wali" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Status Keaktifan</label>
                    <div class="d-flex gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="edit_status_aktif" value="aktif">
                            <label class="form-check-label" for="edit_status_aktif">Aktif</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="status" id="edit_status_nonaktif" value="nonaktif">
                            <label class="form-check-label" for="edit_status_nonaktif">Nonaktif</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit_siswa" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.btn-edit');
    const editModal = new bootstrap.Modal(document.getElementById('editSiswaModal'));
    
    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_nis').value = this.dataset.nis;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_kelas').value = this.dataset.kelas;
            document.getElementById('edit_wali').value = this.dataset.wali;
            
            if (this.dataset.status === 'aktif') {
                document.getElementById('edit_status_aktif').checked = true;
            } else {
                document.getElementById('edit_status_nonaktif').checked = true;
            }
            
            editModal.show();
        });
    });
});
</script>

<?php
require_once 'footer.php';
?>
