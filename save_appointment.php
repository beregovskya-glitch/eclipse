<?php
require "db.php";

$name = $_POST['name'];
$phone = $_POST['phone'];
$service = $_POST['service'];
$date = $_POST['date'];
$time = $_POST['time'];
$comment = $_POST['comment'];

$sql = "INSERT INTO appointments 
(client_name, phone, service, appointment_date, appointment_time)
VALUES (?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssss", $name, $phone, $service, $date, $time);

$stmt->execute();

header("Location: kontakty.php?success=1");
exit();
?>