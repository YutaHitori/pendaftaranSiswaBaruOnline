<?php 
session_start();
include "style.php"; 
if (isset($_SESSION['msg'])) {
    echo "<span class='notif'>".$_SESSION['msg']."</span>";
    unset($_SESSION['msg']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JWP - Home</title>
</head>
<body>
    <header>
        <img src="felix.gif" id=icon>
        <nav>
            <a href="index.php">Home</a>
            <?= (isset($_COOKIE['users'])) ? "<a href='status.php'>Status</a>" : "" ?>
        </nav>
        <nav>
            <?= (isset($_COOKIE['users'])) ? "<a href='profile.php'>Profile</a>" : "<a href='login.php'>Login</a><a href='register.php'>Register</a>" ?>
        </nav>
    </header> 
    <div class="scrollview">
        <div class='window' style='padding:128px 24px;'>
            <h1>Pendaftaran Siswa Baru Online</h1>
                <?php
                if (isset($_COOKIE['users'])) {
                    include "conn.php";
                    if (!$isEnrolled) echo "<a href='enroll.php' class='center-block Abutton'>Enroll</a>";
                    else echo "<a href='status.php' class='center-block Abutton'>Check my Status</a>";
                } else echo "<div class='center-block'><a href='login.php' class='Abutton'>Login</a><a href='register.php' class='Abutton'>Register</a></div>";
                ?>
        </div>
        
        <div class="window">
            <h3><strong>Apa Itu Jurusan RPL?</strong></h3>
            <p>Apa Itu Jurusan RPL? RPL (Rekayasa Perangkat Lunak) di SMK mempelajari pengembangan perangkat lunak: pembuatan, pemeliharaan, manajemen tim dan kualitas. Meliputi pembuatan website, aplikasi, game, dan pemrograman dengan berbagai bahasa. Intinya fokus pada Coding, Desain, dan Algoritma.</p>
            <br>
            <h3><strong>Mata Pelajaran RPL</strong></h3>
            <ul>
                <li>Web Dinamis</li>
                <li>Pemrograman Berorientasi Objek (PBO)</li>
                <li>Pemrograman Desktop</li>
                <li>Basis Data</li>
                <li>Pemrograman Dasar</li>
                <li>Pemodelan Perangkat Lunak</li>
                <li>Coding (Pascal, Java, C, PHP/MySQL, dll.)</li>
                <li>Desain (Photoshop, Corel Draw, web design)</li>
                <li>Algoritma</li>
                <li>Teknik Elektronika</li>
            </ul>
            <br>
            <h3><strong>Keunggulan</strong></h3>
            <ul>
                <li>Siap Kerja</li>
                <li>Memahami Komputer</li>
                <li>Tugas Fleksibel</li>
                <li>Mudah Melanjutkan Kuliah</li>
            </ul>
            <br>
            <h3><strong>Peluang Kerja</strong></h3>
            <ul>
                <li>Developer IT</li>
                <li>Programmer</li>
                <li>IT Konsultan</li>
                <li>System Analyst</li>
                <li>Database Engineer</li>
                <li>Web Engineer</li>
                <li>Game Developer</li>
                <li>Data Communication Engineer</li>
                <li>Intelligent System Developer</li>
                <li>Software Tester</li>
            </ul>
            <br>
            <h3><strong>Kesimpulan:</strong></h3>
            <br>
            <p>RPL kompleks namun menawarkan keunggulan dan prospek kerja baik di era digital.</p>
        </div>
        
        <div id="copyright"><p>&copy; 2025 Hitori Yuta. All rights reserved.</p></div>
    </div>
</body>
</html>