<?php

/* http://localhost/e-health/back-end/recipe/recipeController.php */


require_once('../database.php');
require_once('../basicFunctions.php');
require_once('Recipe.php');
require_once('../sessionController.php');

$method = $_SERVER['REQUEST_METHOD'];
$input = json_decode(file_get_contents('php://input'),true);
$recipe = new Recipe();

if($input)
foreach($input as $data)
    clearInput($data);

switch($method){

    case 'POST':
        $recipe->createRecipe($input, $con);
        break;
    
    case 'GET':
        if(isset($_GET['id']))
            $recipe->getRecipe($_GET['id'],$con);
        elseif(isset($_GET['Rid']))
             $recipe->getRecipeDoctor($_GET['Rid'],$con);
         elseif(isset($_GET['Rid2']))
             $recipe->getRecipeDoctor2($_GET['Rid2'],$con);
        elseif(isset($_GET['action']))
            $recipe->getAllRecipeDoctor($_SESSION['doctorID'] ,$con);
        else
            $recipe->getAllRecipe($_SESSION['userID'] ,$con);
        break;
    
    default : 
        http_response_code(400);
        echo "Bad Request";
        
}





?>