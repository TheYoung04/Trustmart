<?php
session_start();
require 'includes/db.php';
require 'includes/trust_score.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'seller') {
    header("Location: index.php");
    exit();
}

$seller_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_status') {
    $tx_id = $_POST['transaction_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE transactions SET status = ? WHERE id = ? AND seller_id = ?");
    $stmt->execute([$status, $tx_id, $seller_id]);
    
    if ($status == 'Completed' || $status == 'Cancelled') {
        updateTrustScore($pdo, $seller_id);
    }
    header("Location: seller_orders.php");
    exit();
}

$stmt = $pdo->prepare("
    SELECT t.*, p.name as product_name, u.name as buyer_name
    FROM transactions t 
    JOIN products p ON t.product_id = p.id 
    JOIN users u ON t.buyer_id = u.id 
    WHERE t.seller_id = ? 
    ORDER BY t.created_at DESC
");
$stmt->execute([$seller_id]);
$orders = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Masuk - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand text-warning fw-bold" href="seller_dashboard.php">TrustMart Seller</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="seller_dashboard.php">Dashboard</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h4>Urus Pesanan</h4>
        <table class="table mt-3">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Pembeli</th>
                    <th>Produk</th>
                    <th>Kuantiti</th>
                    <th>Jumlah</th>
                    <th>Status Semasa</th>
                    <th>Kemaskini Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $order): ?>
                <tr>
                    <td>#TM-<?= str_pad($order['id'], 4, '0', STR_PAD_LEFT) ?></td>
                    <td><?= htmlspecialchars($order['buyer_name']) ?></td>
                    <td><?= htmlspecialchars($order['product_name']) ?></td>
                    <td><?= $order['quantity'] ?></td>
                    <td>RM <?= number_format($order['total_price'], 2) ?></td>
                    <td><span class="badge bg-primary"><?= $order['status'] ?></span></td>
                    <td>
                        <?php if ($order['status'] == 'Pending' || $order['status'] == 'Confirmed'): ?>
                            <form action="seller_orders.php" method="POST" class="d-inline">
                                <input type="hidden" name="action" value="update_status">
                                <input type="hidden" name="transaction_id" value="<?= $order['id'] ?>">
                                <select name="status" class="form-select form-select-sm d-inline w-auto" required>
                                    <option value="Confirmed" <?= $order['status'] == 'Confirmed' ? 'selected' : '' ?>>Disahkan (Confirmed)</option>
                                    <option value="Completed">Selesai (Completed)</option>
                                    <option value="Cancelled">Batal (Cancelled)</option>
                                </select>
                                <button type="submit" class="btn btn-sm btn-success">Kemaskini</button>
                            </form>
                        <?php else: ?>
                            <span class="text-muted">Tiada tindakan</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</body>
</html>