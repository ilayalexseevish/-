<?php
session_start();


$menu = "";
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['id_role'] == 1) {
        $menu .= '<a href="/Authorization/Account/Admin.php"><input class="Login/Registration_But" type="button" value="Админ панель"></a>';
    } else {
        $menu .= '<a href="/Authorization\Account\Account.php"><input class="Login/Registration_But" type="button" value="Личный кабинет"></a>';
    }
    
} else {
    $menu = '<a href="/Authorization/Login/Login.php"><input class="Login/Registration_But" type="button" value="Вход/Регистрация"></a>';
}

$recordButton = "";
if (isset($_SESSION['user'])) {
    if ($_SESSION['user']['id_role'] == 1) {
        $recordButton .= '<a id="openPopup"><img class="Button1" src="img/Button 1.png">';
    } else {
        $recordButton .= '<a id="openPopup" onclick="openPopup()"><img class="Button1" src="img/Button 1.png">';
    }
    
} else {
    $recordButton = '<a id="openPopup" href="/Authorization/Login/Login.php""><img class="Button1" src="img/Button 1.png">';
}