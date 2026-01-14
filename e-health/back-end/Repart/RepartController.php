<?php 
/* http://localhost/e-health/back-end/repart/repartcontroller.php */ 
require_once("../database.php");
require_once("../basicFunctions.php");
require_once("Repart.php");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents("php://input"),true);
$repart = new Repart();

if($input){
    foreach($input as $data)
        clearInput($data);
}

switch($method){

   case "GET":
        if(isset($_GET['id'])){
            $repart->getRepart($_GET['id'],$con);
        }
        else{
        $repart->getAllRepart($con);
        }
        break;
    case "POST":
        $repart->createRepart($input,$con);
        break;
    case 'PATCH':
        if($_GET['action'] == 'delete')
            $repart->deleteRepart($_GET['id'],$con);
        else
        $repart->updateRepart($input,$_GET['id'],$con);
        break;
    default :
        http_response_code(400);
        echo "Bad Request";
    
}






?>