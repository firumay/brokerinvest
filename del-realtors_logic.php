<?php

include "components/core.php";

if (isset($_POST['delItem'])) {
  foreach ($_POST as $key => $value) {
    if ($key != 'delItem') {
      if ($value == "") {
        $errors = 'Что-то пошло не так!';
      }
    }
  }

  if (!isset($errors)) {
    $delItemId = $_POST['deltoItem'];

    $mysqli->query("DELETE FROM `realtors` WHERE `id` = '$delItemId'");
    
    $_SESSION['realtor_delet'] = "Риелтор удален";

    
    header('location: profile.php');
    exit;
  }
}
