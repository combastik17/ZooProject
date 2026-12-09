<!DOCTYPE html>
<html lang="ru-luna1918">
<head>
  <meta charset="UTF-8">
  <meta name="viewport"
        content="width=device-width, initial-scale=1.0">
  <title><?= $user->name ?> | Зоопирк</title>
  <link rel="stylesheet"
        href="../style.css">
</head>
<body>

  <div class="header">
    <h1>Просмотр пользователя</h1>
  </div>

  <div class="wrapper">
  <h1><?= $user->name ?></h1>

  <p>
    Фамилия:
    <?= $user->surname ?>
  </p>
   <p>
    Отчество:
    <?= $user->patronymic ?>
  </p>
   <p>
    Email:
    <?= $user->email ?>
  </p>
   <p>
    Телефон:
    <?= $user->phone_number ?>
  </p>
   <p>
    Пароль:
    <?= $user->password ?>
  </p>
   <p>
    Роль:
      <?php if($user->role == 0){
            echo"Сотрудник";
        }else{
            echo "Администратор";
        } ?>
  </p>
  <p>
    <a href="/users">Назад</a>
  </p>
  </div>
</body>
</html>