<?php
session_start();
if (!isset($_SESSION['user_nama'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "db_ujianlabor_rian");

if (isset($_POST['simpan'])) {

    $id_user   = $_POST['id_user'];
    $user_nama = $_POST['user_nama'];
    $email     = $_POST['email'];
    $password  = $_POST['password'];

    mysqli_query($conn, "INSERT INTO tbl_user_rian 
                        VALUES ('$id_user','$user_nama','$email','$password')");

    header("Location: tampil_pengguna.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Pengguna</title>
</head>
<body>

<h3>Tambah Data Pengguna</h3>

<form method="POST">
    ID User <br>
    <input type="text" name="id_user" required><br><br>

    Username <br>
    <input type="text" name="user_nama" required><br><br>

    Email <br>
    <input type="email" name="email" required><br><br>

    Password <br>
    <input type="text" name="password" required><br><br>

    <button type="submit" name="simpan">Simpan</button>
</form>

</body>
</html>