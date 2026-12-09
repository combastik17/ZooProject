<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = 'SELECT tickets.*, locations.name AS location_name
        FROM tickets
        LEFT JOIN locations ON tickets.location_id = locations.id';


$statement = $connection->query($sql);

$tickets = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'index.template.php';