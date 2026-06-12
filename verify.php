<?php
$token = $_GET['token'] ?? '';
$CEM = '';
session_start();
if (!isset($_SESSION['verify'])) {
    $_SESSION['msg'] = "<h3>WARNING!</h3>Code expired, please try again (2)";
    header("Location: register.php");
    exit;
}
else {    
echo <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
    </header>
    <div class='scrollview'>
HTML;
if (!empty($token)) {
    $conn = new mysqli('localhost','root','', 'jwp');
    if ($token === $_SESSION['verify']['token']) {
        $name = $_SESSION['verify']['name'];
        $email = $_SESSION['verify']['email'];
        $pass = $_SESSION['verify']['password'];  
        $token = bin2hex(random_bytes(32));
        $sql1 = $conn->prepare("INSERT INTO users (name, email, password, token)
        VALUES (?, ?, ?, ?)");
        $sql1->bind_param('ssss', $name, $email, $pass, $token);
        $sql1->execute();
        setcookie('users', $token , time() + (86400 * 30), "/"); 
        echo <<<HTML
            <script>setTimeout(function () {window.location.href = 'index.php';}, 3000)</script>
            <div class='window elevated'>
                <h1>Registration Successful</h1><br>
                <p>You will be redirected shortly.<br><br>If the redirection doesn't happen, <a href="index.php" id='ns'>click here</a> to go to the main menu.</p>
            </div>
HTML;
        $isLogged = true;
        unset($_SESSION['verify']);
    } else $CEM = '*Invalid verification code!';
}

if (!isset($isLogged)) {
    echo <<<HTML
    <div class="window elevated" id='center'>
        <h1>a verification code has been sent to your email!</h1>
        <br>
        <form action="" method="get" id=verify>
            <label for="token">Enter verification code: <span id='NEM' class='errMsg'>$CEM</span></label><br>
            <div>
                <input type="text" id="token" name="token">
                <input type="submit" value="Verify">
            </div>
        </form>
    </div>
HTML;
}
include "style.php";
} 
?>
    <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
</div>
</body>
</html>