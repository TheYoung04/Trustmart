<?php
session_start();
require 'includes/db.php';
require 'includes/trust_score.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'resolve') {
    $complaint_id = $_POST['complaint_id'];
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("SELECT seller_id FROM complaints WHERE id = ?");
    $stmt->execute([$complaint_id]);
    $complaint = $stmt->fetch();
    
    if ($complaint) {
        $stmt = $pdo->prepare("UPDATE complaints SET status = ? WHERE id = ?");
        $stmt->execute([$status, $complaint_id]);
        
        // Drastic deduction if resolved in favor of buyer
        if ($status == 'Resolved - Buyer') {
            updateTrustScore($pdo, $complaint['seller_id']);
        }
    }
    header("Location: admin_complaints.php");
    exit();
}

$stmt = $pdo->query("
    SELECT c.*, t.id as tx_id, u_buyer.name as buyer_name, u_seller.name as seller_name 
    FROM complaints c
    JOIN transactions t ON c.transaction_id = t.id
    JOIN users u_buyer ON c.buyer_id = u_buyer.id
    JOIN users u_seller ON c.seller_id = u_seller.id
    ORDER BY c.created_at DESC
");
$complaints = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urus Aduan - TrustMart</title>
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
            <h3>Pengurusan Aduan</h3>
            <div class="list-group mt-4">
                <?php foreach ($complaints as $c): ?>
                <div class="list-group-item">
                    <div class="d-flex w-100 justify-content-between">
                        <h5 class="mb-1"><?= htmlspecialchars($c['reason']) ?></h5>
                        <small>Pesanan: #TM-<?= str_pad($c['tx_id'], 4, '0', STR_PAD_LEFT) ?></small>
                    </div>
                    <p class="mb-1">Pembeli <strong><?= htmlspecialchars($c['buyer_name']) ?></strong> melaporkan penjual <strong><?= htmlspecialchars($c['seller_name']) ?></strong>.</p>
                    <div class="mt-2">
                        <span class="badge bg-secondary me-2">Status: <?= $c['status'] ?></span>
                        <?php if ($c['status'] == 'Open' || $c['status'] == 'Under Review'): ?>
                            <form action="admin_complaints.php" method="POST" class="d-inline">
                                <input type="hidden" name="action" value="resolve">
                                <input type="hidden" name="complaint_id" value="<?= $c['id'] ?>">
                                <button type="submit" name="status" value="Resolved - Buyer" class="btn btn-sm btn-danger">Memihak Pembeli (Tolak Mata)</button>
                                <button type="submit" name="status" value="Resolved - Seller" class="btn btn-sm btn-info">Memihak Penjual</button>
                                <button type="submit" name="status" value="Neutral" class="btn btn-sm btn-light border">Neutral</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</body>
</html>