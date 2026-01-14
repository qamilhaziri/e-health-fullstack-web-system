<?php 

class Repart{




    function getRepart($id, $con){
        $stmt = $con->prepare("Select * from repartet where repart_id = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }

    }

    function getAllRepart($con){
        $stmt = $con->prepare("Select * from repartet");
        $result = $stmt->execute();

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data";
        }
    }

    function createRepart($info, $con){
        $stmt = $con->prepare("Insert into repartet(emri) 
                                values(?)");
        $result = $stmt->execute([$info['emri']]);
        
        if($result)
            echo "Regjistrimi u krijua me sukses.";
        else
            echo "Regjistrimi dështoi. Ju lutemi provoni përsëri.";
    }




    function updateRepart($info, $id, $con){

         $array = $this->createArray($info, $id,$con);

        $query = implode(',',array_keys($array));

      
        $stmt = $con->prepare("Update repartet set $query where repart_id = ? ");
      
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
       

        return $array;
    }

    function deleteRepart($id,$con) {
        $stmt = $con->prepare("update repartet set status = 'JoAktive' where repart_id = ?");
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