<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "db_ujianlabor_rian");

if (isset($_POST['login'])) {

    $user_nama = mysqli_real_escape_string($conn, $_POST['user_nama']);
    $password  = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM tbl_user_rian 
                                  WHERE user_nama='$user_nama' 
                                  AND password='$password'");

    if (mysqli_num_rows($query) > 0) {

        $data = mysqli_fetch_assoc($query);
        $_SESSION['id_user']   = $data['id_user'];
        $_SESSION['user_nama'] = $data['user_nama'];

        header("Location: home.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Administrator</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f2f2;
        }
        .login-box {
            width: 400px;
            margin: 120px auto;
            padding: 30px;
            border: 2px solid black;
            background: white;
        }
        h3 {
            margin-top: 0;
        }
        input {
            width: 100%;
            padding: 8px;
            margin: 8px 0 15px 0;
        }
        button {
            padding: 8px 20px;
            cursor: pointer;
        }
        .error {
            color: red;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3>Login APP EXAM</h3>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="user_nama" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Masuk</button>

        <?php
        if (isset($error)) {
            echo "<p class='error'>$error</p>";
        }
        ?>
    </form>
</div>

</body>
</html>