<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title><?= $ticket->name ?> | Зоопирк</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="wrapper">
  <h1><?= $ticket->name ?></h1>

  <p>
    Название:
    <?= $ticket->name ?>
  </p>
   <p>
    Цена:
    <?= $ticket->price?>
  </p>
   <p>
    Локация:
    <?= $ticket->location_name ?>
  </p>

  <p>
    <a href="/tickets">Назад</a>
  </p>
  </div>
</body>
</html>