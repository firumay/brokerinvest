<?php

include "components/core.php";

if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);

    
    $stmt = $mysqli->prepare("DELETE FROM newbuildsad WHERE id = ?");
    if ($stmt) {
        $stmt->bind_param("i", $delete_id);
        $stmt->execute();

        if ($stmt->affected_rows > 0) {
            $_SESSION['del-new_success'] = "Объявление удалено";

    
    header("Location: index.php");
    exit;
        } else {
            
            echo "Объявление не найдено или уже удалено.";
        }
        $stmt->close();
    } else {
        echo "Ошибка подготовки запроса: " . $mysqli->error;
    }
} else {
    
    header('Location: index.php');
    exit();
}