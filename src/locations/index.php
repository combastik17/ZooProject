<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = 'SELECT * FROM locations';
$statement = $connection->query($sql);

$locations = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'index.template.php';