<?php

/* http://localhost/e-health/back-end/children/childrencontroller.php */ 

require_once('../database.php');
require_once('../basicFunctions.php');
require_once("../sessionController.php");
require_once('Children.php');


$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);
$children = new Children();

if($input){
foreach($input as $data)
    clearInput($data);
}

switch($method) {
    case 'POST':
        $children->createChild($input, $con);
        break;
    
    case 'GET':
        if(isset($_GET['id'])){
            $children->getChild($_GET['id'], $con);
        }
        elseif(isset($_GET['patientId']))
            $children->getAllChildren($_GET['patientId'],$con);
        else {
            $children->getAllChildren($_SESSION['userID'],$con);
        }
        break;

    case 'PATCH':
        $children->updateChild($input, $_GET['id'], $con);
        break;
    
    default :
        http_response_code(400);
        echo "BAD REQUEST ! ";
}









?>