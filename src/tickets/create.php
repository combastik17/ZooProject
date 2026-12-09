<?php
require_once '../utils/connect_to_database.php';
$connection = connectToDatabase();

$sql = "INSERT INTO tickets(
            name,
            price,
            location_id
        ) VALUES (
            '{$_POST['name']}',
            '{$_POST['price']}',
            {$_POST['location_id']}
        )";

$connection->query($sql);

header('Location: /tickets');