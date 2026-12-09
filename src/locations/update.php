<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "UPDATE locations
        SET
            name = '{$_POST['name']}',
            address = '{$_POST['address']}',
            description = '{$_POST['description']}',
        WHERE
            id = {$_POST['id']}";

$connection->query($sql);

header('Location: /locations');