<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JWP - Profile</title>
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
if (!isset($_COOKIE['users'])) {
    session_start();
    $_SESSION['msg'] = "<h3>WARNING!</h3>You are not logged in";
    header("Location: login.php");
    exit;
}

include "conn.php";
include "style.php";

$profilerow = ["Name" => $DBNAME, "Email" => $DBEMAIL, "Level" => $DBLEVEL == "admin" ? "<a href='admin.php' id=ns>admin</a>" : $DBLEVEL];

echo "<div class='window elevated statprof'><h1>Pendaftaran Siswa Baru Online</h1><br><table>";
foreach ($profilerow as $k => $v) {
    $statcol = "";
    if ($k == 'status') {
        $col = ['diterima' => "green",'cadangan' => "yellow",'tidak diterima' => "red",'pending' => "orange"];
        $statcol = " style='color:".$col[$v].";'";
    }
    echo "<tr>
        <td><b>• ".ucwords($k)." :</b></td>
        <td$statcol>$v</td>
    </tr>";
}
echo "</table></div>";
if (isset($msg)) echo "<span class='notif' id='dn'>$msg</span>";
?>

        <form action="" method='post' id='logout' class='window elevated'>
            <input type="submit" value='logout' name='logout'>
        </form>

        <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
    </div>
    
</body>
</html>