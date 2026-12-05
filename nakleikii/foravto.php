<?php
session_start();
include 'temp/bd.php';
include 'temp/cap.php';
include 'temp/nav.php';
?>
<h1>Авторизация:</h1>
<form method="POST" action="avto.php">
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Логин</label>
    <input type="type" class="form-control" name="login" required>
  </div>
    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Пароль</label>
    <input type="password" class="form-control" name="password" required>
  </div>
  <button type="submit" class="btn btn-primary">Авторезироваться</button>
</form>