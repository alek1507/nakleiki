<?php
session_start();
include 'temp/bd.php';
if(!empty($_POST)){
    $id_zakaza=($_POST['id_zakaza']);
    $name_tovar=($_POST['name_tovar']);
    $id_user=($_SESSION['id_user']);
    $sql="UPDATE zakazes SET name_tovara='$name_tovar' WHERE id_zakaza='$id_zakaza' and id_user='$id_user'";
    $res=$mysqli->query($sql);
    header('Location:cabinet.php');
    exit;
}
?>