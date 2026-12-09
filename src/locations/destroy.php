<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "DELETE FROM locations WHERE id = {$_POST['id']}";

$connection->query($sql);

header('Location: /locations');