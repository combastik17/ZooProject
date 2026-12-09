<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

// Получаем пользователей.
$sql = 'SELECT * FROM users';
$statement = $connection->query($sql);
$users = $statement->fetchAll(PDO::FETCH_OBJ);

// Получаем билеты.
$sql = 'SELECT * FROM tickets';
$statement = $connection->query($sql);
$tickets = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'new.template.php';