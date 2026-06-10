<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $product_id = $_POST['product_id'];
        $qty = (int)$_POST['quantity'];
        
        if ($qty > 0) {
            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id] += $qty;
            } else {
                $_SESSION['cart'][$product_id] = $qty;
            }
        }
        header("Location: cart.php");
        exit();
    } elseif ($_POST['action'] == 'remove') {
        $product_id = $_POST['product_id'];
        unset($_SESSION['cart'][$product_id]);
        header("Location: cart.php");
        exit();
    }
}

$cart_items = [];
$total = 0;
if (!empty($_SESSION['cart'])) {
    $safe_ids = array_map('intval', array_keys($_SESSION['cart']));
    $ids = implode(',', $safe_ids);
    $stmt = $pdo->query("SELECT p.*, u.name as seller_name FROM products p JOIN users u ON p.seller_id = u.id WHERE p.id IN ($ids)");
    $products = $stmt->fetchAll();
    
    foreach ($products as $p) {
        $qty = $_SESSION['cart'][$p['id']];
        $subtotal = $qty * $p['price'];
        $total += $subtotal;
        $p['qty'] = $qty;
        $p['subtotal'] = $subtotal;
        $cart_items[] = $p;
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Troli - TrustMart</title>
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
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <h4>Troli Beli-belah</h4>
        <?php if (empty($cart_items)): ?>
            <p>Troli anda kosong.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Penjual</th>
                        <th>Harga</th>
                        <th>Kuantiti</th>
                        <th>Subtotal</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart_items as $item): ?>
                    <tr>
                        <td><?= htmlspecialchars($item['name']) ?></td>
                        <td><?= htmlspecialchars($item['seller_name']) ?></td>
                        <td>RM <?= number_format($item['price'], 2) ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td>RM <?= number_format($item['subtotal'], 2) ?></td>
                        <td>
                            <form action="cart.php" method="POST">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                <button type="submit" class="btn btn-sm btn-danger">Buang</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <div class="d-flex justify-content-end mb-4">
                <h4>Jumlah: RM <?= number_format($total, 2) ?></h4>
            </div>
            <div class="d-flex justify-content-end">
                <a href="checkout.php" class="btn btn-warning fw-bold">Semak Keluar (Checkout)</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>