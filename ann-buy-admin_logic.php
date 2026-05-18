<?php

include "components/core.php";

$upload_dir = "uploads/buy/"; 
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

if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($errors)) {
    
    $facilities_serialized = !empty($_POST['facilities']) ? serialize($_POST['facilities']) : '';
    $services_serialized = !empty($_POST['services']) ? serialize($_POST['services']) : '';
    $viewwin_serialized = !empty($_POST['viewWin']) ? serialize($_POST['viewWin']) : '';
    $images_serialized = serialize($files);

    
    $sql = "INSERT INTO `buyad` (
        `typeAD`, 
        `view`, 
        `typeES`, 
        `period`, 
        `address`, 
        `region`, 
        `floor`, 
        `apartNumber`, 
        `roominess`, 
        `square`, 
        `repair`, 
        `kitchenSquare`, 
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
        `encumbrance`, 
        `description`, 
        `typeHouse`, 
        `angle`, 
        `image`, 
        `realtor_id`
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    
    $stmt = $mysqli->prepare($sql);
    if ($stmt) {
        
        $stmt->bind_param(
            "ssssssssssssssssssssssssssss",
            $_POST['typeAD'],
            $_POST['view'],
            $_POST['typeES'],
            $_POST['period'],
            $_POST['address'],
            $_POST['region'],
            $_POST['floor'],
            $_POST['apartNumber'],
            $_POST['roominess'],
            $_POST['square'],
            $_POST['repair'],
            $_POST['kitchenSquare'],
            $_POST['windows'],
            $_POST['typeWin'],
            $viewwin_serialized, 
            $_POST['bathroom'],
            $_POST['balcony'],
            $_POST['sunWin'],
            $facilities_serialized, 
            $_POST['plate'],
            $services_serialized, 
            $_POST['price'],
            $_POST['encumbrance'],
            $_POST['description'],
            $_POST['typeHouse'],
            $_POST['angle'],
            $images_serialized,
            $_POST['realtor']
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
    $period = $_POST['period'];
  }

   if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $viewWin = $_POST['viewWin'];
  }


  

  
