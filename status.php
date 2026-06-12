<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JWP - Status</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
        <nav>
            <a href="index.php">Home</a>
            <a href='status.php'>Status</a>
        </nav>
        <nav>
            <a href='profile.php'>Profile</a>
        </nav>
    </header>
    <div class="scrollview">

<?php 
session_start();
if (!isset($_COOKIE['users'])) {
    $_SESSION['msg'] = "<h3>WARNING!</h3>You are not logged in";
    header("Location: login.php");
    exit;
}
if (isset($_SESSION['msg'])) {
    echo "<span class='notif'>".$_SESSION['msg']."</span>";
    unset($_SESSION['msg']);
}

include "conn.php";
include "style.php";

$result = mysqli_query($conn,"SELECT full_name AS 'full name', gender, date_of_birth AS 'date of birth', place_of_birth AS 'place of birth', address, status FROM register WHERE user_id = '$DBID'");

if (mysqli_num_rows($result) > 0) {
$enrow = mysqli_fetch_assoc($result);
$path = glob("uploads/$DBID.*")[0] ?? "uploads/default-avatar.jpg";
echo "<div class='window elevated statprof'><h1>Pendaftaran Siswa Baru Online</h1><br><table>";
    
foreach ($enrow as $k => $v) {
    $statcol = ($k == 'status') ? " class='$v'" : '';
    echo "<tr>
        <td><b>• ".ucwords($k)." :</b></td>
        <td$statcol>".htmlspecialchars($v)."</td>
    </tr>";
}

echo "<tr><td colspan='2'><br><img src='$path' alt=''></td></tr>
    </table></div>";
} else echo "<div class='window elevated'><h2><br>No enrollment data found!</h2><p>Please complete your <a href='enroll.php'>enrollment form</a> first.</p></div>";
if (isset($msg)) echo "<span class='notif' id='dn'>$msg</span>";
?>

        <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
    </div>
</body>
</html>