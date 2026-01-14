<?php
require_once('session.php');

?>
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
        <img src="../photo/logoHeartWhite.png" alt="logoHeart" width="170px" height="170px"> 
        <h2>Të gjithë Mjekët</h2>
        <a href="mainAdmin.php">Ballina</a>
    </div>
    <div class="contentMH">
       
        <div class="boxMH">
             <h3>Mjekët</h3>
             <table class="tabelaRezultate" >
            <thead> <tr><th>Emri</th><th>Mbiemri</th><th>Specializimi</th><th></th><th></th></tr> </thead>
             <tbody id="vizita">
            </tbody>
            </table>
        </div>
       
    </div>

    <div class="footerMH">
        <p>&copy; E-Health</p>
        <p>Siguri, kujdes dhe akses i lehtësuar.</p>
    </div>
</div>
<script src="script/doctors.js"></script>
</body>

</html>
