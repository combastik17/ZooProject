<!DOCTYPE html>
<html lang="ru-luna1918">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Создание записи о пользователе | Зоопарк "Пингвинчики"</title>
    <link rel="stylesheet" href="../style.css">
</head>

<div class="wrapper">
<body>
    <h1>Создание записи о товаре</h1>

    <form action="/users/create.php" method="post">

        <label>
            Имя:
            <input type="text" name="name" required>
        </label>

        <label>
            Фамилия:
             <input type="text" name="surname" required>
        </label>

         <label>
            Отчество:
             <input type="text" name="patronymic" required>
        </label>

         <label>
            E-mail:
             <input type="email" name="email" required>
        </label>

        <label>
            Телефон:
             <input type="tel" name="phone_number" maxlength="10" required>
        </label>

         <label>
            Пароль:
             <input type="password" name="password" required>
        </label>

        <a href="/users">Назад</a>

        <button type="submit">Создать</button>
    </form>
</div>
</body>

</html>