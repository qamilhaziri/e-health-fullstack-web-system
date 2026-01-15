<?php
/* http://localhost/e-health/back-end/analysis/analysisController.php */

header('Content-Type: application/json');
require_once('../database.php');
require_once('../basicFunctions.php');
require_once('../sessionController.php');
require_once('Analysis.php');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);
$analysis = new Analysis();

if($input){
    foreach($input as $data)
        clearInput($data);
}

switch($method){

    case "POST":
        $analysis->createAnalysisResult($input, $con);
        break;

    case "GET":
        if(isset($_GET['id'])){
            $analysis->getAnalysisResult($_GET['id'],$con);
        }
        elseif(isset($_GET['Aid'])){
            $analysis->getAnalysisResultDoctor($_GET['Aid'],$con);
        } 
        elseif(isset($_GET['action'])){
            $analysis->getAllAnalysisResultDoctor($con,$_SESSION['doctorID']);
        }
        else {
            $analysis->getAllAnalysisResult($con,$_SESSION['userID']);
        }
        break;

    default :
        http_response_code(400);
        echo "Bad Request";
}




?>