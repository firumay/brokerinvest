<?php
session_start();
include "components/core.php";



$status_name = "На рассмотрении";

$stmt_status = $mysqli->prepare("SELECT id FROM statuses WHERE status = ?");
if ($stmt_status) {
    $stmt_status->bind_param("s", $status_name);
    $stmt_status->execute();
    $result = $stmt_status->get_result();
    if ($row = $result->fetch_assoc()) {
        $status_id_value = (int)$row['id'];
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
$user_id = (int)$_SESSION['user_id'];


if (empty($_POST['description']) || empty($_POST['realtor'])) {
    die("Пожалуйста, заполните все поля");
}

$description = $_POST['description'];
$realtor_id = (int)$_POST['realtor'];


$sql = "INSERT INTO `reviews` (
    `description`,
    `user_id`,
    `status_id`,
    `realtor_id`
) VALUES (?, ?, ?, ?)";

$stmt = $mysqli->prepare($sql);
if ($stmt) {
    
    $stmt->bind_param(
        "siii",
        $description,
        $user_id,
        $status_id_value,
        $realtor_id
    );

    
    if ($stmt->execute()) {
        
    $_SESSION['review-add'] = "Отзыв отправлен";

    
    header('location: review.php');
    exit;
    } else {
        echo "Ошибка выполнения запроса: " . $mysqli->error;
    }
    $stmt->close();
} else {
    echo "Ошибка подготовки запроса: " . $mysqli->error;
}
