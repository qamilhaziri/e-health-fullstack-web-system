<?php

class Patient {


    function getPatient($id, $con){
        $stmt = $con->prepare("Select pacient_ID,emri,mbiemri,datelindja,gjinia,adresa,numer_telefonit,email,koha_krijua 
                                from pacientet where pacient_ID = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }

    }

    function getPatientByName($name, $con){
        $query = '%' . $name . '%';

        $stmt = $con->prepare("Select pacient_ID,emri,mbiemri,datelindja,gjinia,adresa,numer_telefonit,email,koha_krijua,statusAccount 
                                from pacientet where emri like ? ");
        $result = $stmt->execute([$query]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }

    }



    function getMe($id, $con){
        $stmt = $con->prepare("Select emri,mbiemri from pacientet where pacient_ID = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }

    }

    function getAllPatient($con) {
       $stmt = $con->prepare("Select * from pacientet ");
        $result = $stmt->execute();

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }


    }

    function updatePatient($info, $id, $con){

         $array = $this->createArray($info, $id,$con);

        $query = implode(',',array_keys($array));

      
        $stmt = $con->prepare("Update pacientet set $query where pacient_ID = ? ");
      
        $nr = 1;
        foreach(array_values($array) as $value)
            $stmt->bindValue($nr++,$value);
       
        $stmt->bindValue($nr,$id);

        $result = $stmt->execute();

        if($result) 
           echo "Updated successfully";
        else{
            http_response_code(404);
            echo "Error while updating"; 
        }
    }

    function createArray(array $info, $id, $con){
        $array = [];

       

        if(isset($info['emri']) && !empty($info['emri']))
            $array['emri= ?'] = $info['emri'];
        if(isset($info['mbiemri']) && !empty($info['mbiemri']))
          $array['mbiemri= ? '] = $info['mbiemri'];
        if(isset($info['datelindja']) && !empty($info['datelindja']))
           $array['datelindja= ?'] = $info['datelindja'];
        if(isset($info['gjinia']) && !empty($info['gjinia']))
           $array['gjinia= ?'] = $info['gjinia'];
        if(isset($info['adresa']) && !empty($info['adresa']))
           $array['adresa= ?'] = $info['adresa'];
        if(isset($info['numerTelefonit']) && !empty($info['numerTelefonit']))
           $array['numer_telefonit= ?'] = $info['numerTelefonit'];

        if(isset($info['fjalekalimiVjeter']) && !empty($info['fjalekalimiVjeter'])){
            if(isset($info['fjalekalimiRi']) && !empty($info['fjalekalimiRi'])){
                $stmt= $con->prepare("Select password from pacientet where pacient_ID = ?");
                $result = $stmt->execute([$id]);

                if($result){
                    $arrayPsw = $stmt->fetchAll(PDO::FETCH_ASSOC);

                    $verify = password_verify($info['fjalekalimiVjeter'],$arrayPsw[0]['password']);
                    if($verify){
                        $pswHash = password_hash($info['fjalekalimiRi'],PASSWORD_DEFAULT);
                        $array['password= ?'] = $pswHash;
                    }else{
                        http_response_code(401);
                        echo "Wrong Password";
                        exit();
                    }
                }

            }
        }
            

        return $array;
    }


     function deletePatient($id,$con) {
        $stmt = $con->prepare("update pacientet set statusAccount = 'JoAktive' where pacient_ID = ?");
        $stmt->execute([$id]);

        $result = $stmt->rowCount();

        if($result > 0){
            $response = http_response_code(409);
            echo "Successfully Deleted";
            exit(); 
        }
        else{
            $response = http_response_code(500);
            echo "Error while deleting";
            exit(); 
        }

    }

}


?>