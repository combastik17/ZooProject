<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title><?= $location->name ?> | Зоопирк</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="wrapper">
  <h1><?= $location->name ?></h1>

  <p>
    Адрес:
    <?= $location->address ?>
  </p>
   <p>
    Описание:
    <?= $location->description ?>
  </p>

  <p>
    <a href="/locations">Назад</a>
  </p>
</div>
</body>
</html>