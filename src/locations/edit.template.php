<!DOCTYPE html>
<html lang="ru-luna1918">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
  <title>Изменение записи о товаре «<?= $location->name ?>» | Магазин «Ёжик»
  </title>
  <link rel="stylesheet"
    href="../style.css">
</head>

<body>
  <h1>Изменение записи о товаре «<?= $location->name ?>»</h1>

  <div class="wrapper">
  <form action="/locations/update.php"
    method="post">

    <label>
      Наименование:
      <input name="name"
        type="text"
        required
        value="<?= $location->name ?>">
    </label>

    <label>
      Адрес:
      <input name="address"
        type="text"
        required
        value="<?= $location->address ?>">
    </label>

    <label>
      Описание:
      <input name="description"
        type="text"
        required
        value="<?= $location->description ?>">
    </label>

    <!-- Идентификатор. -->
    <input name="id"
      type="hidden"
      value="<?= $location->id ?>">

    <a href="/locations">Назад</a>

    <button type="submit">Сохранить изменения</button>

  </form>
  </div>
</body>

</html>