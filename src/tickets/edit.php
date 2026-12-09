<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "SELECT * FROM tickets WHERE id = {$_GET['id']}";
$statement = $connection->query($sql);
$ticket = $statement->fetch(PDO::FETCH_OBJ);

$sql = 'SELECT * FROM locations';
$statement = $connection->query($sql);
$locations = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'edit.template.php';