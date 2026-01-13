<?php 

/* http://localhost/e-health/back-end/loginPatientController.php Login Patient */
session_start();
header('Access-Control-Expose-Headers: Location');
require_once('database.php');
require_once('basicFunctions.php');





$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);

if($method == 'POST'){

    $input['Email'] = htmlspecialchars($input['Email']);
    $input['Password'] = htmlspecialchars($input['Password']);

    checkEmpty($input);

    $stmt = $con->prepare('Select * from pacientet where email = ?');

    $stmt->execute([$input['Email']]);

    $result = $stmt->rowCount();

    if($result > 0) {
        $patient = $stmt -> fetchAll(PDO::FETCH_ASSOC);

        if(password_verify($input['Password'],$patient[0]['password'])) {
            $_SESSION['userID'] = $patient[0]['pacient_ID'];  
         
            
            echo json_encode(["redirect" => "/e-health/front-end/patient/mainPacient.php"]);
            exit();
        }
        else {
            http_response_code(401);
            echo "Wrong Credentials";
        }
    }else {
        http_response_code(401);
        echo "Wrong Credentials";
    }



}




?>