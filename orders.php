<?php
session_start();
require 'includes/db.php';
require 'includes/trust_score.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}

$buyer_id = $_SESSION['user_id'];

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'review') {
    $transaction_id = $_POST['transaction_id'];
    $rating = (int)$_POST['rating'];
    $comment = $_POST['comment'];
    
    $stmt = $pdo->prepare("SELECT seller_id FROM transactions WHERE id = ? AND buyer_id = ? AND status = 'Completed'");
    $stmt->execute([$transaction_id, $buyer_id]);
    $tx = $stmt->fetch();
    
    if ($tx) {
        $stmt = $pdo->prepare("INSERT INTO reviews (transaction_id, buyer_id, seller_id, rating, comment) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$transaction_id, $buyer_id, $tx['seller_id'], $rating, $comment]);
        
        // Update seller trust score after review
        updateTrustScore($pdo, $tx['seller_id']);
        header("Location: orders.php");
        exit();
    }
}

$stmt = $pdo->prepare("
    SELECT t.*, p.name as product_name, u.name as seller_name, r.rating 
    FROM transactions t 
    JOIN products p ON t.product_id = p.id 
    JOIN users u ON t.seller_id = u.id 
    LEFT JOIN reviews r ON t.id = r.transaction_id
    WHERE t.buyer_id = ? 
    ORDER BY t.created_at DESC
");
$stmt->execute([$buyer_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - TrustMart</title>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h4>Pesanan Saya</h4>
        <?php if (isset($_GET['success'])): ?>
            <div class="alert alert-success">Pesanan berjaya dibuat!</div>
        <?php endif; ?>
        
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Produk</th>
                    <th>Penjual</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Tindakan</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#TM-<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($order['product_name']) ?></td>
                    <td><?= htmlspecialchars($order['seller_name']) ?></td>
                    <td>RM <?= number_format($order['total_price'], 2) ?></td>
                    <td><span class="badge bg-secondary"><?= $order['status'] ?></span></td>
                    <td>
                        <?php if ($order['status'] == 'Completed' && !$order['rating']): ?>
                            <form action="orders.php" method="POST" class="d-inline">
                                <input type="hidden" name="action" value="review">
                                <input type="hidden" name="transaction_id" value="<?= $order['id'] ?>">
                                <select name="rating" required class="form-select form-select-sm d-inline w-auto">
                                    <option value="5">5 Bintang</option>
                                    <option value="4">4 Bintang</option>
                                    <option value="3">3 Bintang</option>
                                    <option value="2">2 Bintang</option>
                                    <option value="1">1 Bintang</option>
                                </select>
                                <input type="text" name="comment" placeholder="Ulasan" class="form-control form-control-sm d-inline w-50" required>
                                <button type="submit" class="btn btn-sm btn-primary mt-1">Hantar Ulasan</button>
                            </form>
                        <?php elseif ($order['rating']): ?>
                            <span class="text-warning"><?= str_repeat('★', $order['rating']) ?></span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>