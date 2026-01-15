<?php

/* http://localhost/e-health/back-end/anamnesis/anamnesisController.php */

require_once('../database.php');
require_once('../sessionController.php');
require_once('../basicFunctions.php');
require_once('Anamnesis.php');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);
$anamnesis = new Anamnesis();

if($input)
foreach($input as $data)
    clearInput($data);

switch($method){
    case "POST": 
        $anamnesis->createAnamnesis($input,$con);
        break;
    
    case "GET":
        if(isset($_GET['id']))
            $anamnesis->getAnamnesis($_GET['id'],$con);
        elseif(isset($_GET['Aid']))
            $anamnesis->getAnamnesisDoctor($_GET['Aid'],$con);
        elseif(isset($_GET['action']))
            $anamnesis->getAllAnamnesisDoctor($_SESSION['doctorID'],$con);
        else{
            $anamnesis->getAllAnamnesis($_SESSION['userID'],$con);
        }
        break;
        
    default : 
        http_response_code(400);
        echo "Bad Request";

}

?>