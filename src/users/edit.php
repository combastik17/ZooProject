<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "SELECT * FROM users WHERE id = {$_GET['id']}";

// Подаём запрос, сохраняем результат.
$statement = $connection->query($sql);

// Преобразуем результат в массив объектов.
$user = $statement->fetch(PDO::FETCH_OBJ);

require_once 'edit.template.php';