<?php

/* http://localhost/e-health/back-end/patient/patientController.php */

require_once('../database.php');
require_once('../basicFunctions.php');
require_once('patient.php');
session_start();

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);
$patient = new Patient();

switch($method) {
    case 'GET':
        if(isset($_GET['id']))
            $patient->getPatient($_GET['id'],$con);
        elseif(isset($_GET['me']))
            $patient->getMe($_SESSION['userID'],$con);
        elseif(isset($_GET['accountInfo']))
            $patient->getPatient($_SESSION['userID'],$con);
        elseif($_GET['action'] == "byName" && $_GET['name'] != null)
            $patient->getPatientByName($_GET['name'],$con);
        else
            $patient->getAllPatient($con);
        break;
    
    case 'PATCH':
        if($_GET['action'] == 'delete')
             $patient->deletePatient($_GET['id'],$con);
        else
        $patient->updatePatient($input,$_SESSION['userID'],$con);
        break;
    default:
        http_response_code(400);
        echo "BAD REQUEST";

}



?>