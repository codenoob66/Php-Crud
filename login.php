<?php
require 'db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get credentials from the form
    $usernameInput = $_POST['username'];
    $passwordInput = $_POST['password'];

    try {
        // 1. Fetch the user by username
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = :username");
        $stmt->execute(['username' => $usernameInput]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // 2. Verify the password hash
        if ($user && password_verify($passwordInput, $user['password'])) {
            // Success! Store user info in session
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Redirect to dashboard
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Invalid username or password.";
            echo "<br><a href='index.php'>Try again</a>";
        }
    } catch (PDOException $e) {
        echo "Database error: " . $e->getMessage();
    }
}
?>