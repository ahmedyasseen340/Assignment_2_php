<?php
session_start();
$valdiates = [
   "password" => [
   "filters" =>
    FILTER_VALIDATE_REGEXP ,
   "errors" => "invalid password" ,
   "my_options" => [
    "options" => ["regexp" => '/[0-9]/'],
 ]
 ],
    "email" =>[
    "filters" => FILTER_VALIDATE_EMAIL,
    "errors" => "invalid email" ,
 ],
 ];
         
if($_SERVER['REQUEST_METHOD'] == "POST"){
  $email = $_POST['email'];
  $password = $_POST['password'];
  
  $errors = [];
  
  foreach($valdiates as $validate_name =>$validate_value){
  
  $value = filter_input(INPUT_POST ,$validate_name ,
  $validate_value['filters'] ,
  $validate_value['my_options']
  
  );
  
  if(empty($_POST[$validate_name])){
      $errors[]  = "You Must Full $validate_name";
  }
  elseif($value == false){
      $errors[] = $validate_value['errors'];
  }
  
  if($errors){
      $_SESSION['errors'] = $errors ;
      header('location:account.php');
      exit();
     
  }
  } 
  $_SESSION['username'] = $username ;
  header('location:allproudct.php'); 
  }