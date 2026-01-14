<?php
require_once('session.php');

?>
<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Health System for support of Polyclinics">
    <link rel="stylesheet" href="../assets/patient.css">
    <title>E-Health System</title>
</head>

<body style="background-color: #EAF6FF;">
    <div class="wrapperMH">
        <div class="headerMH">
            <img src="../photo/logoHeartWhite.png" alt="logoHeart" width="170px">
            <h2>Informata</h2>
            <a href="mainAdmin.php">Ballina</a>
            <a style="cursor:pointer;" onclick="history.back()">Kthehu</a>

        </div>

        <div class="containerV">
            <h3>Pacient</h3>
            
            <table id="DoctorTable">
                <tbody>
                    <form id="DoctorForm">
                    <tr><th>Emri</th><td ><input id="emri" readonly></td></tr>
                    <tr><th>Mbiemri</th><td ><input id="mbiemri" readonly></td></tr>
                    <tr><th>Datlindja</th><td><input id="date" readonly></td></tr>
                    <tr><th>Gjinia</th><td><input id="gjinia" readonly></td></tr>
                    <tr><th>Adresa</th><td><input id="adresa" readonly></td></tr>
                    <tr><th>Numer telefonit</th><td><input id="numerTelefonit" readonly></td></tr>
                    <tr><th>Email</th><td><input id="email" readonly></td></tr>
                    <tr><th>Koha krijua</th><td><input id="koha" readonly></select></td></tr>
                    </form>
                </tbody>
                
            </table>
           
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
    <script src="script/patientInfo.js"></script>
</body>

</html>
