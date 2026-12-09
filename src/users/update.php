<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "UPDATE users
        SET
            name = '{$_POST['name']}',
            surname = '{$_POST['surname']}',
            patronymic = '{$_POST['patronymic']}',
            email = '{$_POST['email']}',
            phone_number = '{$_POST['phone_number']}',
            password = '{$_POST['password']}',
            role = {$_POST['role']}

        WHERE
            id = {$_POST['id']}";

$connection->query($sql);

header('Location: /users');