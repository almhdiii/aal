<?php
session_start();

$data = json_decode(file_get_contents("php://input"));

if(isset($data->token)){
    $_SESSION['email'] = "Login Google Berhasil";
}
?>