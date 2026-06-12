<style>
    .a { background: #7BD3EA; }
    .b { background: #F6F7C4; }
    .pending { background: #eecda1; color: #805100; }
    .accepted { background: #A1EEBD; color: #00803f; }
    .declined { background: #F6D6D6; color: #800000; }
    .alternative { background: #7b88ea; color: #001180; }
</style>
<table border='1'>
    <tr>
        <th class=a>Reg ID</th>
        <th class=a>Full Name</th>
        <th class=a>Gender</th>
        <th class=a>Place / Date of Birth</th>
        <th class=a>Address</th>
        <th class=a>Enrollment Timestamp</th>
        <th class=a>Photo</th>
        <th class=a>Status</th>
    </tr>
<?php
if (isset($_COOKIE['users'])) {
    include "conn.php";
    if ($DBLEVEL === 'admin') {
        $conn = new mysqli('localhost','root','', 'jwp');

        date_default_timezone_set('Asia/Jakarta');

        header('Content-Type: application/vnd-ms-excel');
        header('Content-Disposition: attachment; filename="Data Pendaftaran Siswa Online ('.date('Y-m-d H;i;s').').xls"');

        $result = mysqli_query($conn, "SELECT * FROM register");

        while ($row = mysqli_fetch_assoc($result)) {
            $path = $_SERVER['HTTP_HOST'] . str_replace('export.php', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)) . "uploads/" . (glob($row['user_id'].".*")[0] ?? "default-avatar.jpg");
            echo "<tr>
                <td class=b>".$row['register_id']."</td>
                <td class=b>".htmlspecialchars($row['full_name'])."</td>
                <td class=b>".$row['gender']."</td>
                <td class=b>".$row['place_of_birth']." / ".$row['date_of_birth']."</td>
                <td class=b id='address'>".htmlspecialchars($row['address'])."</td>
                <td class=b>".$row['time_stamp']."</td>
                <td class=b>".$path."</td>
                <td class=".$row['status'].">".$row['status']."</td>
            </tr>";
        }
        exit;
    }
}

session_start();
$_SESSION['msg'] = "<h3>WARNING!</h3>Unauthorized";
header("Location: index.php");
exit;
?>
</table>