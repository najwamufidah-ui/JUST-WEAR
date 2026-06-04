<?php
session_start();
require "../config/db.php";

// Cek apakah user adalah admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== "admin") {
    header("Location: ../login.php"); // redirect ke login jika bukan admin
    exit;
}

$orders = $con->query("
    SELECT orders.*, users.username 
    FROM orders
    JOIN users ON orders.user_id = users.id
    ORDER BY orders.id DESC
");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Pesanan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <h2>Daftar Pesanan</h2>
    <a href="index.php">Kembali</a>
    <br><br>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Pembeli</th>
            <th>Total</th>
            <th>Tanggal</th>
        </tr>

        <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
            <td><?= $o['id'] ?></td>
            <td><?= $o['username'] ?></td>
            <td><?= $o['total'] ?></td>
            <td><?= $o['created_at'] ?></td>
        </tr>
        <?php
        ?>
        <?php endwhile; ?>
    </table>

</body>
</html>
