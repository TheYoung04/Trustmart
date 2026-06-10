<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE role = 'seller'");
$total_sellers = $stmt->fetch()['cnt'];

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users WHERE role = 'seller' AND is_verified = FALSE");
$pending_verifications = $stmt->fetch()['cnt'];

$stmt = $pdo->query("SELECT COUNT(*) as cnt FROM complaints WHERE status = 'Open' OR status = 'Under Review'");
$active_complaints = $stmt->fetch()['cnt'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papan Pemuka Admin - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="d-flex">
        <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
            <h4 class="text-warning fw-bold mb-4">TrustMart Admin</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2"><a class="nav-link text-white" href="admin_dashboard.php">Papan Pemuka</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="admin_verification.php">Pengesahan Penjual</a></li>
                <li class="nav-item mb-2"><a class="nav-link text-white" href="admin_complaints.php">Urus Aduan</a></li>
                <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php">Log Keluar</a></li>
            </ul>
        </div>
        <div class="p-4 flex-grow-1">
            <h3>Papan Pemuka Analitik</h3>
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="card bg-info text-white p-3">
                        <h5>Jumlah Penjual</h5>
                        <h2><?= $total_sellers ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-warning text-dark p-3">
                        <h5>Menunggu Pengesahan</h5>
                        <h2><?= $pending_verifications ?></h2>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-danger text-white p-3">
                        <h5>Aduan Aktif</h5>
                        <h2><?= $active_complaints ?></h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>