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
            <h2>Informata mjekësore</h2>
            <a href="mainPacient.php">Ballina</a>
            <a style="cursor:pointer;" onclick="history.back()">Kthehu</a>

        </div>

        <div class="containerV">
            <h3>Femijë</h3>
            
            <table id="childTable">
                <tbody>
                    <form id="childForm">
                    <tr><th>Emri</th><td ><input id="emri"></td></tr>
                    <tr><th>Mbiemri</th><td ><input id="mbiemri"></td></tr>
                    <tr><th>Datëlindja</th><td><input id="datelindja"></td></tr>
                    <tr><th>Gjinia</th><td><input id="gjinia"></td></tr>
                    <tr><th>Imunizimi</th><td><input id="imunizimi"></td></tr>
                    <tr><th>Pesha</th><td><input id="pesha"></td></tr>
                    <tr><th>Gjatesia</th><td><input id="gjatesia"></td></tr>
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
    <script src="script/childInfo.js"></script>
</body>

</html>
