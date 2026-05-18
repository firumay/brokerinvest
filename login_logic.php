<?php 
session_start();
include "components/core.php";



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['email'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    
    $hashed_password = md5($password);

    
    $stmt = $mysqli->prepare("SELECT * FROM `users` WHERE `email` = ? AND `password` = ?");
    $stmt->bind_param("ss", $email, $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        
        $_SESSION['user'] = [
            'id' => $user['id'],
            'fullname' => $user['fullname'],
            
            'email' => $user['email'],
            'phone' => $user['phone'],
            'isAdmin' => $user['roleid']
        ];

        $_SESSION['user_id'] = $user['id'];

        header('Location: profile.php');
        exit;
    } else {
        
        $_SESSION['error_message-log'] = 'Эл.почта или пароль не подходят';

        
        header('Location: login.php');
        exit;
    }

    $stmt->close();
}