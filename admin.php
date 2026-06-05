<?php
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit();
}

require "db.php";

$result = $conn->query("SELECT * FROM appointments ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Админ-панель</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<div class="wrap" style="padding-top:150px;">

<h1>Панель администратора</h1>

<p>Вы вошли как администратор.</p>
<h2>Записи клиентов</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Имя</th>
    <th>Телефон</th>
    <th>Услуга</th>
    <th>Дата</th>
    <th>Время</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= htmlspecialchars($row['client_name']) ?></td>
    <td><?= htmlspecialchars($row['phone']) ?></td>
    <td><?= htmlspecialchars($row['service']) ?></td>
    <td><?= htmlspecialchars($row['appointment_date']) ?></td>
    <td><?= htmlspecialchars($row['appointment_time']) ?></td>
</tr>

<?php endwhile; ?>

</table>

<a href="logout.php" class="btn">
Выйти
</a>

</div>

</body>
</html>