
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
            <h3>Recetë</h3>
            
            <table>
                <tbody>
                    <tr><th>Pacient</th><td id="pacient"></td></tr>
                    <tr><th>Mjeku</th><td id="mjeku"></td></tr>
                    <tr><th>Anamneza</th><td id="anamneza"></td></tr>
                    <tr><th>Diagnoza</th><td id="diagnoza"></td></tr>
                    <tr><th>Terapia</th><td id="terapia"></td></tr>
                    <tr><th>Të tjera</th><td id="etj"></td></tr>
                </tbody>
            </table>
           
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
    <script src="script/medicalInformation.js"></script>
</body>

</html>
