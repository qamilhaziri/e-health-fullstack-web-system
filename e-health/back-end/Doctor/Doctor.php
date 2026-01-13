<?php



class Doctor {

    function getDoctor($id, $con){
        

    }

    function getAllDoctors($con){
        $stmt = $con->prepare("Select mjeku_id , emri, mbiemri, specializimi, orari_punes_fillim
                                ,orari_punes_mbarim,repart_id from mjeket");
        $result = $stmt->execute();

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }
    }

    function createDoctor($info, $con){
        $stmt = $con->prepare("Insert into mjeket(emri, mbiemri, specializimi, numer_telefonit,
                                orari_punes_fillim, orari_punes_mbarim,email, password, repart_id) 
                                values(?, ?, ?, ? , ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$info['Emri'],$info['Mbiemri'], $info['specializimi'],
                        $info['numerTelefonit'],$info['OrariPunesFillim'],$info['OrariPunesMbarim'],
                        $info['Email'],$info['password'],$info['repart']]);
        
        if($result)
            echo "Successfully Created";
        else
            echo "Unsuccessfully operation";
    }

    function updateDoctor($info, $con){

    }

    function login($info,$con){
        
    }
}


?>