<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JWP - Admin Panel</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
        <nav>
            <a href="index.php">home</a>
        </nav>
        <nav>
            <h1>Admin Panel</h1>
        </nav>
    </header>

<?php
session_start();

if (isset($_COOKIE['users'])) {
    include "conn.php";
    if ($DBLEVEL !== 'admin') {
        $_SESSION['msg'] = "<h3>WARNING!</h3>You are not an Admin!";
        header("Location: index.php");
        exit;
    } else {
        switch ($sortO = $_GET['sort'] ?? 'newest') {
            case 'newest' :
                $sort = "register_id DESC"; break;    
            case 'oldest' :
                $sort = "register_id ASC"; break;
            case 'namedes' :
                $sort = "full_name DESC"; break;
            case 'nameasc' :
                $sort = "full_name ASC"; break;
            default : $sort = "register_id DESC";
        } 
        switch ($filterO = $_GET['filter'] ?? 'all') {
            case 'pending' :
                $filter = "WHERE status = 'pending'"; break;    
            case 'accepted' :
                $filter = "WHERE status = 'accepted'"; break;
            case 'declined' :
                $filter = "WHERE status = 'declined'"; break;
            case 'alternative' :
                $filter = "WHERE status = 'alternative'"; break;
            default : $filter = "";
        } 

        if (isset($_POST['status'])) {
            $sql = $conn->prepare("UPDATE `register` SET status = ? WHERE register_id = ?");
            $sql->bind_param('si', $_POST['status'], $_POST['id']);
            $sql->execute();
            echo "<span class='notif' id='dn'><h3>Notification!</h3>Stauts Updated Successfully!</span>";
        }

        $rpp = 8;
        $buttonCount = 2;
        $result = mysqli_query($conn, "SELECT * FROM register $filter ORDER BY $sort");
        $pageCount = ceil(mysqli_num_rows($result) / $rpp);
        $pageList = "<input type=radio id='page-f' name=page value='1' form='sortfilter' onchange='this.form.submit()'><label for='page-f' class=jpage style='position: absolute;left: 42px;'><<</label>";
        $list = "";
        $page = ($_GET['page'] ?? 1) >= $pageCount ? $pageCount : ($_GET['page'] ?? 1);

        for ($i = -$buttonCount; $i < $buttonCount + 1; $i++) {
            $p = $page + $i;
            $s = ($i == 0) ? 'checked' : "";
            if ($p < 1 || $p > $pageCount) $pageList .= "<label for='a' class=fpage>a</label>";
            else $pageList .= "<input type=radio id='page-$p' name=page value='$p' form='sortfilter' onchange='this.form.submit()' $s><label for='page-$p' class=page id='n$i'>$p</label>";
        }
        $pageList .= "<input type=radio id='page-l' name=page value='$pageCount' form='sortfilter' onchange='this.form.submit()'><label for='page-l' class=jpage style='position: absolute;right: 42px;'>>></label>";

        $url = $_SERVER['QUERY_STRING'];
        $offset = ($page - 1) * $rpp;
        $count = 0;
        while ($row = mysqli_fetch_assoc($result)) {
            $count++;
            $path = isset(glob("uploads/" . $row['user_id'].".*")[0]) ? (file_exists((glob("uploads/" . $row['user_id'].".*")[0])) ? glob("uploads/" . $row['user_id'].".*")[0] : "uploads/default-avatar.jpg") : "uploads/default-avatar.jpg";
            if ($count > $offset && $count <= $offset + $rpp)
            $list .= "
            <tr>
                <td>".htmlspecialchars($row['full_name'])."</td>
                <td>".$row['gender']."</td>
                <td >".$row['place_of_birth']." /<br>".$row['date_of_birth']."</td>
                <td id='address'>".htmlspecialchars($row['address'])."</td>
                <td id=date>".$row['time_stamp']."</td>
                <td class='photo'><a href='$path' target='_blank' title='Open Image in New Page'><img src='$path'></a></td>
                <td>
                    <form action='admin.php?$url' method='post' onchange='this.submit()'>
                        <select name='status' class='".$row['status']."'>
                            <option value='pending'".($row['status'] == 'pending' ? 'selected' : '').">pending</option>
                            <option value='accepted'".($row['status'] == 'accepted' ? 'selected' : '').">accepted</option>
                            <option value='declined'".($row['status'] == 'declined' ? 'selected' : '').">declined</option>
                            <option value='alternative'".($row['status'] == 'alternative' ? 'selected' : '').">alternative</option>
                        </select>
                        <input name=id value=".$row['register_id']." hidden>
                    </form> 
                </td>
            </tr>";
        }
    }
} else {
    $_SESSION['msg'] = "<h3>WARNING!</h3>You are not logged in";
    header("Location: login.php");
    exit;
}
include "style.php";
?>

<div class='scrollview'>
    <div class='window elevated'>
        <h2>Enrolled Users</h2>

        <form id='sortfilter' action="" method="get" onchange='this.submit()'>
            <div class='overflow'>
                <input type="radio" name="filter" value="all" id='all' <?= $filterO === 'all' ? 'checked': '' ?>>
                <label for="all">all</label>
                <input type="radio" name="filter" value="pending" id='pending' <?= $filterO === 'pending' ? 'checked': '' ?>>
                <label for="pending">pending</label>
                <input type="radio" name="filter" value="accepted" id='accepted' <?= $filterO === 'accepted' ? 'checked': '' ?>>
                <label for="accepted">accepted</label>
                <input type="radio" name="filter" value="declined" id='declined' <?= $filterO === 'declined' ? 'checked': '' ?>>
                <label for="declined">declined</label>
                <input type="radio" name="filter" value="alternative" id='alternative' <?= $filterO === 'alternative' ? 'checked': '' ?>>
                <label for="alternative">alternative</label>
            </div>

            <label for="sort">Sort by:</label>

            <select name="sort" id="sort">
                <option value="newest" <?= $sortO === 'newest' ? 'selected': '' ?>>date (newest)</option>
                <option value="oldest" <?= $sortO === 'oldest' ? 'selected': '' ?>>date (oldest)</option>
                <option value="nameasc" <?= $sortO === 'nameasc' ? 'selected': '' ?>>name (Ascending)</option>
                <option value="namedes" <?= $sortO === 'namedes' ? 'selected': '' ?>>name (Descending)</option>
            </select>   
        </form>

        <div class='overflow'>
            <table border=1>
            <tr>
                <th>Full Name</th>
                <th>Gender</th>
                <th>Place/Date of Birth</th>
                <th>Address</th>
                <th>Enrollment Timestamp</th>
                <th>Photo</th>
                <th>Status</th>
            </tr>
            <?= $list ?>
            </table>
        </div>

        <div id='pageButton'>
            <?= $pageList ?>
        </div>

    </div>

    <div class='window elevated'>
        <a href="export.php" target='_blank' id='export'>Export</a>
    </div>

    <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
</div>
</body>
</html>