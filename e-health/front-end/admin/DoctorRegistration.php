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
            <h2>Regjistro Mjek</h2>
            <a href="mainAdmin.php">Ballina</a>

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
                    <label class="specializimi">Specializimi</label>
                    <input type="text" id="specializimi" class="specializimi" required>
                </div>
                <div class="boxV">
                    <label class="numri">Numri telefonit</label>
                    <input type="text" id="numri" class="numri" required>
                </div>
                <div class="boxV">
                    <div class="date">
                    <label>Repart</label>
                   <select id="repart" required>
                    <option value="">Zgjedh</option>
                   </select>
                   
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
                    <label>Orari</label>
                    <div class="columnWH">
                        <input type="time" id="orariFill"  name="time" placeholder="" required>
                        <input type="time" id="orariMbar"  name="time"  placeholder="" required>
                    </div>
                </div>

                <div class="coloumnV boxV">
                    <div class="boxV last">
                        <label for="Email">Email</label>
                        <input type="email" id="Email"  required>
                    </div>
                    <div class="boxV">
                        <label for="Password">Password</label>
                        <input type="password" id="Password" required>
                    </div>
                </div>
                <input type="submit" id="btnF" value="Regjistro" style="height: 120px;">
            </form>
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
<script src="script/doctorRegistration.js"></script>
</body>

</html>



