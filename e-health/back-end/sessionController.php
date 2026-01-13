<?php 

require_once('basicFunctions.php');
session_start();

if(!isset($_SESSION['userID'])){
    echo json_encode(["redirect" => "/e-health/front-end/patient/loginPacient.php"]);
    exit();
}


if(isset($_GET['logout'])){
    session_destroy();
    session_unset();
    setcookie(session_name(),'');
    echo json_encode(["redirect" => "/e-health/front-end/patient/loginPacient.php"]);
    exit();
}


?>