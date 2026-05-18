<?php

include "components/core.php";

$delete_id = isset($_POST['delete_id']) ? (int)$_POST['delete_id'] : 0;
$type = isset($_POST['type']) ? $_POST['type'] : '';

if ($type !== 'announcement' && $type !== 'buyad') {
    die("Некорректный тип");
}


if ($type === 'announcement') {
    $stmt = $mysqli->prepare("DELETE FROM announcements WHERE id = ?");
} else {
    $stmt = $mysqli->prepare("DELETE FROM buyad WHERE id = ?");
}

$stmt->bind_param("i", $delete_id);
$stmt->execute();

if ($stmt->affected_rows > 0) {
    $_SESSION['del-buy_success'] = "Объявление удалено";

    
    header("Location: index.php");
    exit;
} else {
    echo "Объявление не найдено или уже удалено.";
}

$stmt->close();

