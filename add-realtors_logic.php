<?php

include "components/core.php";

if (isset($_POST['addItem'])) {
  foreach ($_POST as $key => $value) {
    if ($key != 'addItem') {
      if ($value == "") {
        $errorsAdd = 'Что-то пошло не так!';
      }
    }
  }

  if (!isset($errorsAdd)) {
    $addItemName = $_POST['fullname'];
    $addItemPhone = $_POST['phone'];
    $addItemEmail = $_POST['email'];
    $addItemExp = $_POST['experience'];
    $addItemImage = $_FILES['image']['name'];

    $dir = "uploads/" . $_FILES["image"]["name"];
    move_uploaded_file($_FILES["image"]["tmp_name"], $dir);

    $mysqli->query("INSERT INTO `realtors`(`fullname`, `phone`, `email`, `experience`, `image`) 
    VALUES ('$addItemName','$addItemPhone','$addItemEmail', '$addItemExp', '{$_FILES["image"]["name"]}')");
    
    $_SESSION['realtor_success'] = "Риелтор добавлен";

    
    header('location: profile.php');
    exit;
  }
}

