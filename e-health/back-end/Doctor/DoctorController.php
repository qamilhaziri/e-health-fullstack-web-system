<?php 
/* http://localhost/e-health/back-end/doctor/doctorcontroller.php */ 
require_once("../database.php");
require_once("../basicFunctions.php");
require_once("Doctor.php");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"),true);
$doctor = new Doctor();

if($input){
    foreach($input as $data)
        clearInput($data);
}

switch($method){

    case "GET":
        $doctor->getAllDoctors($con);
        break;
    case "POST":
        $doctor->createDoctor($input,$con);
        break;
    default :
        http_response_code(400);
        echo "Bad Request";
    
}






?>