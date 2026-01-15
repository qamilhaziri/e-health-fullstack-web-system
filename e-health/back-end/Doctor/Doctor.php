<?php



class Doctor {

    function getDoctor($id, $con){
        $stmt = $con->prepare("Select r.*, m.mjeku_id ,m.emri EmriM, m.mbiemri ,m.specializimi ,m.numer_telefonit 
                                ,m.orari_punes_fillim ,m.orari_punes_mbarim ,m.gjinia, m.email from mjeket m  
                                inner join repartet r on m.repart_id = r.repart_id where mjeku_id = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }

    }

    

    function getAllDoctors($con){
        $stmt = $con->prepare("Select mjeku_id , emri, mbiemri, specializimi, orari_punes_fillim
                                ,orari_punes_mbarim,repart_id,statusAccount from mjeket");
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
        $this->checkEmail($info['Email'],$con);
        $pass = password_hash($info['password'],PASSWORD_DEFAULT);
        $stmt = $con->prepare("Insert into mjeket(emri, mbiemri, specializimi, numer_telefonit,
                                orari_punes_fillim, orari_punes_mbarim,email, password, repart_id, gjinia) 
                                values(?, ?, ?, ? , ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([$info['Emri'],$info['Mbiemri'], $info['specializimi'],
                        $info['numerTelefonit'],$info['OrariPunesFillim'],$info['OrariPunesMbarim'],
                        $info['Email'],$pass,$info['repart'],$info['gjinia']]);
        
        if($result)
            echo "Successfully Created";
        else
            echo "Unsuccessfully operation";
    }

   

    function login($info,$con){
        
    }
    
    
    function checkEmail($email, &$con) {

    $stmt = $con->prepare("Select email from mjeket where email= ?");
    $stmt->execute([$email]);

    $result = $stmt->rowCount();

    if($result > 0){
        $response = http_response_code(409);
        echo "Email Already Exists";
        exit(); 
    }

    }



    function updateDoctor($info, $id, $con){

         $array = $this->createArray($info, $id,$con);

        $query = implode(',',array_keys($array));

      
        $stmt = $con->prepare("Update mjeket set $query where mjeku_id = ? ");
      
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
        if(isset($info['specializimi']) && !empty($info['specializimi']))
           $array['specializimi= ?'] = $info['specializimi'];
        if(isset($info['gjinia']) && !empty($info['gjinia']))
           $array['gjinia= ?'] = $info['gjinia'];
        if(isset($info['numerTelefonit']) && !empty($info['numerTelefonit']))
           $array['numer_telefonit= ?'] = $info['numerTelefonit'];
        if(isset($info['OrariF']) && !empty($info['OrariF']))
           $array['orari_punes_fillim= ?'] = $info['OrariF'];
         if(isset($info['OrariM']) && !empty($info['OrariM']))
           $array['orari_punes_mbarim= ?'] = $info['OrariM'];
         if(isset($info['Email']) && !empty($info['Email']))
           $array['email= ?'] = $info['Email'];
        if(isset($info['repart']) && !empty($info['repart']))
           $array['repart_id= ?'] = $info['repart'];

        if(isset($info['fjalekalimiVjeter']) && !empty($info['fjalekalimiVjeter'])){
            if(isset($info['fjalekalimiRi']) && !empty($info['fjalekalimiRi'])){
                $stmt= $con->prepare("Select password from mjeket where mjeku_id = ?");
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

    function deleteDoctor($id,$con) {
        $stmt = $con->prepare("update mjeket set statusAccount = 'JoAktive' where mjeku_id = ?");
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

    function getAllAppointment(&$con,$id) {
        $stmt = $con->prepare("Select * from vizitat v inner join pacientet p  on v.pacient_id = p.pacient_ID where mjeku_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }



}



?>