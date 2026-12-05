<?php
session_start();
include 'temp/bd.php';
unset($_SESSION['id_user']);
unset($_SESSION['rol']);
unset($_SESSION['login']);
unset($_SESSION['password']);
header('Location:index.php');
?>