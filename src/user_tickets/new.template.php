<!DOCTYPE html>
<html lang="ru-luna1918">

<head>
  <meta charset="UTF-8">
  <meta name="viewport"
    content="width=device-width, initial-scale=1.0">
  <title>Создание записи о товаре | Магазин «Ёжик»</title>
  <link rel="stylesheet"
    href="../style.css">
</head>

<body>
  <h1>Создание записи о товаре</h1>

  <div class="wrapper">
  <form action="/user_tickets/create.php"
    method="post">

    <label>
      Пользователь:
      <select name="user_id">
        <?php foreach ($users as $user) { ?>
          <option value="<?= $user->id ?>">
            <?= $user->name ?>
          </option>
        <?php } ?>
      </select>
    </label>
    <br>

    <label>
      Билет:
      <select name="ticket_id">
        <?php foreach ($tickets as $ticket) { ?>
          <option value="<?= $ticket->id ?>">
            <?= $ticket->name ?>
          </option>
        <?php } ?>
      </select>
    </label>
    <br>
<div class="ender">
    <a href="/user_tickets">Назад</a>

    <button type="submit">Создать</button>
</div>
  </form>
  </div>
</body>

</html>