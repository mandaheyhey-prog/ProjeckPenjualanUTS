<?php
session_start();
if (isset($_SESSION['username'])) {
    header("Location: dashboard.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Form Login</h2>

    <form method="POST">
        <label>Username</label>
        <input type="text" name="username">

        <label>Password</label>
        <input type="password" name="password">

        <button type="submit" name="login">Login</button>
    </form>

    <?php
    if (isset($_GET['error'])) {
        echo "<p style='color:red; text-align:center;'>Username atau Password salah!</p>";
    }
    ?>
</div>

</body>
</html>

<?php
if (isset($_POST['login'])) {
    $u = $_POST['username'];
    $p = $_POST['password'];

    if ($u === "admin" && $p === "1234") {
        $_SESSION['username'] = $u;
        header("Location: dashboard.php");
    } else {
        header("Location: index.php?error=1");
    }
}
?>