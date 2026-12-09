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
  <h1>Перечень билетов</h1>
  </div>
  <div class="wrapper">
    <p>
      <a href="/tickets/new.php">Создать запись билете</a>
    </p>

    <table>
      <tr>
        <th>Наименование</th>
        <th>Цена</th>
        <th>Локация</th>
        <th>Редактировать</th>
        <th>Удалить</th>
      </tr>
      <?php foreach ($tickets as $ticket) { ?>
        <tr>
          <td>
            <a href="/tickets/show.php?id=<?= $ticket->id ?>">
              <?= $ticket->name ?>
            </a>
          </td>
          <td>
            <?= $ticket->price?>
          </td>
          <td>
            <?= $ticket->location_name ?>
          </td>
          <td>
            <a href="/tickets/edit.php?id=<?= $ticket->id ?>">
              Редактировать
            </a>
          </td>
          <td>
            <form action="/tickets/destroy.php"
              method="post">

              <!-- Идентификатор. -->
              <input name="id"
                type="hidden"
                value="<?= $ticket->id ?>">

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