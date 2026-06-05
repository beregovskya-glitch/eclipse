<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "eclipse_salon"
);

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}
?>