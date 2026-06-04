<?php
session_start();
require "../config/db.php";

// Cek apakah user adalah admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== "admin") {
    header("Location: ../login.php"); // redirect ke login jika bukan admin
    exit;
}

// Ambil semua produk
$products = $con->query("SELECT * FROM products");

// Hapus produk
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $con->query("DELETE FROM products WHERE id=$id");
    header("Location: products.php"); // redirect kembali ke halaman kelola produk
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Kelola Produk</title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- jika pakai CSS -->
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #f4f4f4;
        }
        img {
            max-width: 70px;
        }
        a {
            text-decoration: none;
            color: #007BFF;
        }
        a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <h2>Kelola Produk</h2>
    <a href="index.php">Kembali ke Dashboard</a>
    <br><br>

    <a href="edit_product.php">Tambah Produk</a><br><br>

    <table>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>

        <?php while ($p = $products->fetch_assoc()): ?>
        <tr>
            <td><?= $p['id'] ?></td>
            <td><?= $p['name'] ?></td>
            <td><?= $p['price'] ?></td>
            <td><img src="../uploads/<?= $p['image'] ?>" alt="<?= $p['name'] ?>"></td>
            <td>
                <a href="edit_product.php?id=<?= $p['id'] ?>">Edit</a> |
                <a href="products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Hapus produk?')">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>