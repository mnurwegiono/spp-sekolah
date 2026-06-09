<?php
$current_page = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
$user_name = $_SESSION['nama_lengkap'] ?? 'Pengguna';
?>
<!-- Sidebar -->
<nav id="sidebar">
    <div class="sidebar-header">
        <h4 class="mb-0 fw-bold text-white">PAUD Mandiri</h4>
        <small class="text-white-50">Sistem SPP</small>
    </div>
    
    <ul class="sidebar-menu">
        <!-- Dashboard is visible to all roles -->
        <li class="<?= $current_page == 'dashboard.php' ? 'active' : '' ?>">
            <a href="dashboard.php">
                <span class="material-symbols-outlined">dashboard</span>
                <span>Dashboard</span>
            </a>
        </li>
        
        <?php if ($role === 'admin'): ?>
            <!-- Admin Navigation -->
            <li class="<?= $current_page == 'siswa.php' ? 'active' : '' ?>">
                <a href="siswa.php">
                    <span class="material-symbols-outlined">group</span>
                    <span>Siswa</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pengguna.php' ? 'active' : '' ?>">
                <a href="pengguna.php">
                    <span class="material-symbols-outlined">person</span>
                    <span>Pengguna</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pembayaran_input.php' ? 'active' : '' ?>">
                <a href="pembayaran_input.php">
                    <span class="material-symbols-outlined">payments</span>
                    <span>Input Pembayaran</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pembayaran_log.php' ? 'active' : '' ?>">
                <a href="pembayaran_log.php">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span>Log Transaksi</span>
                </a>
            </li>
            <li class="<?= $current_page == 'laporan_tunggakan.php' ? 'active' : '' ?>">
                <a href="laporan_tunggakan.php">
                    <span class="material-symbols-outlined">money_off</span>
                    <span>Tunggakan</span>
                </a>
            </li>
            <li class="<?= $current_page == 'laporan_keuangan.php' ? 'active' : '' ?>">
                <a href="laporan_keuangan.php">
                    <span class="material-symbols-outlined">assessment</span>
                    <span>Lap. Keuangan</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pengaturan.php' ? 'active' : '' ?>">
                <a href="pengaturan.php">
                    <span class="material-symbols-outlined">settings</span>
                    <span>Pengaturan</span>
                </a>
            </li>
            
        <?php elseif ($role === 'bendahara'): ?>
            <!-- Bendahara Navigation -->
            <li class="<?= $current_page == 'siswa.php' ? 'active' : '' ?>">
                <a href="siswa.php">
                    <span class="material-symbols-outlined">group</span>
                    <span>Data Siswa</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pembayaran_input.php' ? 'active' : '' ?>">
                <a href="pembayaran_input.php">
                    <span class="material-symbols-outlined">payments</span>
                    <span>Input Pembayaran</span>
                </a>
            </li>
            <li class="<?= $current_page == 'pembayaran_log.php' ? 'active' : '' ?>">
                <a href="pembayaran_log.php">
                    <span class="material-symbols-outlined">receipt_long</span>
                    <span>Log Transaksi</span>
                </a>
            </li>
            <li class="<?= $current_page == 'laporan_tunggakan.php' ? 'active' : '' ?>">
                <a href="laporan_tunggakan.php">
                    <span class="material-symbols-outlined">money_off</span>
                    <span>Tunggakan</span>
                </a>
            </li>
            <li class="<?= $current_page == 'laporan_keuangan.php' ? 'active' : '' ?>">
                <a href="laporan_keuangan.php">
                    <span class="material-symbols-outlined">assessment</span>
                    <span>Lap. Keuangan</span>
                </a>
            </li>
            
        <?php elseif ($role === 'orang_tua'): ?>
            <!-- Orang Tua Navigation -->
            <li class="<?= $current_page == 'riwayat_ortu.php' ? 'active' : '' ?>">
                <a href="riwayat_ortu.php">
                    <span class="material-symbols-outlined">history</span>
                    <span>Riwayat SPP</span>
                </a>
            </li>
        <?php endif; ?>
        
        <li class="mt-4 border-top border-secondary-subtle">
            <a href="logout.php" class="text-danger">
                <span class="material-symbols-outlined text-danger">logout</span>
                <span>Logout</span>
            </a>
        </li>
    </ul>
    
    <!-- User Info Profile footer inside sidebar -->
    <div class="position-absolute bottom-0 w-100 p-3 bg-dark bg-opacity-25 border-top border-secondary border-opacity-10 flex items-center">
        <div class="d-flex align-items-center gap-2">
            <div class="bg-secondary-teal text-white rounded-circle d-flex align-items-center justify-center font-bold" style="width: 36px; height: 36px; line-height: 36px; text-align: center;">
                <?= strtoupper(substr($user_name, 0, 2)) ?>
            </div>
            <div class="overflow-hidden" style="max-width: 150px;">
                <p class="mb-0 text-white text-truncate font-label-bold fs-7"><?= htmlspecialchars($user_name) ?></p>
                <small class="text-white-50 text-capitalize fs-8"><?= str_replace('_', ' ', $role) ?></small>
            </div>
        </div>
    </div>
</nav>
