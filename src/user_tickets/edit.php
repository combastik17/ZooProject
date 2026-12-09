<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

// Получаем запись для редактирования.
$sql = "SELECT * FROM user_tickets WHERE id = ?";
$statement = $connection->prepare($sql);
$statement->execute([$_GET['id']]);

$user_ticket = $statement->fetch(PDO::FETCH_OBJ);

// Получаем список пользователей.
$sql = 'SELECT * FROM users';
$statement = $connection->query($sql);
$users = $statement->fetchAll(PDO::FETCH_OBJ);

// Получаем список билетов.
$sql = 'SELECT * FROM tickets';
$statement = $connection->query($sql);
$tickets = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'edit.template.php';