<?php
session_start();
include 'temp/bd.php';
include 'temp/cap.php';
if(empty($_SESSION['login']) and empty($_SESSION['password'])){
    include 'temp/nav.php';
}else{
    $rol=($_SESSION['rol']);
    if($rol=='клиент'){
        include 'temp/nav_klient.php';
    }elseif($rol=='менеджер'){
        include 'temp/nav_menedjer.php';
    }
}
?>
<h1>Все наши товары:</h1>
<?php
$sql="SELECT * FROM `tovar`";
//var_dump($sql);
$res=$mysqli->query($sql);
foreach($res as $row){
?>
<div class="row row-cols-1 row-cols-md-2 g-3">
  <div class="col">
    <div class="card">
      <img src="img/<?=$row['img']; ?>" class="card-img-top" alt="Наклейки" style="height: 300px; width: 300px">
      <div class="card-body">
        <h5 class="card-title"><?=$row['name_tovar']; ?></h5>
        <p class="card-text">Цена:<?= $row['price'];?> руб. </p>
      </div>
    </div>
  </div>
  <?php
  }
  ?>