<?php
session_start();
include 'temp/bd.php';
include 'temp/cap.php';
include 'temp/nav_klient.php';
?>
<h1>Что вы хотите у нас заказать?</h1>
<form method="POST" action="forzakaz.php">
    <select class="form-select" name="name_tovar">
<?php
$sql="SELECT `name_tovar` FROM `tovar`";
$res=$mysqli->query($sql);
 while($row=$res->fetch_assoc()){
    $tovar=($row['name_tovar']);
    ?>
  <option value="<?= $tovar ?>"><?=$tovar ?></option>
<?php
}
?>
</select>
  <button type="submit" class="btn btn-primary">Отправить</button>
</form>