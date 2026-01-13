<?php
require_once('../sessionController.php');


class Children {


    function getChild($id, $con){
        $stmt = $con->prepare("Select * from femijet where femij_id = ? and pacient_id = ?");
        $result = $stmt->execute([$id,$_SESSION['userID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data ! ";
        }
    }
    
    function getAllChildren($id,$con){
        $stmt = $con->prepare('Select * from femijet where pacient_id = ?');
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }else {
            http_response_code(404);
            echo "Error fetching data !";
        }
    }

    function createChild(array $info,$con){
        $stmt = $con->prepare("Insert into femijet(pacient_id, emri, mbiemri, datelindja, gjinia, pesha, gjatesia )
                               values (?, ?, ?,?, ?, ?, ?)");
        $result = $stmt->execute([$_SESSION['userID'],$info['emri'],$info['mbiemri'],$info['datelindja'],$info['gjinia'],
                                  $info['pesha'],$info['gjatesia']]);
        
        if($result)
            echo "Succesfully created";
        else
            echo "It was not created"; 

    }
    
    function updateChild(array $info,$id, $con){
        $array = $this->createArray($info);

        $query = implode(',',array_keys($array));

      
        $stmt = $con->prepare("Update femijet set $query where femij_id = ? ");
      /* $stmt->bindValue(':query',$query);
       $stmt->bindValue(':id',$id); */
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

    function createArray(array $info){
        $array = [];

        if(isset($info['emri']) && !empty($info['emri']))
            $array['emri= ?'] = $info['emri'];
        if(isset($info['mbiemri']) && !empty($info['mbiemri']))
          $array['mbiemri= ? '] = $info['mbiemri'];
        if(isset($info['datelindja']) && !empty($info['datelindja']))
           $array['datelindja= ?'] = $info['datelindja'];
        if(isset($info['gjinia']) && !empty($info['gjinia']))
           $array['gjinia= ?'] = $info['gjinia'];
        if(isset($info['imunizimi']) && !empty($info['imunizimi']))
           $array['imunizimi= ?'] = $info['imunizimi'];
        if(isset($info['pesha']) && !empty($info['pesha']))
           $array['pesha= ?'] = $info['pesha'];
        if(isset($info['gjatesia']) && !empty($info['gjatesia']))
            $array['gjatesia= ?'] = $info['gjatesia'];

        return $array;
    }
}

/*
        if(isset($info['emri']) && !empty($info['emri']))
            array_push($array, "emri = '$info[emri]'");
        if(isset($info['mbiemri']) && !empty($info['mbiemri']))
            array_push($array,"mbiemri = '$info[mbiemri]'");
        if(isset($info['datelindja']) && !empty($info['datelindja']))
            array_push($array,"datelindja = '$info[datelindja]'");
        if(isset($info['gjinia']) && !empty($info['gjinia']))
            array_push($array,"gjinia = '$info[gjinia]'");
        if(isset($info['imunizimi']) && !empty($info['imunizimi']))
            array_push($array,"imunizimi = '$info[imunizimi]'");
        if(isset($info['pesha']) && !empty($info['pesha']))
            array_push($array,"pesha = '$info[pesha]'");
        if(isset($info['gjatesia']) && !empty($info['gjatesia']))
            array_push($array,"gjatesia = '$info[gjatesia]'");


*/ 

?>