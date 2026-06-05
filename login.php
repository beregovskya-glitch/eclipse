<?php
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $login = $_POST["login"];
    $password = $_POST["password"];

    if ($login == "admin" && $password == "12345") {

        $_SESSION["admin"] = true;

        header("Location: admin.php");
        exit();

    } else {

        $error = "Неверный логин или пароль";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Вход администратора</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="wrap" style="padding-top:150px; max-width:500px;">

<h2>Вход администратора</h2>

<form method="post" class="form">

<div class="form__row">
<label>Логин</label>
<input type="text" name="login">
</div>

<div class="form__row">
<label>Пароль</label>
<input type="password" name="password">
</div>

<button class="btn btn--solid">
Войти
</button>

<p style="color:red;">
<?= $error ?>
</p>

</form>

</div>

</body>
</html>