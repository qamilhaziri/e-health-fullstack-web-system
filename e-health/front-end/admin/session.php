<?php

session_start();

if(!isset($_SESSION['adminID'])){
    header('Location: loginadmin.php');
    exit();
}

?>