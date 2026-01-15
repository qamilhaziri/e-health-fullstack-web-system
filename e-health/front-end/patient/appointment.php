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
            <h2>Cakto një Vizitë</h2>
            <a href="mainPacient.php">Ballina</a>

        </div>

        <div class="containerV">
            <h3>Shëno të dhënat</h3>
            <form>
                <div class="coloumnV boxV">
                    <div class="boxV">
                        <label for="username">Emri</label>
                        <input type="text" id="username"  readonly>
                    </div>
                    <div class="boxV">
                        <label for="lastname">Mbiemri</label>
                        <input type="text" id="lastname" readonly>
                    </div>
                </div>
                <div class="boxSelect boxV">
                    <label for="selectMjeku">Mjeku</label>
                    <select name="Mjeku" id="selectMjeku" required>
                    <option value="">Zgjedh</option>
                    </select>

                </div>
                <div class="dataVizites boxV">
                    <label>Data e vizites</label>
                    <div class="columnDate">
                        <input type="date" id="date" class="date" name="date" required>
                        <input type="time" id="time" class="time" name="time" step="1800" required>
                    </div>
                </div>
                <input type="submit" id="btnV" value="Cakto">
            </form>
        </div>

        <div class="footerMH">
            <p>&copy; E-Health</p>
            <p>Siguri, kujdes dhe akses i lehtësuar.</p>
        </div>
    </div>
    <script src="script/appointment.js"></script>
</body>

</html>



