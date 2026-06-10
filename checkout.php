<?php
session_start();
require 'includes/db.php';
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'buyer') {
    header("Location: index.php");
    exit();
}

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $buyer_id = $_SESSION['user_id'];
    
    $pdo->beginTransaction();
    try {
        foreach ($_SESSION['cart'] as $product_id => $qty) {
            $stmt = $pdo->prepare("SELECT price, seller_id, stock FROM products WHERE id = ?");
            $stmt->execute([$product_id]);
            $product = $stmt->fetch();
            
            if ($product && $product['stock'] >= $qty) {
                $total_price = $product['price'] * $qty;
                
                $stmt = $pdo->prepare("INSERT INTO transactions (buyer_id, seller_id, product_id, quantity, total_price) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$buyer_id, $product['seller_id'], $product_id, $qty, $total_price]);
                
                $stmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$qty, $product_id]);
            } else {
                throw new Exception("Stok tidak mencukupi untuk produk ID: $product_id");
            }
        }
        $pdo->commit();
        $_SESSION['cart'] = [];
        header("Location: orders.php?success=1");
        exit();
    } catch (Exception $e) {
        $pdo->rollBack();
        die("Error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - TrustMart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Sahkan Pesanan</h2>
        <p>Adakah anda pasti untuk membuat pesanan ini?</p>
        <form method="POST">
            <button type="submit" class="btn btn-success">Sahkan dan Bayar</button>
            <a href="cart.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>
</html>