<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = "SELECT
            user_tickets.*,
            users.name AS user_name,
            tickets.name AS ticket_name
        FROM user_tickets
        LEFT JOIN users ON user_tickets.user_id = users.id
        LEFT JOIN tickets ON user_tickets.ticket_id = tickets.id
        WHERE user_tickets.id = {$_GET['id']}";

$statement = $connection->query($sql);

$user_ticket = $statement->fetch(PDO::FETCH_OBJ);

require_once 'show.template.php';
