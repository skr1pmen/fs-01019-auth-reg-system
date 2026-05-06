<?php
session_start();

if ($_SESSION['user_data']) {
    echo "Вы уже авторизированны и регистрация не нужна";
    header("Location: /10/index.html");
    exit();
}

if (isset($_POST)) {
    $fio = trim($_POST['name']);
    $login = trim($_POST['login']);
    $password = trim($_POST['password']);
    $r_password = trim($_POST['r_password']);

    $error = "";

    if (empty($fio)) {
        $error = "Введите своё 'ФИО'";
    }
    if (empty($login)) {
        $error = "Заполните поле 'Логин'";
    }
    if (empty($password)) {
        $error = "Заполните поле 'Пароль'";
    }
    if (empty($r_password)) {
        $error = "Заполните поле 'Повторите пароль'";
    }
    if ($r_password != $password) {
        $error = "Пароли не совпадают";
    }
    if (empty($error)) {
        $users = file_get_contents("users.txt");
        $users = explode("\n", $users);

        $userExist = false;

        foreach ($users as $user) {
            if ($user[1] === $login) {
                $userExist = true;
                break;
            }
        }
        if ($userExist) {
            $error = "Пользователь с таким логином уже существует";
        } else {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $userData = "\n" . $fio . ";" . $login . ";" . $password_hash;
            file_put_contents("users.txt", $userData, FILE_APPEND);

            echo "Всё успешно! Вы зарегистрировались.";
        }
    }
    if ($error) {
        echo $error;
    }
}