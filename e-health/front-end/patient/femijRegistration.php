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
            <h2>Regjistro femijë</h2>
            <a href="mainPacient.php">Ballina</a>

        </div>

        <div class="containerV">
            <h3>Shëno të dhënat</h3>
            <form>
                <div class="coloumnV boxV">
                    <div class="boxV">
                        <label for="username">Emri</label>
                        <input type="text" id="username"  required>
                    </div>
                    <div class="boxV">
                        <label for="lastname">Mbiemri</label>
                        <input type="text" id="lastname" required>
                    </div>
                </div>
                <div class="boxV">
                    <label class="parent">Prindër</label>
                    <input type="text" id="parent" class="parentInput"   readonly>
                </div>
                <div class="boxV">
                    <div class="boxDate">
                    <label>Datë lindja</label>
                    <input type="date" id="dateOfBirth">
                    </div>
                </div>
               
                <div class="boxGender">
                    <label>Gjinia</label>
                    <div class="boxGenderOption">
                        <div class="gOption">
                            <input type="radio" id="M" value="M" name="gender"  checked><label for="M">M</label>
                        </div>
                        <div class="gOption">
                            <input type="radio" value="F" name="gender" id="F"><label for="F">F</label>
                        </div>
                    </div>
                </div>
                <div class="boxV">
                    <label>Pesha dhe gjatesia</label>
                    <div class="columnWH">
                        <input type="number" id="weight"  name="weight" placeholder="" required><div class="contKG"><span class="kg">kg</span></div>
                        <input type="number" id="height"  name="height"  placeholder="" required><div class="contCM"><span class="cm">cm</span></div>
                    </div>
                </div>
                <input type="submit" id="btnF" value="Regjistro">
            </form>
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
<script src="script/femijRegistration.js"></script>
</body>

</html>



