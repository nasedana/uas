<?php
session_start();

if (isset($_SESSION['username'])) {
    header("Location: muka.html");
    exit();
}


$error_message = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];


    $correct_username = "nasrul";
    $correct_password = "1234";

    if ($username === $correct_username && $password === $correct_password) {
    
        $_SESSION['username'] = $username;

  
        header("Location: menu/muka.html");
        exit();
    } else {
        $error_message = "Username atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel = "stylesheet" href = "style.css">
</head>
<body>

<div class="login-container">
    <h2>Login</h2>


    <?php if (!empty($error_message)): ?>
        <div class="error-message">
            <?php echo $error_message; ?>
        </div>
    <?php endif; ?>


    <form action="login.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <section>
            <label><input type ="checkbox">remember me</label>
    </section>

        <input type="submit" value="Login">
    </form>
</div>

</body>
</html>