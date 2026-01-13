<?php

function clearInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);

    return $data;
}

function checkEmpty(array $myarray) {

    array_walk($myarray, function ($element) {

        if(empty($element)){
            http_response_code(400);
            echo "Fill blank fields";
            exit();
        }
        
    });
}


?>

