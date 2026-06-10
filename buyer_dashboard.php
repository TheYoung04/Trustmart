<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}

$stmt = $pdo->query("SELECT p.*, u.name as seller_name, u.trust_score FROM products p JOIN users u ON p.seller_id = u.id");
$products = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="buyer_dashboard.php">TrustMart</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="buyer_dashboard.php">Katalog</a></li>
                    <li class="nav-item"><a class="nav-link" href="cart.php">Troli</a></li>
                    <li class="nav-item"><a class="nav-link" href="orders.php">Pesanan Saya</a></li>
                    <li class="nav-item"><a class="nav-link text-danger" href="logout.php">Log Keluar</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <h4>Semua Produk</h4>
        <div class="row mt-3">
            <?php foreach ($products as $product): ?>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= htmlspecialchars($product['image_path']) ?>" class="card-img-top" alt="Product Image" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h6 class="card-title"><?= htmlspecialchars($product['name']) ?></h6>
                        <p class="text-danger fw-bold mb-1">RM <?= number_format($product['price'], 2) ?></p>
                        <p class="small text-muted mb-2">Penjual: <?= htmlspecialchars($product['seller_name']) ?> <br> Skor Kepercayaan: <span class="badge bg-success"><?= $product['trust_score'] ?></span></p>
                        <a href="product_detail.php?id=<?= $product['id'] ?>" class="btn btn-outline-warning btn-sm w-100">Lihat Butiran</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>