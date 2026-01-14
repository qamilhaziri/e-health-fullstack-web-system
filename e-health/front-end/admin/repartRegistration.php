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
            <h2>Regjistro Repart</h2>
            <a href="mainAdmin.php">Ballina</a>

        </div>

        <div class="containerV">
            <h3>Shëno të dhënat</h3>
            <form>
                <div class="coloumnV boxV">
                    <div class="boxV">
                        <label for="username" style="display:flex; justify-content:center;">Emri</label>
                        <input type="text" id="username" name="username" style="width:350px; display:flex; justify-self:center;" required>
                    </div>
                    
                </div>
                
                <input type="submit" id="btnF" value="Regjistro" style="height:40px;width:150px; ">
            </form>
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
<script src="script/repart.js"></script>
</body>

</html>




