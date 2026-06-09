<?php
$pageTitle = 'Manajemen Pengguna';
require_once 'header.php';
require_once 'sidebar.php';

// Only Admin can access User Management
requireRole('admin');

$success_msg = '';
$error_msg = '';

// Handle Add User
if (isset($_POST['add_user'])) {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $role = $_POST['role'] ?? 'orang_tua';

    if (!empty($username) && !empty($password) && !empty($nama)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO pengguna (username, password, nama_lengkap, role) VALUES (?, ?, ?, ?)");
            $stmt->execute([$username, $hashed_password, $nama, $role]);
            $success_msg = "Pengguna baru berhasil ditambahkan!";
        } catch (\PDOException $e) {
            if ($e->getCode() == 23000) {
                $error_msg = "Username '$username' sudah digunakan!";
            } else {
                $error_msg = "Gagal menambah pengguna: " . $e->getMessage();
            }
        }
    } else {
        $error_msg = "Harap isi semua input form!";
    }
}

// Handle Edit User
if (isset($_POST['edit_user'])) {
    $id = intval($_POST['id'] ?? 0);
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $nama = trim($_POST['nama_lengkap'] ?? '');
    $role = $_POST['role'] ?? 'orang_tua';

    if ($id > 0 && !empty($username) && !empty($nama)) {
        try {
            if (!empty($password)) {
                // update with new password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE pengguna SET username = ?, password = ?, nama_lengkap = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $hashed_password, $nama, $role, $id]);
            } else {
                // update without changing password
                $stmt = $pdo->prepare("UPDATE pengguna SET username = ?, nama_lengkap = ?, role = ? WHERE id = ?");
                $stmt->execute([$username, $nama, $role, $id]);
            }
            $success_msg = "Pengguna berhasil diperbarui!";
        } catch (\PDOException $e) {
            $error_msg = "Gagal memperbarui pengguna: " . $e->getMessage();
        }
    } else {
        $error_msg = "Field input tidak valid!";
    }
}

// Handle Delete User
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        // Prevent deleting current logged-in user
        if ($id == $_SESSION['user_id']) {
            $error_msg = "Anda tidak bisa menghapus akun Anda sendiri!";
        } else {
            try {
                $stmt = $pdo->prepare("DELETE FROM pengguna WHERE id = ?");
                $stmt->execute([$id]);
                $success_msg = "Pengguna berhasil dihapus!";
            } catch (\PDOException $e) {
                $error_msg = "Gagal menghapus pengguna: " . $e->getMessage();
            }
        }
    }
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM pengguna ORDER BY id DESC");
$users = $stmt->fetchAll();
?>

<!-- Content Area -->
<div id="content">
    <header class="d-flex justify-content-between align-items-center bg-white border-bottom px-4 py-3 sticky-top">
        <div class="d-flex align-items-center gap-3">
            <h5 class="mb-0 fw-bold text-primary-navy">Manajemen Pengguna</h5>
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

        <!-- Action Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h4 class="fw-bold text-primary-navy mb-1">Daftar Pengguna Sistem</h4>
                <p class="text-muted small mb-0">Kelola otorisasi akses pengguna SPP PAUD Mandiri.</p>
            </div>
            <button class="btn btn-primary fw-bold d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <span class="material-symbols-outlined">person_add</span>
                Tambah Pengguna
            </button>
        </div>

        <!-- User Table Card -->
        <div class="card overflow-hidden">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="px-3" style="width: 60px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Username</th>
                            <th>Level Akses</th>
                            <th>Tanggal Dibuat</th>
                            <th class="text-end px-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($users as $u): ?>
                            <tr>
                                <td class="px-3 text-muted small"><?= $no++ ?></td>
                                <td class="fw-bold text-primary-navy"><?= htmlspecialchars($u['nama_lengkap']) ?></td>
                                <td class="font-mono"><?= htmlspecialchars($u['username']) ?></td>
                                <td>
                                    <?php if ($u['role'] === 'admin'): ?>
                                        <span class="badge bg-primary badge-pill fs-8 text-uppercase">Admin</span>
                                    <?php elseif ($u['role'] === 'bendahara'): ?>
                                        <span class="badge bg-success badge-pill fs-8 text-uppercase">Bendahara</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary badge-pill fs-8 text-uppercase">Wali Murid</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-muted small"><?= htmlspecialchars($u['created_at']) ?></td>
                                <td class="text-end px-3">
                                    <button class="btn btn-sm btn-outline-secondary btn-edit me-1"
                                            data-id="<?= $u['id'] ?>"
                                            data-username="<?= htmlspecialchars($u['username']) ?>"
                                            data-nama="<?= htmlspecialchars($u['nama_lengkap']) ?>"
                                            data-role="<?= $u['role'] ?>">
                                        Edit
                                    </button>
                                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                                        <a href="?delete=<?= $u['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">Hapus</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<!-- Modal Add User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="addUserModalLabel">Tambah Pengguna Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="add_nama_lengkap" class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="add_nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="add_username" class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" id="add_username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="add_password" class="form-label small fw-bold">Password</label>
                    <input type="password" name="password" id="add_password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="add_role" class="form-label small fw-bold">Level Akses (Role)</label>
                    <select name="role" id="add_role" class="form-select" required>
                        <option value="admin">Admin</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="orang_tua">Orang Tua (Wali Murid)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="add_user" class="btn btn-primary">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit User -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form action="" method="POST" class="modal-content">
            <input type="hidden" name="id" id="edit_id">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="editUserModalLabel">Edit Data Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="edit_nama_lengkap" class="form-label small fw-bold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" id="edit_nama_lengkap" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="edit_username" class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="edit_password" class="form-label small fw-bold">Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diganti)</span></label>
                    <input type="password" name="password" id="edit_password" class="form-control">
                </div>
                <div class="mb-3">
                    <label for="edit_role" class="form-label small fw-bold">Level Akses (Role)</label>
                    <select name="role" id="edit_role" class="form-select" required>
                        <option value="admin">Admin</option>
                        <option value="bendahara">Bendahara</option>
                        <option value="orang_tua">Orang Tua (Wali Murid)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit_user" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const editButtons = document.querySelectorAll('.btn-edit');
    const editModal = new bootstrap.Modal(document.getElementById('editUserModal'));

    editButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('edit_id').value = this.dataset.id;
            document.getElementById('edit_username').value = this.dataset.username;
            document.getElementById('edit_nama_lengkap').value = this.dataset.nama;
            document.getElementById('edit_role').value = this.dataset.role;

            document.getElementById('edit_password').value = ''; // Reset password input
            editModal.show();
        });
    });
});
</script>

<?php
require_once 'footer.php';
?>
