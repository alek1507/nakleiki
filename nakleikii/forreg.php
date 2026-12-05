<?php
session_start();
include 'temp/bd.php';
include 'temp/cap.php';
include 'temp/nav.php';
?>
<h1>Регистрация:</h1>
<form method="POST" action="reg.php">
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Логин</label>
    <input type="type" class="form-control" name="login" required>
  </div>
    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Пароль</label>
    <input type="password" class="form-control" name="password" required>
  </div>
    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Телефон</label>
    <input type="number" class="form-control" name="telefon" required>
  </div>
    <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">E-mail</label>
    <input type="email" class="form-control" name="email" required>
  </div>
  <button type="submit" class="btn btn-primary">Зарегестрироваться</button>
</form>