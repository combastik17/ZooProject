<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();


$sql = "SELECT COUNT(*)
        FROM user_tickets
        WHERE user_id = ?
        AND ticket_id = ?
        AND status = 'active'";

$statement = $connection->prepare($sql);

$statement->execute([
    $_POST['user_id'],
    $_POST['ticket_id']
]);

if ($statement->fetchColumn() > 0) {

    echo "<script>
        alert('У этого пользователя уже есть активный билет!');
        window.location.href = '/user_tickets/new.php';
    </script>";

    exit;
}

// Генерируем номер билета.
$ticket_number = str_pad(
    random_int(0, 9999),
    4,
    '0',
    STR_PAD_LEFT
);

// Добавляем запись.
$sql = "INSERT INTO user_tickets (
            user_id,
            ticket_id,
            ticket_number
        ) VALUES (?, ?, ?)";

$statement = $connection->prepare($sql);

$statement->execute([
    $_POST['user_id'],
    $_POST['ticket_id'],
    $ticket_number
]);

header('Location: /user_tickets');
exit;