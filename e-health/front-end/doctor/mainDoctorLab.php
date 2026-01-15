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

<body style="background-color:#EAF6FF ;">
   <div class="wrapper">
    <div class="sideBar">
        <ul>
            <li>
                <a href="medicalHistoryLab.php">Historiku Mjekesor</a>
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
        <div class="homeBox vArdhshme">
        <h3>Vizitat e ardhshme</h3>
         <table class="tabelaRezultate" >
            <thead> <tr><th>Emri</th><th>Mbiemri</th><th>Data e Vizites</th><th></th><th></th></tr> </thead>
             <tbody id="vizita">
            </tbody>
            </table>
        </div>
       
       
        
    </div>

    <div class="footer">
        <p>&copy; E-Health</p>
        <p>Siguri, kujdes dhe akses i lehtësuar.</p>
    </div>

   </div>
   <script src="script/doctorLab.js"></script>
</body>

</html>