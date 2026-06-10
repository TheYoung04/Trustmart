<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header("Location: index.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT trust_score, is_verified FROM users WHERE id = ?");
$stmt->execute([$seller_id]);
$seller = $stmt->fetch();

$stmt = $pdo->prepare("SELECT SUM(total_price) as total_sales FROM transactions WHERE seller_id = ? AND status = 'Completed'");
$stmt->execute([$seller_id]);
$sales = $stmt->fetch()['total_sales'] ?? 0;

$stmt = $pdo->prepare("SELECT COUNT(*) as cnt FROM transactions WHERE seller_id = ? AND status = 'Pending'");
$stmt->execute([$seller_id]);
$pending = $stmt->fetch()['cnt'];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Papan Pemuka Penjual - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="seller_dashboard.php">TrustMart Seller</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="seller_products.php">Produk Saya</a></li>
                    <li class="nav-item"><a class="nav-link" href="seller_orders.php">Pesanan</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Log Keluar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h4>Ringkasan Kedai</h4>
        <div class="row mt-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white p-3 mb-3">
                    <h5>Skor Kepercayaan</h5>
                    <h2><?= $seller['trust_score'] ?>%</h2>
                    <small><?= $seller['is_verified'] ? 'Disahkan PTU ✓' : 'Belum Disahkan' ?></small>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white p-3 mb-3">
                    <h5>Jumlah Jualan</h5>
                    <h2>RM <?= number_format($sales, 2) ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-dark p-3 mb-3">
                    <h5>Pesanan Baru (Pending)</h5>
                    <h2><?= $pending ?></h2>
                </div>
            </div>
        </div>
    </div>
</body>
</html>