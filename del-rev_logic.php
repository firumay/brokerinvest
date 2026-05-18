<?php
include "components/core.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['review_id'])) {
        $reviewId = (int) $_POST['review_id'];

        

        
        $stmt = $mysqli->prepare("DELETE FROM reviews WHERE id = ?");
        if ($stmt) {
            $stmt->bind_param("i", $reviewId);
            $stmt->execute();

            if ($stmt->affected_rows > 0) {
               
    $_SESSION['review_del'] = "Отзыв удален";

    
    header('location: review.php');
    exit;
            } else {
                echo "Отзыв не найден или уже удален.";
            }
            $stmt->close();
        } else {
            echo "Ошибка подготовки запроса.";
        }
    } else {
        echo "ID отзыва не передан.";
    }
} else {
    
    header("Location: review.php");
    exit;
}