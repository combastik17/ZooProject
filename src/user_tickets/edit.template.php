<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title>Изменение записи о билетах пользоавателя «<?= $user_ticket->user_id ?>» | Магазин «Ёжик»
  </title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="header">
  <h1>Изменение записи о билетах пользователя «<?= $user_ticket->user_id ?>»</h1>
  </div>
<div class="wrapper">
  <form action="/user_tickets/update.php"
        method="post">

    <label>
      Пользователь:
      <select name="user_id">
        <?php foreach ($users as $user) { ?>
          <option
            value="<?= $user->id ?>"
            <?= $user->id == $user_ticket->user_id ? 'selected' : '' ?>>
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
          <option
            value="<?= $ticket->id ?>"
            <?= $ticket->id == $user_ticket->ticket_id ? 'selected' : '' ?>>
            <?= $ticket->name ?>
          </option>
        <?php } ?>
      </select>
    </label>
    <br>

    <label>
      Номер билета:
      <input name="ticket_number"
        type="number"
        maxlength="8"
        required
        value="<?= $user_ticket->ticket_number ?>">
    </label>

    <label>
      Дата покупки:
      <input name="purchase_date"
       type="datetime"
       required
       value="<?= $user_ticket->purchase_date ?>">
  </label>
  <label>
      Дата истечения:
      <input name="expiration_date"
       type="datetime"
       required
       value="<?= $user_ticket->expiration_date ?>">
  </label>
  <label>
    Статус:
    <select name="status">
      <option>active</option>
      <option>expired</option>
    </select>
  </label>

    <!-- Идентификатор. -->
    <input
      name="id"
      type="hidden"
      value="<?= $user_ticket->id ?>">


  <div class="ender">    
    <a href="/user_tickets">Назад</a>

    <button type="submit">Сохранить изменения</button>
  </div>
  </form>
</div>
</body>
</html>
