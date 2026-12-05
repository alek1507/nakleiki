<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST)){
    $name_tovar=($_POST['name_tovar']);
    $id_user=($_SESSION['id_user']);
    $sql="INSERT INTO `zakazes`(`id_user`, `name_tovara`) 
    VALUES ('$id_user','$name_tovar')";
     $res=$mysqli->query($sql);
     header('Location:cabinet.php');   
}
?>