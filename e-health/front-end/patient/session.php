<?php

session_start();

if(!isset($_SESSION['userID'])){
    header('Location: loginPacient.php');
    exit();
}

?>