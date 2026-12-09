<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title>Перечень пользователей | Зоопарк "Пингвинчики"</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>
  <div class="header">
  <h1>Список пользователей</h1>
  </div>
  <div class="wrapper">
    
  <p>
    <a href="/users/new.html">Создать запись о товаре</a>
  </p>

  <table>
    <tr>
      <th>Имя</th>
      <th>Фамилия</th>
      <th>Отчество</th>
      <th>Email</th>
      <th>Телефон</th>
      <th>Пароль</th>
      <th>Роль</th>
      <th>Дата изменения</th>
      <th>Редактировать</th>
      <th>Удалить</th>
    </tr>
    <?php foreach ($users as $user) { ?>
    <tr>
      <td>
        <a href="/users/show.php?id=<?= $user->id ?>">
          <?= $user->name ?>
        </a>
      </td>
      <td>
        <?= $user->surname ?>
      </td>
      <td>
        <?= $user->patronymic ?>
      </td>
      <td>
        <?= $user->email ?>
      </td>
      <td>
        <?= $user->phone_number ?>
      </td>
      <td>
        <?= $user->password ?>
      </td>
      <td>
        <?php if($user->role == 0){
            echo"Сотрудник";
        }else{
            echo "Администратор";
        } ?>
      </td>
      <td>
        <?= $user->updated_at ?>
      </td>
      <td>
        <a href="/users/edit.php?id=<?= $user->id ?>">
          Редактировать
        </a>
      </td>
      <td>
        <form action="/users/destroy.php"
              method="post">

          <!-- Идентификатор. -->
          <input name="id"
                 type="hidden"
                 value="<?= $user->id ?>">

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