<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title>Изменение записи о пользователе «<?= $user->name ?>» | Магазин «Ёжик»
  </title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <h1>Изменение записи о пользователе «<?= $user->name ?>»</h1>

<div class="wrapper">

  <form action="/users/update.php"
        method="post">

    <label>
      Имя:
      <input name="name"
             type="text"
             required
             value="<?= $user->name ?>">
    </label>

    <label>
      Фамилия:
      <input name="surname"
             required
             type="text"
             value="<?= $user->surname ?>">
    </label>

    <label>
      Отчество:
      <input name="patronymic"
             required
             type="text"
             value="<?= $user->patronymic ?>">
    </label>

    <label>
      Email:
      <input name="email"
             required
             type="text"
             value="<?= $user->email ?>">
    </label>
    <label>
      Телефон:
      <input name="phone_number"
             required
             type="text"
             value="<?= $user->phone_number ?>">
    </label>
    <label>
      Пароль:
      <input name="password"
             required
             type="text"
             value="<?= $user->password ?>">
    </label>
    <label>
      Роль:
      <input name="role"
             required
             type="text"
             value="<?= $user->role ?>">
    </label>

    <!-- Идентификатор. -->
    <input name="id"
           type="hidden"
           value="<?= $user->id ?>">

    <a href="/users">Назад</a>

    <button type="submit">Сохранить изменения</button>

  </form>
</div>
</body>
</html>
