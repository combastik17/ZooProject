<?php

require_once '../utils/connect_to_database.php';

$connection = connectToDatabase();

$sql = 'SELECT * FROM locations';

// Подаём запрос, сохраняем результат.
$statement = $connection->query($sql);

// Преобразуем результат в массив объектов.
$locations = $statement->fetchAll(PDO::FETCH_OBJ);

require_once 'new.template.php';