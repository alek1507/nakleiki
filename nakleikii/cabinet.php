<?php
session_start();
include 'temp/bd.php';
include 'temp/cap.php';
include 'temp/nav_klient.php';
?>
<h1>Личный кабинет:</h1>
<table class="table">
  <thead>
    <tr>
      <th scope="col">id заказа</th>
      <th scope="col">id пользователя</th>
      <th scope="col">Название товара</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $id_user=($_SESSION['id_user']);
$sql="SELECT * FROM zakazes WHERE id_user='$id_user'";
$res=$mysqli->query($sql);
foreach($res as $row){
  ?>
    <tr>
      <th scope="row"><?=$row['id_zakaza']?></th>
      <td><?=$row['id_user']?></td>
      <td><?=$row['name_tovara']?></td>
    </tr>
    <?php
    }
    ?>
  </tbody>
</table>
<br>
<h1>Вы хотите изменить заказ?:</h1>
<br>
<form method="POST" action="newtovar.php">
      <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">id_заказа</label>
    <input type="number" class="form-control" name="id_zakaza" required>
  </div>
  <br>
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
  <button type="submit" class="btn btn-primary">Изменить</button>
</form>