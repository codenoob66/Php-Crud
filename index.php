<!DOCTYPE html>
<head>
    <link rel="stylesheet" href="css/login.css">
</head>
<html>

<body>
    <h1>Welcome</h1>
    <div>
        <form action="login.php" method="POST">
            <label for="username">Username</label>
            <input type="text" name="username" required>
            <label for="password" required>Password</label>
            <input type="password" name="password">
            <div class="btn-container">
                <input type="submit" value="login">
            </div>
        </form>
        <p class="text-center">Don't have an account? <a href="register.php">Register here</a></p>
    </div>
</body>
</html>