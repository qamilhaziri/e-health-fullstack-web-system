<?php 
require_once("../database.php");
require_once("../sessionController.php");
require_once('Appointment.php');

class PediatricAppointment extends Appointment {

    function getAllAppointment(&$con,$id) {
        $stmt = $con->prepare("Select * from vizitat v inner join mjeket m  on v.mjeku_id = m.mjeku_id where v.repart_id = 2 and pacient_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);
    }

    function createAppointment(array $info,&$con){
        $stmt = $con->prepare("Insert into vizitat(repart_id, pacient_id, mjeku_id, data_vizites, status) 
                               values(?, ?, ?, ?, ?)");
        $result= $stmt->execute([2,$_SESSION['userID'],$info['MjekuId'],$info['dataVizites'],"Aktive"]);

        if($result){
        http_response_code(201);
        echo "Successfully Created";
        }else{
            http_response_code(500);
            echo "Was not created";
        }

    }

}



?>