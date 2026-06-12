<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="script.js?2" defer></script>
    <title>JWP - Enroll</title>
</head>
<body>
<span id='notif'></span>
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
include "conn.php";
if ($isEnrolled) {
    $_SESSION['msg'] = "<h3>WARNING!</h3>You are already enrolled";
    header("Location: status.php");
    exit;
}

$fullName = $DBNAME;
$birthDate = $birthPlace = $address = $gms = $gfs = '';
$NEM = $GEM = $BDEM = $BPEM = $AEM = $IEM = '';

if (isset($_POST['fullName'])) {
    $fullName = $_POST['fullName'];
    $gender = $_POST['gender'];
    if ($gender == "male") $gms = "selected";
    if ($gender == "female") $gfs = "selected";
    $birthDate = $_POST['birthDate'];
    $birthPlace = $_POST['birthPlace'];
    $address = $_POST['address'];

    if (isset($_FILES["image"])) {
        if ($_FILES['image']['size'] != 0) {
            $IEM = '';
            $finfo = finfo_file(finfo_open(FILEINFO_MIME_TYPE), $_FILES['image']['tmp_name']);
            $errnum = $errmsg = NULL;
            if (!preg_match('/^image\/(png|jpe?g|webp)$/i', $finfo)) {
                $errmsg .= 'Unsupported or Invalid Image File';
                $errnum++;
            }
            if ($_FILES['image']['size'] > 3 * 1024 * 1024) {
                if ($errmsg !== '') $errmsg .= "<br>";
                $errmsg .= 'Image Size is Too Large (max 3MB)';
                $errnum++;
            } 
            $errnum = $errnum > 1 ? "($errnum)" : "";
            if ($errmsg === NULL) {
                foreach (glob("uploads/$DBID.*") as $oldP) unlink($oldP);  
                $target = "uploads/$DBID." . substr($finfo, 6);
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
                    $msg = '<h3>Notification!</h3>Image Updated Successfully!';
                } else $msg = 'Unexpected Error';
            } else $IEM = "$errnum $errmsg";
        } else $IEM = '*Required';
    } 

    if ((empty($fullName))) $NEM = '*Required';
    if (empty($gender)) $GEM = '*Required';
    if (empty($birthDate)) $BDEM = '*Required';
    if (empty($birthPlace)) $BPEM = '*Required';
    if (empty($address)) $AEM = '*Required';

    if (empty($NEM) && empty($GEM) && empty($BDEM) && empty($BPEM) && empty($AEM) && empty($IEM)) {
        $sql1 = $conn->prepare("INSERT INTO register (user_id, full_name, gender, date_of_birth, place_of_birth, address)
        VALUES (?, ?, ?, ?, ?, ?)");
        $sql1->bind_param('isssss', $DBID, $fullName, $gender, $birthDate, $birthPlace, $address);
        $sql1->execute();
        echo <<<HTML
            <script>setTimeout(function () {window.location.href = 'status.php';}, 3000)</script>
            <div class='window elevated'>
                <h1>Enrollment Successful</h1><br>
                <p>You will be redirected shortly.<br><br>If the redirection doesn't happen, <a href="status.php" id='ns'>click here</a> to check your registration status.</p>
            </div>
HTML;
        $isEnrolled = true;
    }
}

include "style.php";
if (!$isEnrolled) {
    echo <<<HTML
    <form class="window elevated" id=form action='' method='post' enctype="multipart/form-data">
        <h1>Enrollment Form</h1>  
        <label for="fullName">Full Name <span id='NEM' class='errMsg'>$NEM</span></label>
        <input type="text" name="fullName" id="fullName" value="$fullName">
        <label for="gender">Gender <span id='GEM' class='errMsg'>$GEM</span></label>
        <select name="gender" id="gender">
            <option value="">-- select option --</option>
            <option value="male" $gms>Male</option>
            <option value="female" $gfs>Female</option>
        </select>
        <label for="birthDate">Date of Birth <span id='BDEM' class='errMsg'>$BDEM</span></label>
        <input type="date" name="birthDate" id="birthDate" value="$birthDate">
        <label for="birthPlace">Place of Birth <span id='BPEM' class='errMsg'>$BPEM</span></label>
        <input type="text" name="birthPlace" id="birthPlace" value="$birthPlace">
        <label for="address">Full Address <span id='AEM' class='errMsg'>$AEM</span></label>
        <input type="text" name="address" id="address" value="$address">
        <div id='previewHover'>
            <p style='padding: 0 0 12px;'>Photo <small>*hover to preview</small></p>
            <input type="file" name="image" id="image" onchange='previewImage(event,this)'>
            <img src="" alt="preview" id='preview'>
            <br>
        </div>
        <input type="submit" value="enroll" onclick='validateForm(event)'>
    </form>
HTML;
}
?>

    <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
</div>
</body>
</html>