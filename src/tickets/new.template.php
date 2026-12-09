<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title>Создание записи о товаре | Магазин «Ёжик»</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <h1>Создание записи о товаре</h1>

  <div class="wrapper">
  <form action="/tickets/create.php"
        method="post">

    <label>
     Локация: <br>
      <select name="location_id">
        <?php foreach ($locations as $location) { ?>
        <option value="<?= $location->id ?>">
          <?= $location->name ?>
        </option>
        <?php } ?>
      </select>
    </label>

    <label>
      <br>
      Название:
      <input type="text"
             name="name"
             required>
    </label>

    <label>
      Цена:
      <input type="number"
             name="price"
             required
             step="0.01">
    </label>

    <a href="/tickets">Назад</a>

    <button type="submit">Создать</button>
  </form>
  </div>
</body>
</html>