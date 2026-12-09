<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "SELECT tickets.*, locations.name AS location_name
        FROM tickets
        LEFT JOIN locations ON tickets.location_id = locations.id
        WHERE tickets.id = {$_GET['id']}";

$statement = $connection->query($sql);

$ticket = $statement->fetch(PDO::FETCH_OBJ);

require_once 'show.template.php';
