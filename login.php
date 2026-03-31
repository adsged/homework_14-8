<?php
session_start();
$auth = isset($_SESSION['auth']) ? $_SESSION['auth'] : null;

if($auth)
{
  header("Location: /index.php");  
  exit();       
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Демо-сайт SPA-салона</title>
  <link rel="stylesheet" href="/css/bootstrap-reboot.min.css">
  <link rel="stylesheet" href="/css/bootstrap-grid.min.css">
  <link rel="stylesheet" href="/css/style.css">
</head>
<body>
  <header class="container">
    <nav>
      <ul class="top-menu">
        <li><a href="/index.php">Главная</a></li>
        <li><a href="/login.php">Войти</a></li>       
      </ul>
    </nav>
  </header>

  <section class="container">
    <div class="row">
      <div class="col-12">
        <h1>Форма входа на сайт</h1>

          <form action="process.php" method="post">
              <input name="login" type="text" placeholder="Логин">
              <input name="password" type="password" placeholder="Пароль">
              <input name="submit" type="submit" value="Войти">
          </form>
          
      </div>
    </div>
  </div> 

  <footer class="container">
    &copy; SPA-салон &laquo;Демо&raquo; 2026
  </footer>

</body>
</html>