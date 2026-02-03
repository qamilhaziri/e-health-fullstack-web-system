<?php 

require_once("../database.php");
require_once("../sessionController.php");

class Appointment {
    

    function createAppointment(array $info,&$con){
        $stmt = $con->prepare("Insert into vizitat(repart_id, pacient_id, mjeku_id, data_vizites, status) 
                               values(?, ?, ?, ?, ?)");
        $result= $stmt->execute([$info['repart_id'],$_SESSION['userID'],$info['MjekuId'],$info['dataVizites'],"Aktive"]);

        if($result){
        http_response_code(201);
        echo "Successfully Created";
        }else{
            http_response_code(500);
            echo "Was not created";
        }

    }

    function getAppointment($id, &$con){
        $stmt = $con->prepare("Select * from vizitat where vizita_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }

    function getAllAppointment(&$con,$id) {
        $stmt = $con->prepare("Select * from vizitat v inner join mjeket m  on v.mjeku_id = m.mjeku_id where v.repart_id = 1 and pacient_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }

    function getAllAppointmentAdmin(&$con) {
        $stmt = $con->prepare("select concat(p.emri,' ', p.mbiemri ) Pacient, CONCAT(m.emri,' ', m.mbiemri) Mjeku, v.data_vizites,v.status   from vizitat v 
                                inner join mjeket m on v.mjeku_id = m.mjeku_id 
                                inner join pacientet p  on v.pacient_id = p.pacient_ID
                                where v.data_vizites > CURRENT_TIME()
                                order by v.data_vizites ");
        $stmt->execute();

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }


    function getAllAppAll(&$con,$id){
        $stmt = $con->prepare("Select * from vizitat v inner join mjeket m  on v.mjeku_id = m.mjeku_id where pacient_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);
    }

    function updateAppointment($id,$status,&$con) {
        $stmt = $con->prepare("Update vizitat set status = ? where vizita_id = ?");
        $result = $stmt->execute([$status,$id]);

        if($result){
            echo "Successfully Updated";
        }else {
            echo "It was not updated";
        }
    }

    function checkIfExists(array $info,&$con){
        $stmt = $con->prepare("Select * from vizitat where mjeku_Id = ? and data_vizites = ? and status = 'Aktive'");
        $stmt->execute([$info['MjekuId'],$info['dataVizites']]);

        $result = $stmt->rowCount();

        if($result > 0){
            http_response_code(409);
            echo "Appointment already exists";
            exit();
        }
    }

    

}





?>