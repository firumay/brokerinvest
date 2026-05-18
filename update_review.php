<?php
include "components/core.php";
session_start();


if (!isset($_POST['review_id']) || !isset($_POST['action'])) {
    die("Недостаточно данных для выполнения операции.");
}

$review_id = $_POST['review_id'];
$action = $_POST['action'];


if (!is_numeric($review_id)) {
    die("Некорректный идентификатор отзыва.");
}


if ($action === 'approve') {
    $status_id = 2; 
    $_SESSION['review_message'] = "Отзыв одобрен";
    $_SESSION['review_status'] = 'success'; 
} elseif ($action === 'reject') {
    $status_id = 3; 
    $_SESSION['review_message'] = "Отзыв отклонен";
    $_SESSION['review_status'] = 'error'; 
} else {
    die("Недопустимое действие.");
}


$stmt = $mysqli->prepare("UPDATE reviews SET status_id = ? WHERE id = ?");
if (!$stmt) {
    die("Ошибка подготовки запроса: " . $mysqli->error);
}

$stmt->bind_param("ii", $status_id, $review_id);

if ($stmt->execute()) {
    
    header("Location: profile.php");
    exit();
} else {
    echo "Ошибка при обновлении: " . $stmt->error;
}


    