<?php

session_start();

if(!isset($_SESSION['doctorID'])){
    header('Location: logindoctor.php');
    exit();
}

?>