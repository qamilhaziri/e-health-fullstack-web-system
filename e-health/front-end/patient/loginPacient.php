<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="E-Health System for support of Polyclinics">
    <link rel="stylesheet" href="../assets/patient.css">
    <title>E-Health System</title>
</head>

<body id="bodyLogin">
    <div id="containerLogin">
        <h3>Pacient Login</h3>
        <p id="paragraf">Mirë se vini. Ju lutemi shkruani email-in dhe fjalëkalimin tuaj.</p>
        <form action="" method="" id="formLogin">
            <div class="boxLogin">
            <input type="text" name="Username" id="email" placeholder="Përdoruesi" required>
            </div>
            <div class="boxLogin last">
            <input type="password" name="password" id="password" placeholder="Fjalëkalimi" required>
            </div>
            <div id="btnDiv">
            <input type="submit" name="button" id="btn" value="Kyçu">
            </div>
            <div class="divL">
            <p class="lContent">Nuk keni një llogari, <a href="register.html">Regjistrohuni tani.</a></p>
            </div>
        </form>
    </div>
    <script src="script/login.js"></script>
</body>

</html>