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

<body style="background-color:#EAF6FF ;">
   <div class="wrapper">
    <div class="sideBar">
        <ul>
           
             <li>
                <a href="DoctorRegistration.php">Regjistro Mjek</a>
            </li>
             <li>
                <a href="doctors.php">Mjeket</a>
            </li>
             <li>
                <a href="repartRegistration.php">Regjistro Repart</a>
            </li>
            <li>
                <a href="repartet.php">Repartet</a>
            </li>
             <li>
                <a href="historyApp.php">Vizitat</a>
            </li>
             <li class="logout">
                <a onclick="logout()" style="cursor:pointer;">Log out</a>
            </li>
        </ul>
    </div>

    <div class="header">
        <img src="../photo/logoHeartWhite.png" alt="logoHeart" width="170px" > 

    </div>

    <div class="content">
        <div class="homeBox">
            <h3>Kërko Pacient</h3>
            <form class="kerkoCl"><input type="text" id="kerkoIn" placeholder="Emri"> <input type="submit" id="kerkoBtn" value="Kërko"></form>
             <table class="tabelaRezultate" >
            <thead> <tr><th>Emri</th><th>Mbiemri</th><th>Datelindja</th><th></th><th></th></tr> </thead>
             <tbody id="pat">
            </tbody>
            </table>
           
            
        </div>
       
       
        
    </div>

    <div class="footer">
        <p>&copy; E-Health</p>
        <p>Siguri, kujdes dhe akses i lehtësuar.</p>
    </div>

   </div>
   <script src="script/mainAdmin.js"></script>
</body>

</html>