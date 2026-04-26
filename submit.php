<?php
require 'db.php';

$ticketNo = htmlspecialchars($_POST['ticketNo']);


if($_SERVER['REQUEST_METHOD'] === "POST") {
    $sql = "INSERT INTO tickets (ticket_no) VALUES (:ticket_no)";
    $stmt = $conn->prepare($sql);
    
    $stmt->bindParam(':ticket_no', $ticketNo, PDO::PARAM_STR);
    if($stmt->execute()) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "error saving ticket";
    }
    $stmt = null;
    $conn = null;
}
?>