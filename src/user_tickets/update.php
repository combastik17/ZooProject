<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

if ($_POST['status'] === 'active') {

    $sql = "SELECT COUNT(*)
            FROM user_tickets
            WHERE user_id = ?
            AND ticket_id = ?
            AND status = 'active'
            AND id != ?";

    $statement = $connection->prepare($sql);

    $statement->execute([
        $_POST['user_id'],
        $_POST['ticket_id'],
        $_POST['id']
    ]);

    if ($statement->fetchColumn() > 0) {

        echo "<script>
            alert('У этого пользователя уже есть активный билет!');
            window.location.href = '/user_tickets/edit.php?id=" . (int)$_POST['id'] . "';
        </script>";

        exit;
    }
}

$sql = "UPDATE user_tickets
        SET
            user_id = {$_POST['user_id']},
            ticket_id = {$_POST['ticket_id']},
            ticket_number = {$_POST['ticket_number']},
            purchase_date = '{$_POST['purchase_date']}',
            expiration_date = '{$_POST['expiration_date']}',
            status = '{$_POST['status']}'

        WHERE
            id = {$_POST['id']}";

$connection->query($sql);

header('Location: /user_tickets');