<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST['login']) and !empty($_POST['password'])){
    $login=($_POST['login']);
    $password=($_POST['password']);
    $sql="SELECT * FROM `users` WHERE login='$login' and password='$password'";
     $res=$mysqli->query($sql);
     $user=mysqli_fetch_assoc($res);
     if(!empty($user)){
        $_SESSION['id_user']=$user['id_user'];
        $_SESSION['rol']=$user['rol'];
        $_SESSION['login']=$user['login'];
        $_SESSION['password']=$user['password'];
        header('Location:index.php'); 
     }else{
        echo'Неверный логин или пароль.';
     } 
}
?>