<?php
require_once('session.php');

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
            <h2>Informata</h2>
            <a href="mainPacient.php">Ballina</a>
            <a style="cursor:pointer;" onclick="history.back()">Kthehu</a>

        </div>

        <div class="containerV">
            <h3>Llogaria</h3>
            
            <table id="DoctorTable">
                <tbody>
                    <form id="DoctorForm">
                    <tr><th>Emri</th><td ><input id="emri"></td></tr>
                    <tr><th>Mbiemri</th><td ><input id="mbiemri"></td></tr>
                    <tr><th>Datelindja</th><td><input id="datelindja" type="date"></td></tr>
                    <tr><th>Gjinia</th><td><input id="gjinia"></td></tr>
                    <tr><th>Adresa</th><td><input id="adresa"></td></tr>
                    <tr><th>Numer Telefonit</th><td><input id="numer"></td></tr>
                    <tr><th>Email</th><td><input id="email" readonly></td></tr>
                    <tr><th>Fjalëkalimi i vjeter</th><td><input id="passOld" type="password"></td></tr>
                    <tr><th>Fjalëkalimi i ri</th><td><input id="passNew" type="password"></td></tr>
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
    <script src="script/accountInfo.js"></script>
</body>

</html>
