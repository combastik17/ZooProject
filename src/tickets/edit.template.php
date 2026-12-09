<!DOCTYPE html>
<html lang="ru-luna1918">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
  <title>Изменение записи о товаре «<?= $ticket->name ?>» | Магазин «Ёжик»
  </title>
  <link rel="stylesheet"
    href="../style.css">
</head>

<body>
  <h1>Изменение записи о товаре «<?= $ticket->name ?>»</h1>

  <div class="wrapper">
  <form action="/tickets/update.php"
    method="post">

    <label>
      Наименование:
      <input name="name"
        type="text"
        required
        value="<?= $ticket->name ?>">
    </label>

    <label>
      Цена:
      <input name="price" type="number" required value="<?= $ticket->price ?>">
    </label>

    <label>
      Локация:
      <select name="location_id">
        <?php foreach ($locations as $location) { ?>
          <option
            value="<?= $location->id ?>"
            <?= $location->id == $ticket->location_id ? 'selected' : '' ?>>
            <?= $location->name ?>
          </option>
        <?php } ?>
      </select>
    </label>
    <br>
    <!-- Идентификатор. -->
    <input
      name="id"
      type="hidden"
      value="<?= $ticket->id ?>">

    <a href="/tickets">Назад</a>

    <button type="submit">Сохранить изменения</button>

  </form>
  </div>
</body>

</html>