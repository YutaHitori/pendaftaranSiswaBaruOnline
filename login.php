<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js" defer></script>
    <title>JWP - Register</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
        <nav>
            <a href="index.php">Home</a>
        </nav>
        <nav>
            <a href='login.php'>Login</a>
            <a href='register.php'>Register</a>
        </nav>
    </header> 
    <div class="scrollview">

<?php
session_start();
if (isset($_COOKIE['users'])) {
    $_SESSION['msg'] = "<h3>WARNING!</h3>You are already logged in";
    header("Location: index.php");
    exit;
}
if (isset($_SESSION['msg'])) {
    echo "<span class='notif'>".$_SESSION['msg']."</span>";
    unset($_SESSION['msg']);
}

$conn = new mysqli('localhost','root','', 'jwp');
$email = '';
$PEM = $EEM = '';

if (isset($_POST['email'])) {
    $email = strtolower($_POST['email']);
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) $EEM = '*invalid email format!';
    else {
        $sql = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $sql->bind_param('s', $email);
        $sql->execute();
        $result = $sql->get_result();

        if (mysqli_num_rows($result) == 0) $EEM = ' *email have not been registered';
        else {
            $row = mysqli_fetch_assoc($result);
            if (password_verify($_POST['password'], $row['password'])) {
                $token = bin2hex(random_bytes(32));
                $sql = "UPDATE `users` SET token='$token' WHERE email = '$email'";
                mysqli_query($conn, $sql);
                setcookie('users', $token, time() + (86400 * 30), "/"); 
                echo <<<HTML
                <script>setTimeout(function () {window.location.href = 'index.php';}, 3000)</script>
                <div class='window elevated'>
                    <h1>Login Successful</h1>
                    <br>
                    <p>You will be redirected shortly.<br><br>If the redirection doesn't happen, <a href="index.php" id='ns'>click here</a> to go to the main menu.</p>
                </div>
HTML;
                $isLogged = true;
            } else $PEM = '*wrong password';
        }
    }  
    if (empty($_POST['email'])) $EEM = '*required';
    if (empty($_POST['password'])) $PEM = '*required'; 
}

include "style.php";
if (!isset($isLogged)) {
    echo <<<HTML
    <form class="window elevated" id=form action='' method='post'>
    <h1>Login</h1>
        <label for="email">email <span id='EEM' class='errMsg'>$EEM</span></label>
        <input type="text" name="email" id="email" value="$email">
        <label for="password">Password <span id='PEM' class='errMsg'>$PEM</span></label>
        <input type="password" name="password" id="password">
        <input type="checkbox" id='showPass'>
        <label for="showPass" class='spanCheck' onclick='showPass(false)'>Show Password<span id='checkIcon'></span></label>
        <input type="submit" value="Log in" onclick='validateLR(event,false)'>
    </form>
HTML;
}
?>

    </div>

    <section id='copyright'><p>Don't Have an Account? <a href="Register.php" id='ns'>Register</a><br>© 2025 Hitori Yuta. All rights reserved.</p></section>
</body>
</html>