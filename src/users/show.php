<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "SELECT * FROM users WHERE id = {$_GET['id']}";

$statement = $connection->query($sql);

$user = $statement->fetch(PDO::FETCH_OBJ);

require_once 'show.template.php';
