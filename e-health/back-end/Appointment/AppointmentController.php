<?php
/* http://localhost/e-health/back-end/appointment/AppointmentController.php Appointment */

require_once("../basicFunctions.php");
require_once("../sessionController.php");
require_once("Appointment.php");
require_once("PediatricAppointment.php");
require_once("LaboratoryAppointment.php");

$method = $_SERVER["REQUEST_METHOD"];
$input = json_decode(file_get_contents("php://input"),true);

$appointment = new Appointment();

if(isset($_GET['repartId'])){
    if($_GET['repartId'] == 2){
        $appointment = new PediatricAppointment();
    }
    elseif($_GET['repartId'] == 3)
       $appointment = new LaboratoryAppointment();
    elseif($_GET['repartId'] == 'all'){
        $appointment->getAllAppAll($con,$_SESSION['userID']);
        exit();
    }

}


if($input){
checkEmpty($input);
}

switch($method){
    case "GET":
        if(isset($_GET['id'])){
            $appointment->getAppointment($_GET['id'],$con);
        }
        elseif(isset($_GET['adminAll'])){
            $appointment->getAllAppointmentAdmin($con);
        }
        else{
            $appointment->getAllAppointment($con,$_SESSION['userID']);
        }
        break;
    case "POST":
        clearInput($input['MjekuId']);
        clearInput($input['dataVizites']);
        $appointment->checkIfExists($input,$con);
        $appointment->createAppointment($input, $con);
        break;
    case "PATCH":
        clearInput($input['status']);
        clearInput($input['vizitaId']);
        $appointment->updateAppointment($input['vizitaId'],$input['status'],$con);
        break;
    default:
        http_response_code(400);
        echo("Bad Request");
}




?>