<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST)){
    $login=($_POST['login']);
    $password=($_POST['password']);
    $telefon=($_POST['telefon']);
    $email=($_POST['email']);
    $sql="INSERT INTO `users`(`login`, `password`, `telefon`, `email`, `rol`)
     VALUES ('$login','$password','$telefon','$email','клиент')";
     $res=$mysqli->query($sql);
     header('Location:foravto.php');   
}
?>