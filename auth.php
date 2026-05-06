<?php
session_start();

if ($_SESSION['user_data']) {
    echo "Всё прекрасно!!!";
    exit();
}

if (isset($_POST)) {
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);

    $error = "";

    if (empty($login)) {
        $error = 'Введите логин';
    }
    if (empty($password)) {
        $error = "Введите пароль";
    }

    if (empty($error)) {
        $user_data = file_get_contents('users.txt');
        $user_data = explode("\n", $user_data);

        $user_found = false;
//        for ($i = 0; $i < count($user_data); $i++) {
//            $user_data[$i] = explode(";", $user_data[$i]);
//        }
//        $count = 0;
        foreach ($user_data as $user) {
            if (empty($user)) continue;

            $user = explode(";", $user);

            if (count($user) < 3) continue;

            $user[1] = trim($user[1]);  // Валидация логина
            $user[2] = trim($user[2]);  // Валидация пароля

            if ($login == $user[1]) {
                $user_found = true;

                if (password_verify($password, $user[2])) {
                    echo "Всё прекрасно!";
                    $_SESSION['user_data'] = $login . ";" . $password;
                    break;
                } else {
                    $error = "Неверный пароль";
                    var_dump("Неверный пароль");
                    break;
                }
            }
        }

        if (!$user_found and empty($error)) {
            $error = "Пользователь не найден";
            var_dump("Пользователь не найден");
        }
    }

    if (!empty($error)) {
        echo $error;
    }
}