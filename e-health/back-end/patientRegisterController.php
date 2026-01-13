<?php

/* http://localhost/e-health/back-end/patientRegisterController.php Register Patient */

require_once("database.php");
require_once("basicFunctions.php");

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);

if($method == 'POST') {

    checkEmpty($input);

    checkEmail($input['Email'],$con);

    $password = password_hash($input['Password'], PASSWORD_DEFAULT);

    $stmt = $con->prepare("Insert into pacientet(emri, mbiemri, datelindja, gjinia, email, password) 
                           values (?, ?, ?, ?, ?, ?)");

    $result = $stmt->execute([clearInput($input['Emri']),clearInput($input['Mbiemri']),$input['Datelindja'],
                              $input['Gjinia'],$input['Email'],$password]);

    if($result) {
        $response = http_response_code(201);
        echo "Successfully Created" . " " . $response;

    }else {
        $response = http_response_code(500);
        echo "Internal Server Error";
    
    }
}

function checkEmail($email, &$con) {

    $stmt = $con->prepare("Select email from pacientet where email= ?");
    $stmt->execute([$email]);

    $result = $stmt->rowCount();

    if($result > 0){
        $response = http_response_code(409);
        echo "Email Already Exists";
        exit(); 
    }

}





?>