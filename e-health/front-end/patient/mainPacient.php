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
                <a href="medicalHistory.php">Historiku Mjekesor</a>
            </li>
             <li>
                <a href="appointment.php">Caktoni një vizite</a>
            </li>
             <li>
                <a href="children.php">Femijet</a>
            </li>
             <li>
                <a href="femijRegistration.php">Regjistro Femijet</a>
            </li>
            <li>
                <a href="account.php">Llogaria</a>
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
        <div class="homeBox rezultatet">
            <h3>Rezultatet</h3>
            <table class="tabelaRezultate" >
             <thead>  <tr><th>Lloji Analize</th><th>Mjeku</th><th>Data e Leshimit</th><th></th></tr></thead>
               <tbody id="rezultate"> 
               <tbody>
            </table>
        </div>
        <div class="homeBox vArdhshme">
        <h3>Vizitat e ardhshme</h3>
         <table class="tabelaRezultate" >
            <thead> <tr><th>Repart</th><th>Mjeku</th><th>Data e Vizites</th><th>Status</th><th></th></tr> </thead>
             <tbody id="vizita"><tr><td>Analize e gjakut</td><td>Qamil</td><td>19/01/2025</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" class="anuloBtn">Anulo</button></td></tr>
            </tbody>
            </table>
        </div>
        <div class="homeBox">
            <h3>Vizitat Laboratorike</h3>
              <table class="tabelaRezultate" >
              <table class="tabelaRezultate" >
            <thead> <tr><th>Repart</th><th>Mjeku</th><th>Data e Vizites</th><th>Status</th><th></th></tr> </thead>
             <tbody id="lab"><tr><td>Analize e gjakut</td><td>Qamil</td><td>19/01/2025</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" class="anuloBtn">Anulo</button></td></tr>
            </tbody>
            </table>
            </table>
        </div>
         <div class="homeBox">
            <h3>Vizitat Pediatrike</h3>
             <table class="tabelaRezultate" >
             <table class="tabelaRezultate" >
            <thead> <tr><th>Repart</th><th>Mjeku</th><th>Data e Vizites</th><th>Status</th><th></th></tr> </thead>
             <tbody id="ped"><tr><td>Analize e gjakut</td><td>Qamil</td><td>19/01/2025</td><td><p class="status">Aktive</p></td><td class="anulo"><button type="submit" class="anuloBtn">Anulo</button></td></tr>
            </tbody>
            </table>
            </table>
        </div>
    
    </div>

    <div class="footer">
        <p>&copy; E-Health</p>
        <p>Siguri, kujdes dhe akses i lehtësuar.</p>
    </div>

   </div>
   <script src="script/mainPacient.js"></script>
</body>

</html>