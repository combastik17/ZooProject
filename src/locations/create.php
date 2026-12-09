<?php
require_once '../utils/connect_to_database.php';
$connection = connectToDatabase();

$sql = "INSERT INTO locations(
            name,
            address,
            description
        ) VALUES (
            '{$_POST['name']}',
            '{$_POST['address']}',
            '{$_POST['description']}'
        )";

$connection->query($sql);

header('Location: /locations');