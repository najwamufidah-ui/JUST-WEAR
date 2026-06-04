<?php
session_start();
require "../config/db.php";

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $city = $_POST['city'];
    $province = $_POST['province'];
    $domicile = $_POST['domicile'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $job = $_POST['job'];

    $check = $con->prepare("SELECT id FROM users WHERE username=?");
    $check->bind_param("s", $username);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        $error = "Username sudah digunakan!";
    } else {
        $stmt = $con->prepare("
            INSERT INTO users 
            (username, password, city, province, domicile, age, gender, job) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param(
            "sssssiss",
            $username,
            $password,
            $city,
            $province,
            $domicile,
            $age,
            $gender,
            $job
        );

        $stmt->execute();
        $success = "Registrasi berhasil!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register User</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<h2>Register JustWear</h2>

<?php if($error) echo "<p style='color:red'>$error</p>"; ?>
<?php if($success) echo "<p style='color:green'>$success</p>"; ?>

<form method="POST">

    <input type="text" name="username" placeholder="Username" required>
    <input type="password" name="password" placeholder="Password" required>

    <input type="text" name="city" placeholder="Kota" required>
    <input type="text" name="province" placeholder="Provinsi" required>
    <input type="text" name="domicile" placeholder="Alamat Domisili" required>

    <input type="number" name="age" placeholder="Umur" required>

    <select name="gender" required>
        <option value="">Pilih Gender</option>
        <option value="Laki-laki">Laki-laki</option>
        <option value="Perempuan">Perempuan</option>
    </select>

    <input type="text" name="job" placeholder="Pekerjaan" required>

    <button type="submit">Register</button>
</form>