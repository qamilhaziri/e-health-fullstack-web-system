<?php
require_once('../sessionController.php');

class Recipe {

    function createRecipe(array $info, $con) {
        $femijId = null;
        if(isset($info['femijId']))
            $femijId = $info['femijId'];

        $stmt = $con->prepare('Insert into recetat(pacient_id, mjeku_id, anamneza_id, diagnoza, terapia, te_tjera, femije_id)
                               value(?, ?, ?, ?, ?, ?, ? )');
        
        $result= $stmt->execute([$info['pacientId'],$_SESSION['doctorID'],$info['anamnezaId'],$info['diagnoza'], 
                                 $info['terapia'],$info['teTjera'],$femijId]);

        if($result)
            echo "Successfully created";
        else
            echo "It was not created";
    }

    function getRecipe($id, $con) {
        $stmt = $con->prepare("Select r.*,concat(m.emri,' ',m.mbiemri) Mjeku,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija
                                from recetat r 
                                inner join mjeket m on r.mjeku_id = m.mjeku_id 
                                inner join pacientet p on r.pacient_id = p.pacient_ID  
                                left join femijet f on r.femije_id = f.femij_id 
                                where recete_id = ? and r.pacient_id = ?");

        $result = $stmt->execute([$id,$_SESSION['userID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        } else {
            echo 'Error fetching data !';
        }
    }

    function getAllRecipe($id,$con) {
        $stmt = $con->prepare('Select r.*,m.emri, m.mbiemri, f.emri As FemijEmri, f.mbiemri as FemijMbiemri 
                                from recetat r 
                                inner join mjeket m on r.mjeku_id = m.mjeku_id 
                                left join femijet f on r.femije_id = f.femij_id  
                                where r.pacient_id = ?');
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        } else  echo 'Error fetching data';

    }


     function getRecipeDoctor($id, $con) {
        $stmt = $con->prepare("Select r.*,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija
                                from recetat r 
                                inner join mjeket m on r.mjeku_id = m.mjeku_id 
                                inner join pacientet p on r.pacient_id = p.pacient_ID  
                                left join femijet f on r.femije_id = f.femij_id 
                                where recete_id = ? and r.mjeku_id = ?");

        $result = $stmt->execute([$id,$_SESSION['userID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        } else {
            echo 'Error fetching data !';
        }
    }

    function getAllRecipeDoctor($id,$con) {
        $stmt = $con->prepare('Select r.*,m.emri, m.mbiemri, f.emri As FemijEmri, f.mbiemri as FemijMbiemri 
                                from recetat r 
                                inner join pacientet m on r.pacient_id = m.pacient_ID 
                                left join femijet f on r.femije_id = f.femij_id  
                                where r.mjeku_id = ?');
        $result = $stmt->execute([$id]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        } else  echo 'Error fetching data';

    }

    function getRecipeDoctor2($id, $con) {
        $stmt = $con->prepare("Select r.*,concat(p.emri,' ',p.mbiemri) Pacient  ,concat(f.emri, ' ', f.mbiemri ) Femija,concat(m.emri,' ',m.mbiemri) mj
                                from recetat r 
                                inner join mjeket m on r.mjeku_id = m.mjeku_id 
                                inner join pacientet p on r.pacient_id = p.pacient_ID  
                                left join femijet f on r.femije_id = f.femij_id 
                                where recete_id = ? and r.mjeku_id = ?");

        $result = $stmt->execute([$id,$_SESSION['doctorID']]);

        if($result){
            $getResult = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($getResult);
        } else {
            echo 'Error fetching data !';
        }
    }


}




?>