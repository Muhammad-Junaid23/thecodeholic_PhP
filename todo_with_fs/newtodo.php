<?php

// echo '<pre>';
// var_dump($_POST);        
// echo '</pre>';

$todoName = $_POST['todo_name'] ?? '';
$todoName = trim($todoName);

if($todoName){
    if(file_exists('todo.json')){
        $json = file_get_contents('todo.json');
        $jsonArrray=json_decode($json,true);
    }else{
        $jsonArrray=[];
    }
    $jsonArrray[$todoName]=['completed'=>false];
    file_put_contents('todo.json',json_encode($jsonArrray,JSON_PRETTY_PRINT));
}

header('Location: index.php');

?>