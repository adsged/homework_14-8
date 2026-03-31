<?php

$username = isset($_POST['login']) ? $_POST['login'] : null;
$password = isset($_POST['password']) ? $_POST['password'] : null;


if (null !== $username || null !== $password) {

    require_once("functions.php");

    if(existsUser($username))
    {
        if(checkPassword($username, $password))
        {
            setCurrentUser($username);
            header("Location: /index.php");  
            exit();     
        } 
        else
        {
            echo '<html>
                  <body>
                  <h1>Обработка формы авторизации</h1>             
                  <h3>Ошибка пароля</h3>
                  <p>Вы ввели неправильный пароль. Попробуйте еще раз.</p>
                  <p><a href="/login.php">Перейти к форме авторизации</a></p>
                  </body>
                  </html>';
        }   
    }    
    else
    {
       echo '<html>
       <body>
       <h1>Обработка формы авторизации</h1>
       <h3>Пользователь не найден</h3>
       <p>Вы ввели неправильный логин. Попробуйте еще раз.</p>
       <p><a href="/login.php">Перейти к форме авторизации</a></p>
       </body>
       </html>';
    }   
}


?>