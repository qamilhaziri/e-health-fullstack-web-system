<?php 


session_start();

if(!isset($_SESSION['adminID'])){
    echo json_encode(["redirect" => "/e-health/front-end/admin/loginadmin.php"]);
    exit();
}


if(isset($_GET['logout'])){
    unset($_SESSION['adminID']);
    echo json_encode(["redirect" => "/e-health/front-end/admin/loginadmin.php"]);
    exit();
}


?>