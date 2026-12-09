<?php
require_once '../utils/connect_to_database.php';
$connection = connectToDatabase();

$sql = "INSERT INTO users(
            name,
            surname,
            patronymic,
            email,
            phone_number,
            password
        ) VALUES (
            '{$_POST['name']}',
            '{$_POST['surname']}',
            '{$_POST['patronymic']}',
            '{$_POST['email']}',
            '{$_POST['phone_number']}',
            '{$_POST['password']}'
        )";

$connection->query($sql);

header('Location: /users');