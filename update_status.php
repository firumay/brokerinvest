<?php
session_start(); 
include "components/core.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    if (!isset($_POST['ad_id'])) {
        die("Ошибка: не передан идентификатор объявления.");
    }

    $adId = intval($_POST['ad_id']);
    $action = $_POST['action'];

    
    if (!in_array($action, ['approve', 'reject'])) {
        die('Некорректное действие');
    }

    
    $statusName = ($action === 'approve') ? 'Одобрено' : 'Отклонено';

    
    $stmtStatus = $mysqli->prepare("SELECT id FROM statuses WHERE status = ?");
    if (!$stmtStatus) {
        die("Ошибка подготовки запроса: " . $mysqli->error);
    }
    $stmtStatus->bind_param("s", $statusName);
    $stmtStatus->execute();
    $result = $stmtStatus->get_result();

    if ($row = $result->fetch_assoc()) {
        $statusId = intval($row['id']);

        
        $stmtUpdate = $mysqli->prepare("UPDATE announcements SET status_id = ? WHERE id = ?");
        if (!$stmtUpdate) {
            die("Ошибка подготовки запроса: " . $mysqli->error);
        }
        $stmtUpdate->bind_param("ii", $statusId, $adId);
        $stmtUpdate->execute();

        if ($stmtUpdate->affected_rows > 0) {
            
            if ($action === 'approve') {
                $_SESSION['notification-object'] = "Объявление одобрено";
                $_SESSION['notification-type'] = 'success'; 
            } else { 
                $_SESSION['notification-object'] = "Объявление отклонено";
                $_SESSION['notification-type'] = 'reject'; 
            }

            
            if ($action === 'approve' && isset($_POST['realtor_id'])) {
                $realtorId = intval($_POST['realtor_id']);

                if ($realtorId > 0) {
                    
                    $stmtRealtorCheck = $mysqli->prepare("SELECT id FROM realtors WHERE id = ?");
                    if (!$stmtRealtorCheck) {
                        die("Ошибка подготовки запроса: " . $mysqli->error);
                    }
                    $stmtRealtorCheck->bind_param("i", $realtorId);
                    $stmtRealtorCheck->execute();
                    $resRealtor = $stmtRealtorCheck->get_result();

                    if ($resRealtor->num_rows > 0) {
                        
                        $stmtRealtorUpdate = $mysqli->prepare("UPDATE announcements SET realtor_id = ? WHERE id = ?");
                        if (!$stmtRealtorUpdate) {
                            die("Ошибка подготовки запроса: " . $mysqli->error);
                        }
                        $stmtRealtorUpdate->bind_param("ii", $realtorId, $adId);
                        $stmtRealtorUpdate->execute();
                        $stmtRealtorUpdate->close();
                    } else {
                        $_SESSION['notification-object'] .= " Риелтор с таким ID не найден.";
                        $_SESSION['notification-type'] .= '-error'; 
                    }
                    $stmtRealtorCheck->close();
                }
            }

            
            header("Location: profile.php");
            exit;
        } else {
            echo "Ошибка при обновлении объявления.";
        }
        $stmtUpdate->close();
    } else {
        echo "Статус не найден.";
    }
    
    $stmtStatus->close();
}