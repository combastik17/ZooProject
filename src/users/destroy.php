<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

try {

    $sql = "DELETE FROM users WHERE id = ?";
    $statement = $connection->prepare($sql);
    $statement->execute([$_POST['id']]);

    header('Location: /users');
    exit;

} catch (PDOException $e) {

    echo "<script>
        alert('Нельзя удалить пользователя, так как у него есть билеты!');
        window.location.href = '/users';
    </script>";

    exit;
}