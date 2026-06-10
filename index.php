<?php
session_start();
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role'] == 'buyer') header("Location: buyer_dashboard.php");
    elseif ($_SESSION['role'] == 'seller') header("Location: seller_dashboard.php");
    elseif ($_SESSION['role'] == 'admin') header("Location: admin_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log Masuk - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="bg-light auth-bg">
    <div class="container d-flex justify-content-center align-items-center vh-100">
        <div class="card shadow-lg p-4" style="width: 400px; border-radius: 10px;">
            <div class="text-center mb-4">
                <h2 class="fw-bold"><span class="text-dark">Trust</span><span class="text-warning">Mart</span></h2>
                <p class="text-muted small">EKSISTEM E-DAGANG KAMPUS UTHM</p>
            </div>
            
            <?php if (isset($_SESSION['error'])): ?>
                <div class="alert alert-danger p-2"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
            <?php endif; ?>

            <form action="auth.php" method="POST">
                <div class="mb-3">
                    <label class="form-label">E-mel Siswa / Staf</label>
                    <input type="email" name="email" class="form-control" placeholder="cth: da240088@siswa.uthm.edu.my" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Kata Laluan</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="remember">
                        <label class="form-check-label small" for="remember">Ingat Saya</label>
                    </div>
                    <a href="#" class="small text-decoration-none text-muted">Lupa Kata Laluan?</a>
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold">Log Masuk</button>
            </form>

            <div class="text-center mt-3 small">
                Belum mendaftar? <a href="#" class="text-decoration-none">Daftar Akaun Baru</a>
            </div>
        </div>
    </div>
</body>
</html>