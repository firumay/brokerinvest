<?php

include "components/core.php";

$upload_dir = "uploads/new_builds/"; 
if (!is_dir($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$files = array();
$errors = array();


for ($i = 0; $i < count($_FILES['image']['name']); $i++) {
    if ($_FILES['image']['error'][$i] === UPLOAD_ERR_OK) {
        $tmp_file = $_FILES['image']['tmp_name'][$i];
        $file_name = $_FILES['image']['name'][$i];
        $destination_file = $upload_dir . basename($file_name);

        if (move_uploaded_file($tmp_file, $destination_file)) {
            $files[] = $destination_file; 
        } else {
            $errors[] = "Error uploading file: " . $file_name;
        }
    } else {
        $errors[] = "Upload error for file: " . $_FILES['image']['name'][$i];
    }
}

if ($_POST && empty($errors)) {
    
    $images_serialized = serialize($files);

  
    $sql = "INSERT INTO `newbuildsad` (
        `classProp`, 
        `typeHome`, 
        `program`, 
        `another`, 
        `address`, 
        `region`,
        `floor`, 
        `apartNumb`, 
        `roominess`, 
        `square`, 
        `finishing`, 
        `kitchenSq`, 
        `windows`, 
        `typeWin`, 
        `viewWin`, 
        `bathroom`, 
        `balcony`, 
        `sunWin`, 
        `facilities`, 
        `plate`, 
        `services`, 
        `price`, 
        `description`, 
        `developer`, 
        `dateDone`, 
        `realtor_id`,
        `image`,
        `typeAD`
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

   
    $stmt = $mysqli->prepare($sql);
    if ($stmt) {
        
        $stmt->bind_param(
            "ssssssssssssssssssssssssssss",
            $_POST['classProp'],
            $_POST['typeHome'],
            $_POST['program'],
            $_POST['another'],
            $_POST['address'],
            $_POST['region'],
            $_POST['floor'],
            $_POST['apartNumber'],
            $_POST['roominess'],
            $_POST['square'],
            $_POST['finishing'],
            $_POST['kitchenSq'],
            $_POST['windows'],
            $_POST['typeWin'],
            $_POST['viewWin'],
            $_POST['bathroom'],
            $_POST['balcony'],
            $_POST['sunWin'],
            $_POST['facilities'],
            $_POST['plate'],
            $_POST['services'],
            $_POST['price'],
            $_POST['description'],
            $_POST['developer'],
            $_POST['dateDone'],
            $_POST['realtor'],
            $images_serialized,
            $_POST['typeAD'],
        );

        
        if ($stmt->execute()) {
            header("Location: success.php");
            exit;
        } else {
            echo "Error executing query: " . $mysqli->error;
        }
        $stmt->close();
    } else {
        echo "Error preparing query: " . $mysqli->error;
    }
} else {
    
    foreach ($errors as $error) {
        echo $error . "<br>";
    }
}

   foreach ($files as $file) {
        $sql .= "('" . $file . "'),";
      }

      $sql = rtrim($sql, ","); 
      $sql .= ";";


  if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $period = $_POST['another'];
  }

   if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $viewWin = $_POST['viewWin'];
  }


  

  
