<?php
require_once('session.php');
if(!isset($_SESSION['doctor3'])){
    header('Location: logindoctor.php');
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Health System for support of Polyclinics">
    <link rel="stylesheet" href="../assets/style.css">
    <title>E-Health System</title>
</head>

<body style="background-color: #EAF6FF;">
    <div class="wrapperMH">
        <div class="headerMH">
            <img src="../photo/logoHeartWhite.png" alt="logoHeart" width="170px">
            <h2>Cakto Analizë</h2>
            <a href="mainDoctorLab.php">Ballina</a>
            <a style="cursor:pointer;" onclick="history.back()">Kthehu</a>

        </div>

        <div class="containerV">
            <h3>Analizë</h3>
            
            <table id="childTable">
                <tbody>
                    <form id="childForm">
                    <tr><th>Lloji Analizë</th><td ><input id="analize" required></td></tr>
                    <tr><th>Konstatim</th><td><input id="konstatim" required></td></tr>
                    <tr><th>Diagnozë Udhëzuese</th><td><input id="diagnoza"></td></tr>
                    <tr><th>Fëmija</th><td><select id="femija"><option value="">Pa përzgjedhje</option></select></td></tr>
                    <tr><th>Data lëshimit</th><td><input id="data" type="date" required></td></tr>
                    <tr><th style="visibility:hidden;"></th><td><input type="submit" value="RUAJ" class="ruajBtn"></td></tr>
                    </form>
                </tbody>
                
            </table>
           
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
    <script src="script/analysis.js"></script>
</body>

</html>
