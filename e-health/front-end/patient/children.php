<?php 
require_once('session.php');
?>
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
        <img src="../photo/logoHeartWhite.png" alt="logoHeart" width="170px" height="170px"> 
        <h2>Fëmijet</h2>
        <a href="mainPacient.php">Ballina</a>
    </div>
    <div class="contentMH">
       
        <div class="boxMH">
             <h3>Fëmijet</h3>
             <table class="tabelaRezultate tb" >
            <thead> <tr><th>Emri</th><th>Mbiemri</th><th>Datë lindja</th><th></th></tr> </thead>
             <tbody id="femijet">
            </tbody>
            </table>
        </div> <div class="boxMH">
             <h3>Rezultatet</h3>
              <table class="tabelaRezultate tb" >
             <thead>  <tr><th>Lloji Analize</th><th>Fëmija</th><th>Mjeku</th><th>Data e Leshimit</th><th></th></tr></thead>
               <tbody id="rezultate"> 
            </tbody>
            </table>
        </div>
        <div class="boxMH">
             <h3>Anamnezat</h3>
             <table class="tabelaRezultate tb" >
            <thead> <tr><th>Anamneza</th><th>Fëmija</th><th>Mjeku</th><th>Simptoma</th><th></th></tr> </thead>
            <tbody id="anamnesisTb">
            </tbody>
            </table>
        </div>
        <div class="boxMH">
             <h3>Recetat</h3>
             <table class="tabelaRezultate tb" >
            <thead> <tr><th>Mjeku</th><th>Fëmija</th><th>Anamneza</th><th>Diagnoza</th><th></th></tr> </thead>
             <tbody id="recetatTb">
            </tbody>
            </table>
        </div>
    </div>

    <div class="footerMH">
        <p>&copy; E-Health</p>
        <p>Siguri, kujdes dhe akses i lehtësuar.</p>
    </div>
</div>
<script src="script/femija.js"></script>
</body>

</html>
