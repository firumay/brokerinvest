<?php
session_start(); 
include "components/core.php";

if ($_POST) {
    
    $hashed_password = md5($_POST['password']);

    
    $mysqli = $mysqli->query("INSERT INTO `users`(
        `fullname`, 
        `phone`,
        `email`,  
        `password`,
        `roleid`
    ) VALUES (
        '{$_POST['fullname']}',
        '{$_POST['phone']}',
        '{$_POST['email']}',
        '{$hashed_password}',
        '{$_POST['role_id']}'
    )");
    

    $_SESSION['register_success'] = "Вы зарегистрировались, а теперь войдите";

   
    header("Location: login.php");
    exit;
}
