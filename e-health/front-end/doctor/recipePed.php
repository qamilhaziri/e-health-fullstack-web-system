<?php
require_once('session.php');
if(!isset($_SESSION['doctor2'])){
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
            <h2>Cakto Recetë</h2>
            <a href="mainDoctorPed.php">Ballina</a>
            <a style="cursor:pointer;" onclick="history.back()">Kthehu</a>

        </div>

        <div class="containerV">
            <h3>Recetë</h3>
            
            <table id="childTable">
                <tbody>
                    <form id="childForm">
                    <tr><th>Diagnoza</th><td ><input id="diagnoza" required></td></tr>
                    <tr><th>Terapia</th><td><input id="terapia" required></td></tr>
                    <tr><th>Të tjera</th><td><input id="teTjera"></td></tr>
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
    <script src="script/recipePed.js"></script>
</body>

</html>
