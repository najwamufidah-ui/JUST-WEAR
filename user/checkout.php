<?php
session_start();
require "../config/db.php";

$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

if (empty($cart)) {
    echo "Keranjang kosong!";
    exit;
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

if (isset($_POST['pay'])) {
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : NULL;

    $stmt = $con->prepare("INSERT INTO orders(user_id, total) VALUES(?, ?)");
    $stmt->bind_param("ii", $user_id, $total);
    $stmt->execute();

    unset($_SESSION['cart']);

    // Tampilkan halaman sukses dengan HTML agar CSS bisa diterapkan
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <title>Pembayaran Berhasil</title>
        <link rel="stylesheet" href="../assets/css/style.css">
        <style>
            /* Optional styling tambahan */
            body {
                font-family: Arial, sans-serif;
                background-color: #f4f4f9;
                text-align: center;
                padding: 50px;
            }
            h3 {
                color: green;
            }
            a.btn {
                display: inline-block;
                padding: 10px 20px;
                background-color: #007BFF;
                color: #fff;
                text-decoration: none;
                border-radius: 5px;
                margin-top: 20px;
            }
            a.btn:hover {
                background-color: #0056b3;
            }
        </style>
    </head>
    <body>
        <h3>Pembayaran Berhasil!</h3>
        <a href="index.php" class="btn">Kembali ke Beranda</a>
    </body>
    </html>
    <?php
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<h2>Checkout</h2>

<p>Total yang harus dibayar: <b>Rp <?= number_format($total) ?></b></p>

<form method="POST">
    <button type="submit" name="pay" class="btn">Bayar Sekarang</button>
</form>

</body>
</html>
