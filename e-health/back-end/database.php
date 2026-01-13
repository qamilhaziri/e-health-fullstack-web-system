<?php 

$name = "root";
$password = "";

try {

$con = new PDO("mysql:host=localhost;dbname=E-Health",$name,$password);

}catch(PDOException $ex){

    echo $ex->getMessage();
}



?>