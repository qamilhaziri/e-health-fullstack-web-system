<?php
require_once('../sessionController.php');
class Analysis{


    function createAnalysisResult(array $info,&$con){
        $result = null;
        $femijaId = null;
        if(isset($info['femijaId']))
            $femijaId= $info['femijaId'];
          
            $stmt = $con->prepare("Insert into analizat(lloji_analize,pacient_id,mjeku_id,
                                konstatim_laboratorik,diagnoza_udhezuese,data_leshimit,femij_id) 
                                values(?, ?, ?, ?, ?, ?,?)");
            $result = $stmt->execute([$info['llojiAnalize'],$info['pacientId'],$_SESSION['doctorID'],$info['konstatimLaboratorik'],
                            $info['diagnozaUdhezuese'],$info['dataLeshimit'],$femijaId]);
                             //tek mjekuId duhet te jete session user ID
        
        if($result){
                http_response_code(201);
                echo "Successfully Created";
        }else{
                http_response_code(500);
                echo "It was not created";
        }
    }



    function getAnalysisResult($id,&$con){
        $stmt = $con->prepare("Select a.*,concat(m.emri,' ',m.mbiemri) Mjeku,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija
                                from analizat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                inner join pacientet p on a.pacient_id = p.pacient_ID  
                                left join femijet f on a.femij_id = f.femij_id 
                                where a.analize_id = ? and a.pacient_id = ?");
        $stmt->execute([$id,$_SESSION['userID']]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);
    }

    function getAllAnalysisResult(&$con, $id){
        $stmt = $con->prepare("Select a.*,
                                m.emri, m.mbiemri, f.emri As FemijEmri, f.mbiemri as FemijMbiemri 
                                from analizat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                left join femijet f on a.femij_id = f.femij_id where a.pacient_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }


      function getAnalysisResultDoctor($id,&$con){
        $stmt = $con->prepare("Select a.*,concat(m.emri,' ',m.mbiemri) Mjeku,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija
                                from analizat a 
                                inner join mjeket m on a.mjeku_id = m.mjeku_id 
                                inner join pacientet p on a.pacient_id = p.pacient_ID  
                                left join femijet f on a.femij_id = f.femij_id 
                                where a.analize_id = ? and a.mjeku_id = ?");
        $stmt->execute([$id,$_SESSION['doctorID']]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);
    }

    function getAllAnalysisResultDoctor(&$con, $id){
        $stmt = $con->prepare("Select a.*,
                                m.emri, m.mbiemri, f.emri As FemijEmri, f.mbiemri as FemijMbiemri 
                                from analizat a 
                                inner join pacientet m on a.pacient_id = m.pacient_ID
                                left join femijet f on a.femij_id = f.femij_id where a.mjeku_id = ?");
        $stmt->execute([$id]);

        $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($result);

    }
}

?>