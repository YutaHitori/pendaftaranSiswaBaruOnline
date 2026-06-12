<?php
if (basename(__FILE__) == basename($_SERVER['SCRIPT_FILENAME'])) {
    session_start();
    $_SESSION['msg'] = "<h3>WARNING!</h3>Unauthorized";
    header("Location: index.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');

$isLogged = false;
$conn = new mysqli('localhost','root','', 'jwp');

$sql = $conn->prepare("SELECT * FROM `users` WHERE token = ?");
$sql->bind_param('s', $_COOKIE['users']);
$sql->execute();
$result = $sql->get_result();

$row = mysqli_fetch_assoc($result);

if ($row === NULL || isset($_POST['logout'])) {
    $token = $_COOKIE["users"];
	setcookie("users", $token, time() - 3600, "/");
    session_destroy();
    session_start();
    $_SESSION['msg'] = "<h3>Notification!</h3>You had been logged out";
    header("Location: index.php");
    exit;
}

$DBID = $row['user_id'];
$DBNAME = htmlspecialchars($row['name']);
$DBEMAIL = $row['email'];
$DBLEVEL = $row['level'];
$isLogged = true;

$isEnrolled = isset($DBID) ? mysqli_num_rows(mysqli_query($conn, "SELECT * FROM register WHERE user_id = '$DBID'")) > 0 : false;

if (isset($_SESSION['msg'])) {
    echo "<span class='notif'>".$_SESSION['msg']."</span>";
    unset($_SESSION['msg']);
}
?>