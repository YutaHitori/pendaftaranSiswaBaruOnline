<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js" defer></script>
    <title>Home</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
        <nav>
            <a href="index.php">home</a>
        </nav>
        <nav>
            <a href='login.php'>login</a>
            <a href='register.php'>register</a>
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
$name = $email = '';
$NEM = $EEM = $PEM = $CPEM = '';

if (isset($_POST['name'])) {
    $name = $_POST['name'];
    $email = strtolower($_POST['email']);

    if (empty($_POST['name'])) $NEM = '*Required';
    if ($_POST['password'] !== $_POST['passwordConfirm']) $PEM = $CPEM = "*password didn't match!";
    if (empty($_POST['password'])) $PEM = '*Required'; 
    if (empty($_POST['passwordConfirm'])) $CPEM = '*Required'; 
    if (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) $EEM = '*invalid email format!';
    if (empty($_POST['email'])) $EEM = '*Required';

    else {
        $sql = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $sql->bind_param('s', $email);
        $sql->execute();
        $result = $sql->get_result();

        if (mysqli_num_rows($result) > 0) $EEM = '*email already existed!';
        if (empty($NEM) && empty($EEM) && empty($PEM) && empty($CPEM)) {
            $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            session_start();
            $_SESSION['verify']['name'] = $name;
            $_SESSION['verify']['email'] = $email;
            $_SESSION['verify']['password'] = $password;
            header("Location: mail.php");
            exit;
        }
    }
}

$rnav = (isset($_COOKIE['users'])) ? "<a href='profile.php'>profile</a>" : "<a href='login.php'>login</a><a href='register.php'>register</a>";
include "style.php";
if (!isset($isLogged)) {
    $rnav = "<a href='profile.php'>profile</a>";   
    echo <<<HTML
    <form class="window elevated" id=form action='' method='post'>
    <h1>Register</h1>
        <label for="name">Username <span id='NEM' class='errMsg'>$NEM</span></label>
        <input type="text" name="name" id="name" value="$name">
        <label for="email">Email <span id='EEM' class='errMsg'>$EEM</span></label>
        <input type="text" name="email" id="email" value="$email">
        <label for="password">Password <span id='PEM' class='errMsg'>$PEM</span></label>
        <input type="password" name="password" id="password">
        <label for="passwordConfirm">Confirm Password <span id='CPEM' class='errMsg'>$CPEM</span></label>
        <input type="password" name="passwordConfirm" id="passwordConfirm">
        <input type="checkbox" id='showPass'>
        <label for="showPass" class='spanCheck' onclick='showPass(true)'>Show Password<span id='checkIcon'></span></label>
        <input type="submit" value="Register" onclick='validateLR(event,true)'>
    </form>
HTML;
}
?>
    
    </div>

    <section id='copyright'><p>Already Have an Account? <a href="login.php" id='ns'>Log In</a><br>© 2025 Hitori Yuta. All rights reserved.</p></section>
</body>
</body>
</html>
    