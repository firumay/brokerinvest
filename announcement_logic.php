<?php
session_start();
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


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $facilities_serialized = !empty($_POST['facilities']) ? serialize($_POST['facilities']) : '';
    $services_serialized = !empty($_POST['services']) ? serialize($_POST['services']) : '';
    $viewWin_serialized = !empty($_POST['viewWin']) ? serialize($_POST['viewWin']) : '';
    $images_serialized = serialize($files);


$status_name = "На рассмотрении";

$stmt_status = $mysqli->prepare("SELECT id FROM statuses WHERE status = ?");
if ($stmt_status) {
    $stmt_status->bind_param("s", $status_name);
    $stmt_status->execute();
    $result = $stmt_status->get_result();
    if ($row = $result->fetch_assoc()) {
        $status_id_value = $row['id'];
    } else {
        die("Статус '$status_name' не найден");
    }
    $stmt_status->close();
} else {
    die("Ошибка подготовки запроса к статусам: " . $mysqli->error);
}


if (!isset($_SESSION['user_id'])) {
    die("Пожалуйста, войдите в систему");
}
$user_id = $_SESSION['user_id'];

    
    $sql = "INSERT INTO `announcements` (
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
        `phoneNumber`, 
        `email`, 
        `fullname`,
        `user_id`,
        `status_id`,
        `realtor_id`,
        `image`
    ) VALUES (
        ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
    )";

    $stmt = $mysqli->prepare($sql);
    if ($stmt) {
        
        $stmt->bind_param(
            "sssssssssssssssssssssssssssssss",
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
            $viewWin_serialized,
            $_POST['bathroom'],
            $_POST['balcony'],
            $_POST['sunWin'],
            $facilities_serialized,
            $_POST['plate'],
            $services_serialized,
            $_POST['price'],
            $_POST['encumbrance'],
            $_POST['description'],
            $_POST['phoneNumber'],
            $_POST['email'],
            $_POST['fullname'],
            $user_id,
            $status_id_value,
            $_POST['realtor'],
            $images_serialized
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

  if ($_SERVER["REQUEST_METHOD"] == "POST"){
    $encumbrance = $_POST['encumbrance'];
  }


  
