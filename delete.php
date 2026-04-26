<?php
    require 'db.php';

    $ticketNo = htmlspecialchars($_POST['ticketNo']);


    if($_SERVER['REQUEST_METHOD'] === "POST") {
        $sql = "DELETE FROM tickets WHERE ticket_no=:ticketNo";
        $stmt = $conn->prepare($sql);

        $stmt->bindParam(':ticketNo', $ticketNo, PDO::PARAM_STR);
        if($stmt->execute()) {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "something went wrong in deleting the ticket";
        }
        $stmt = null;
        $conn = null;
    }

?>