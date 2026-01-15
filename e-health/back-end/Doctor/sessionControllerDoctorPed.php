<?php 


session_start();

if(!isset($_SESSION['doctorID'])){
    echo json_encode(["redirect" => "/e-health/front-end/doctor/logindoctor.php"]);
    exit();
}


if(isset($_GET['logout'])){
    unset($_SESSION['doctorID']);
    unset($_SESSION['doctor2']);
    echo json_encode(["redirect" => "/e-health/front-end/doctor/logindoctor.php"]);
    exit();
}


?>