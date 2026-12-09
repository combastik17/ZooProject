<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title><?= $user_ticket->id ?> | Зоопарк</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="wrapper">
  <h1><?= $user_ticket->ticket_number ?></h1>

  <p>
    Имя пользователя:
    <?= $user_ticket-> ticket_name ?>
  </p>
   <p>
    Билет:
    <?= $user_ticket->ticket_name?>
  </p>
   <p>
    Статус:
    <?= $user_ticket->status ?>
  </p>
  <p>
    Дата покупки:
    <?= $user_ticket->purchase_date ?>
  </p>
  <p>
    Дата окончания:
    <?= $user_ticket->expiration_date ?>
  </p>

  <p>
    <a href="/user_tickets">Назад</a>
  </p>
  </div>
</body>
</html>