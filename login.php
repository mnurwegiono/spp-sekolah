<?php
require_once 'config.php';

// If already logged in, redirect to dashboard
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($username) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT * FROM pengguna WHERE username = ? LIMIT 1");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        // Check password
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['role'] = $user['role'];

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau Password salah!';
        }
    } else {
        $error = 'Silakan isi semua bidang!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem SPP PAUD Mandiri</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-navy: #13293d;
            --secondary-teal: #006b58;
            --bg-neutral: #f8fafb;
        }
        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-neutral);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            background-image: radial-gradient(var(--primary-navy) 0.5px, transparent 0.5px), radial-gradient(var(--primary-navy) 0.5px, var(--bg-neutral) 0.5px);
            background-size: 20px 20px;
            background-position: 0 0, 10px 10px;
            opacity: 0.95;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid #E2E8F0;
            border-radius: 1rem;
            padding: 2.5rem;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        }
        .logo-circle {
            width: 64px;
            height: 64px;
            background-color: var(--primary-navy);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            color: white;
        }
        .form-control:focus {
            border-color: var(--secondary-teal);
            box-shadow: 0 0 0 0.25rem rgba(0, 107, 88, 0.15);
        }
        .btn-primary {
            background-color: var(--primary-navy);
            border-color: var(--primary-navy);
        }
        .btn-primary:hover {
            background-color: #0b1824;
            border-color: #0b1824;
        }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <div class="logo-circle">
            <span class="material-symbols-outlined fs-1">school</span>
        </div>
        <h3 class="fw-bold text-primary-navy">PAUD Mandiri</h3>
        <p class="text-muted small">Sistem Informasi Pembayaran SPP</p>
    </div>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger" role="alert">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form action="" method="POST">
        <div class="mb-3">
            <label for="username" class="form-label font-label-bold text-uppercase text-muted fs-8 tracking-wider">Username</label>
            <div class="input-group">
                <span class="input-group-text bg-white"><span class="material-symbols-outlined text-muted">person</span></span>
                <input type="text" class="form-control bg-light" id="username" name="username" placeholder="Masukkan username anda" required>
            </div>
        </div>
        
        <div class="mb-4">
            <div class="d-flex justify-content-between mb-1">
                <label for="password" class="form-label font-label-bold text-uppercase text-muted fs-8 tracking-wider mb-0">Password</label>
                <a href="#" class="text-secondary-teal text-decoration-none small">Lupa Password?</a>
            </div>
            <div class="input-group">
                <span class="input-group-text bg-white"><span class="material-symbols-outlined text-muted">lock</span></span>
                <input type="password" class="form-control bg-light" id="password" name="password" placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary w-100 py-3 fw-bold">LOGIN KE DASHBOARD</button>
    </form>

    <div class="text-center mt-4 border-top pt-3">
        <small class="text-muted">Kesulitan login? Hubungi <a href="#" class="text-primary-navy fw-semibold text-decoration-none">Admin Sekolah</a></small>
    </div>
</div>

</body>
</html>
