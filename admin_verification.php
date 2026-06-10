<?php
session_start();
require 'includes/db.php';
require 'includes/trust_score.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'verify') {
    $seller_id = $_POST['seller_id'];
    $stmt = $pdo->prepare("UPDATE users SET is_verified = TRUE WHERE id = ?");
    $stmt->execute([$seller_id]);
    
    // Recalculate score with bonus
    updateTrustScore($pdo, $seller_id);
    
    header("Location: admin_verification.php");
    exit();
}

$stmt = $pdo->query("SELECT id, name, student_id, email, trust_score, is_verified FROM users WHERE role = 'seller' ORDER BY is_verified ASC, created_at DESC");
$sellers = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengesahan Penjual - TrustMart</title>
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
            <h3>Pengesahan Penjual (PTU)</h3>
            <table class="table mt-4">
                <thead>
                    <tr>
                        <th>ID Pelajar</th>
                        <th>Nama</th>
                        <th>E-mel</th>
                        <th>Status</th>
                        <th>Skor Semasa</th>
                        <th>Tindakan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sellers as $seller): ?>
                    <tr>
                        <td><?= htmlspecialchars($seller['student_id']) ?></td>
                        <td><?= htmlspecialchars($seller['name']) ?></td>
                        <td><?= htmlspecialchars($seller['email']) ?></td>
                        <td><?= $seller['is_verified'] ? '<span class="badge bg-success">Disahkan</span>' : '<span class="badge bg-warning">Menunggu</span>' ?></td>
                        <td><?= $seller['trust_score'] ?>%</td>
                        <td>
                            <?php if (!$seller['is_verified']): ?>
                                <form action="admin_verification.php" method="POST" class="d-inline">
                                    <input type="hidden" name="action" value="verify">
                                    <input type="hidden" name="seller_id" value="<?= $seller['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-primary">Sahkan (Beri Bonus 10%)</button>
                                </form>
                            <?php else: ?>
                                <button class="btn btn-sm btn-secondary" disabled>Selesai</button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>