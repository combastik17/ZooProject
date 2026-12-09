<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title>Перечень локаций | Зоопарк "Пингвинчики"</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="header">
  <h1>Перечень товаров</h1>
  </div>

  <div class="wrapper">
  <p>
    <a href="/locations/new.html">Создать запись о товаре</a>
  </p>

  <table>
    <tr>
      <th>Наименование</th>
      <th>Адрес</th>
      <th>Описание</th>
      <th>Редактировать</th>
      <th>Удалить</th>
    </tr>
    <?php foreach ($locations as $location) { ?>
    <tr>
      <td>
        <a href="/locations/show.php?id=<?= $location->id ?>">
          <?= $location->name ?>
        </a>
      </td>
      <td>
        <?= $location->address ?>
      </td>
      <td>
        <?= $location->description ?>
      </td>
      <td>
        <a href="/locations/edit.php?id=<?= $location->id ?>">
          Редактировать
        </a>
      </td>
      <td>
        <form action="/locations/destroy.php"
              method="post">

          <!-- Идентификатор. -->
          <input name="id"
                 type="hidden"
                 value="<?= $location->id ?>">

          <button type="submit">Удалить</button>

        </form>
      </td>
    </tr>
    <?php } ?>
  </table>

  <p>
    <a href="/">Назад</a>
  </p>
  </div>  
</body>
</html>