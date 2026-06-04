<?php
session_start();
require "../config/db.php";

// Cek apakah user adalah admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== "admin") {
    header("Location: ../login.php"); // redirect ke login jika bukan admin
    exit;
}

$id = isset($_GET['id']) ? $_GET['id'] : null;

$name = "";
$price = "";
$image_old = "";

if ($id) {
    $data = $con->query("SELECT * FROM products WHERE id=$id")->fetch_assoc();
    $name = $data['name'];
    $price = $data['price'];
    $image_old = $data['image'];
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $price = $_POST['price'];

    // Upload gambar
    if (!empty($_FILES['image']['name'])) {
        $image = time() . "_" . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "../uploads/" . $image);
    } else {
        $image = $image_old;
    }

    if ($id) {
        // Update
        $stmt = $con->prepare("UPDATE products SET name=?, price=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $price, $image, $id);
    } else {
        // Insert
        $stmt = $con->prepare("INSERT INTO products(name, price, image) VALUES(?,?,?)");
        $stmt->bind_param("sss", $name, $price, $image);
    }

    $stmt->execute();
    header("Location: products.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title><?= $id ? 'Edit Produk' : 'Tambah Produk' ?></title>
    <link rel="stylesheet" href="../assets/css/style.css"> <!-- jika pakai CSS -->
</head>
<body>
    <h2><?= $id ? 'Edit Produk' : 'Tambah Produk' ?></h2>

    <form method="POST" enctype="multipart/form-data">
        <input type="text" name="name" value="<?= $name ?>" placeholder="Nama Produk" required><br><br>

        <input type="number" name="price" value="<?= $price ?>" placeholder="Harga" required><br><br>

        <input type="file" name="image"><br><br>

        <?php if ($id): ?>
            <img src="../uploads/<?= $image_old ?>" width="120"><br><br>
        <?php endif; ?>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>
