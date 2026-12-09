<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = 'SELECT * FROM users';
$statement = $connection->query($sql);
$users = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'index.template.php';