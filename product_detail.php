<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: buyer_dashboard.php");
    exit();
}

$stmt = $pdo->prepare("SELECT p.*, u.name as seller_name, u.trust_score, u.is_verified FROM products p JOIN users u ON p.seller_id = u.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    echo "Produk tidak dijumpai.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="buyer_dashboard.php">TrustMart</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="buyer_dashboard.php">Kembali</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-6">
                <img src="<?= htmlspecialchars($product['image_path']) ?>" class="img-fluid rounded" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="col-md-6">
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <h4 class="text-danger">RM <?= number_format($product['price'], 2) ?></h4>
                <div class="mt-3">
                    <span class="badge bg-primary">Stok: <?= $product['stock'] ?></span>
                </div>
                <hr>
                <div class="d-flex align-items-center mb-3">
                    <div>
                        <strong><?= htmlspecialchars($product['seller_name']) ?></strong>
                        <?php if($product['is_verified']): ?>
                            <span class="badge bg-info ms-2">Disahkan PTU</span>
                        <?php endif; ?>
                        <br>
                        <small class="text-muted">Skor Kepercayaan: <?= $product['trust_score'] ?>%</small>
                    </div>
                </div>
                <p><?= nl2br(htmlspecialchars($product['description'])) ?></p>
                <form action="cart.php" method="POST">
                    <input type="hidden" name="action" value="add">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <div class="mb-3 w-25">
                        <label>Kuantiti</label>
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?= $product['stock'] ?>">
                    </div>
                    <button type="submit" class="btn btn-warning w-100 fw-bold">Tambah ke Troli</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>