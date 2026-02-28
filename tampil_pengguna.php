<?php
session_start();
if (!isset($_SESSION['user_nama'])) {
    header("Location: login.php");
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "db_ujianlabor_rian");
$data = mysqli_query($conn, "SELECT * FROM tbl_user_rian");
?>

<!DOCTYPE html>
<html>
<head>
    <title>List Data Pengguna</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }

        .wrapper {
            width: 90%;
            margin: 20px auto;
            border: 2px solid black;
            background: white;
            min-height: 500px;
        }

        .navbar {
            padding: 10px;
            border-bottom: 2px solid black;
            background: #ddd;
        }

        .navbar a {
            text-decoration: none;
            padding: 8px 15px;
            border: 1px solid black;
            background: #eee;
            margin-right: 5px;
            color: black;
        }

        .navbar a.active {
            background: #87CEFA;
        }

        .navbar .right {
            float: right;
        }

        .content {
            padding: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 8px;
            text-align: center;
        }

        .btn {
            padding: 5px 10px;
            border: 1px solid black;
            background: #ddd;
            text-decoration: none;
            color: black;
        }

        .footer {
            border-top: 2px solid black;
            text-align: center;
            padding: 10px;
            background: #ddd;
            margin-top: 20px;
        }

        .clear {
            clear: both;
        }
    </style>
</head>
<body>

<div class="wrapper">

    <div class="navbar">
        <a href="dashboard.php">Home</a>
        <a href="tampil_pengguna.php" class="active">Pengguna</a>
        <a href="#">Jabatan</a>
        <a href="#">Karyawan</a>
        <a href="#">Transaksi</a>
        <a href="#">Laporan</a>
        <a href="logout.php" class="right">Keluar</a>
        <div class="clear"></div>
    </div>

    <div class="content">
        <h3>List Data Pengguna</h3>

        <a href="#" class="btn">Tambah</a>

        <table>
            <tr>
                <th>No</th>
                <th>ID User</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
                <th>Aksi</th>
            </tr>

            <?php
            $no = 1;
            while ($row = mysqli_fetch_assoc($data)) {
            ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><?= $row['id_user']; ?></td>
                    <td><?= $row['user_nama']; ?></td>
                    <td><?= $row['email']; ?></td>
                    <td><?= $row['password']; ?></td>
                    <td>
                        <a href="#" class="btn">Edit</a>
                        <a href="#" class="btn">Hapus</a>
                    </td>
                </tr>
            <?php } ?>
        </table>
    </div>

    <div class="footer">
        Copyright &copy; <?= date("Y"); ?> namamahasiswa_nim
    </div>

</div>

</body>
</html>