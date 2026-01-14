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
    $user = $input['User'];

    checkEmpty($input);

    $stmt = "";

    if($user == 'Patient')
        $stmt = $con->prepare('Select * from pacientet where email = ?');
    if($user == 'Admin')
        $stmt =  $con->prepare('Select * from administratoret where email = ?');

    $stmt->execute([$input['Email']]);

    $result = $stmt->rowCount();

    if($result > 0) {
        $userData = $stmt -> fetchAll(PDO::FETCH_ASSOC);

        if($userData[0]['status'] == 'JoAktive'){
            http_response_code(401);
            echo "No active account";
            exit();
        }

        if(password_verify($input['Password'],$userData[0]['password'])) {
            if($user == 'Patient'){
                $_SESSION['userID'] = $userData[0]['pacient_ID'];  
                echo json_encode(["redirect" => "/e-health/front-end/patient/mainPacient.php"]);
            }
            if($user == 'Admin'){
                $_SESSION['adminID'] = $userData[0]['administratoret_id']; 
                echo json_encode(["redirect" => "/e-health/front-end/admin/mainAdmin.php"]);
            } 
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