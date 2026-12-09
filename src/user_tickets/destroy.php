<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "DELETE FROM user_tickets WHERE id = {$_POST['id']}";

$connection->query($sql);

header('Location: /user_tickets');
