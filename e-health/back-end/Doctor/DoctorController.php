<?php 
/* http://localhost/e-health/back-end/doctor/doctorcontroller.php */ 
require_once("../database.php");
require_once("../basicFunctions.php");
require_once("Doctor.php");
session_start();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"),true);
$doctor = new Doctor();

if($input){
    foreach($input as $data)
        clearInput($data);
}

switch($method){

    case "GET":
        if(isset($_GET['id'])){
            $doctor->getDoctor($_GET['id'],$con);
        }
        elseif(isset($_GET['app']))
            $doctor->getAllAppointment($con,$_SESSION['doctorID']);
        else{
        $doctor->getAllDoctors($con);
        }
        break;
    case "POST":
        $doctor->createDoctor($input,$con);
        break;
     case 'PATCH':
        if($_GET['action'] == 'delete')
            $doctor->deleteDoctor($_GET['id'],$con);
        else
        $doctor->updateDoctor($input,$_GET['id'],$con);
        break;
    default :
        http_response_code(400);
        echo "Bad Request";
    
}






?>