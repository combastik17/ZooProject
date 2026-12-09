<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "UPDATE tickets
        SET
            name = '{$_POST['name']}',
            price = '{$_POST['price']}',
            location_id = {$_POST['location_id']}

        WHERE
            id = {$_POST['id']}";

$connection->query($sql);

header('Location: /tickets');