 <?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "db_ujianlabor_rian";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>