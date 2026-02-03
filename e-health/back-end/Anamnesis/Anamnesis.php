<?php
require_once('../sessionController.php');


class Anamnesis{

    function createAnamnesis(array $info,$con){
        $femijId = null;
        if(isset($info['femijId'])){
            $femijId = $info['femijId'];
        }

        $stmt = $con->prepare('Insert into anamnezat(pacient_id,mjeku_id,simptoma,pershkrim,alergjit,shenja_vitale,femij_id)
                                values(?,?,?,?,?,?,?)');
        $result = $stmt->execute([$info['pacientId'],$_SESSION['doctorID'],$info['simptoma'],$info['pershkrim'],
                        $info['alergjit'],$info['shenjaVitale'],$femijId]);
        
        if($result){
            $id = $con->lastInsertId();
            header('Content-Type: application/json');
            echo json_encode(['id' => $id]);
        }
        else{
            echo "It was not created";
        }
    }

    function getAnamnesis($id,$con){
        $stmt = $con->prepare("Select a.*,concat(m.emri,' ',m.mbiemri) Mjeku,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija
                                from anamnezat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                inner join pacientet p on a.pacient_id = p.pacient_ID  
                                left join femijet f on a.femij_id = f.femij_id  
                                where a.anamneza_id = ? and a.pacient_id = ? ");
        $result = $stmt->execute([$id,$_SESSION['userID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }
        else{
            http_response_code(404);
            echo "Error fetching data !";
        }
    }

    function getAllAnamnesis($id,$con){
        $stmt = $con->prepare("Select a.*,m.emri, m.mbiemri, f.emri As FemijEmri, f.mbiemri as FemijMbiemri 
                                from anamnezat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                left join femijet f on a.femij_id = f.femij_id  
                                where a.pacient_id = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }
        else{
            http_response_code(404);
            echo "Error fetching data !";
        }
    }

     function getAllAnamnesisDoctor($id,$con){
        $stmt = $con->prepare("Select a.*,p.emri, p.mbiemri,f.femij_id, f.emri As FemijEmr, f.mbiemri as FemijMbiemri 
                                from anamnezat a 
                                inner join pacientet p on a.pacient_id = p.pacient_ID 
                                left join femijet f on a.femij_id = f.femij_id  
                                where a.mjeku_id = ?");
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }
        else{
            http_response_code(404);
            echo "Error fetching data !";
        }
    }



    function getAnamnesisDoctor($id,$con){
        $stmt = $con->prepare("Select a.* ,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija,concat(m.emri,' ',m.mbiemri) mj
                                from anamnezat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                inner join pacientet p on a.pacient_id = p.pacient_ID  
                                left join femijet f on a.femij_id = f.femij_id  
                                where a.anamneza_id = ? and a.mjeku_id = ?");
        $result = $stmt->execute([$id,$_SESSION['doctorID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        }
        else{
            http_response_code(404);
            echo "Error fetching data !";
        }
    }
}





?>