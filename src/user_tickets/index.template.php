<!DOCTYPE html>
<html lang="ru-luna1918">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
  <title>Перечень билетов к локациям | Зоопарк "Пингвинчики"</title>
  <link rel="stylesheet"
    href="../style.css">
</head>

<body>
  <div class="header">
    <h1>Список билетов пользователей</h1>
  </div>
  <div class="wrapper">
    <p>
      <a href="/user_tickets/new.php">Создать запись о билете пользователя</a>
    </p>

    <table>
      <tr>
        <th>Имя пользователя</th>
        <th>Билет к локации</th>
        <th>Номер билета</th>
        <th>Дата покупки</th>
        <th>Дата истечения</th>
        <th>Статус</th>
        <th>Редактировать</th>
        <th>Удалить</th>
      </tr>
      <?php foreach ($user_ticket as $us_t) { ?>
        <tr>
          <td>
            <a href="/user_tickets/show.php?id=<?= $us_t->id ?>">
              <?= $us_t->user_name ?>
            </a>
          </td>
          <td>
            <?= $us_t->ticket_name ?>
          </td>
          <td><?= $us_t->ticket_number ?></td>
          <td>
            <?= $us_t->purchase_date ?>
          </td>
          <td>
            <?= $us_t->expiration_date ?>
          </td>
          <td>
            <?= $us_t->status ?>
          </td>
          <td>
            <a href="/user_tickets/edit.php?id=<?= $us_t->id ?>">
              Редактировать
            </a>
          </td>
          <td>
            <form action="/user_tickets/destroy.php"
              method="post">

              <!-- Идентификатор. -->
              <input name="id"
                type="hidden"
                value="<?= $us_t->id ?>">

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