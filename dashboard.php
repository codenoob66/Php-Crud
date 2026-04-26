<?php
session_start();
require 'db.php';

// Minimal session check: If not logged in, send back to login page
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <title>Dashboard</title>
</head>

<body>
    <div style="display: flex; justify-content: space-between; align-items: center; padding: 0 20px;">
        <p>Logged in as: <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong></p>
        <a href="logout.php">Logout</a>
    </div>

    <div class="input-section">
        <p>Please enter a ticket no. below</p>
        <form action="submit.php" method="post">
            <input type="text" name="ticketNo" placeholder="Ticket #" required>
            <input type="submit" value="Add Ticket">
        </form>
    </div>

    <div class="main-container">
        <h1>Tickets</h1>
        <div class="ticket-main">
            <?php if(isset($conn)) {
            $sql = "SELECT * From tickets";
            $result = $conn->query($sql);

            if($result && $result->rowCount() > 0) {
                $rows = $result->fetchAll();

                foreach($rows as $ticket){
                    echo '<div class="ticket-container">
                            <span class="ticket-no">' . htmlspecialchars($ticket['ticket_no']) . '</span>
                            <form action="delete.php" method="post" style="margin:0;">
                                <input type="hidden" name="ticketNo" value="' . htmlspecialchars($ticket['ticket_no']) . '">
                                <button type="submit" class="delete-btn">delete</button>
                            </form>
                          </div>';
                }
            } else {
                echo "<p>No tickets as of the moment</p>";
            }
        } ?>
        </div>
    </div>
</body>
</html>