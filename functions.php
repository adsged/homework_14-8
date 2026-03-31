<?php

function getUsersList() {
	$json = file_get_contents(__DIR__ . '/data/users.json');
	return(json_decode($json, true));
}

function existsUser($login) {
	$users = getUsersList();
	if(isset($users[$login]))
	{
		return(true);		
	}
	else
	{
		return(false);
	}	
}

function checkPassword($login, $password) {
	$users = getUsersList();
	if(sha1($password) == $users[$login])
	{
		return(true);
	}
	else
	{
		return(false);
	}		
}

function getCurrentUser() {
	session_start(); 	
	if($_SESSION['auth'])
	{
		return($_SESSION['login']);
	}
	else
	{
		return;	
	}	
	
}
function setCurrentUser($username) {
	session_start();         
    // Пишем в сессию информацию о том, что мы авторизовались:
    $_SESSION['auth'] = true; 
    
    // Пишем в сессию логин пользователя
    $_SESSION['login'] = $username;   
    // Пишем в сессию время входа
    $_SESSION['entry_time'] = time();

    return;	
	
}

function logOut() {
	session_start(); 	
	if($_SESSION['auth'])
	{
		$_SESSION['auth'] = false;             
        $_SESSION['login'] = ''; 
        $_SESSION['entry_time'] = 0;
	}
	return;		
}

function getUsersBirthdays() {
	$json = file_get_contents(__DIR__ . '/data/birthday.json');
	return(json_decode($json, true));
}

function getUserBirthday() {
	$birthdays = getUsersBirthdays();
	$login = getCurrentUser();
	if(isset($birthdays[$login]))
	{
		return($birthdays[$login]);		
	}
	else
	{
		return;
	}	
}

  

function personalAction() {
	session_start(); 	
	if($_SESSION['auth'])
	{
		echo '<p><strong>Здравствуйте, уважаемый '.$_SESSION['login'].'!</strong></p>
		<p><a href="/logout.php">Выйти</a></p>';

		if($_SESSION['entry_time'])
		{
			$current_time = time();			
			$sale_limit = 24 * 60 * 60 + $_SESSION['entry_time'];
			if($current_time < $sale_limit)
			{
				$sale_time = $sale_limit - $current_time;
				// Вычисляем часы
			    $hours = floor($sale_time / 3600);
			    // Переводим оставшиеся секунды в минуты
			    $minutes = floor(($sale_time % 3600) / 60);
			    // Возвращаем результат в виде ассоциативного массива
			    $seconds = $sale_time - $hours * 3600 - $minutes * 60;

			    echo '<div class="personal_action">
						<div class="personal_action__img">
							<img src="img/wood-food-basket-pxhere.jpg" alt="Персональная акция">	
						</div>
						<div class="spa-service__text">
							Персональная акция: при заказе сауны аксессуары - бесплатно!
						</div>						
					</div>';

			    

					echo '<div class="personal_sale action-font">До окончания действия персональной акции осталось <br><span class="action_timer">'.$hours.' час. '.$minutes.' мин. '.$seconds.' сек.</span></div>';
			    
			}
		}
	}
	else
	{
		echo '<p><strong>Здравствуйте, уважаемый гость!</strong></p>
		<p>Для получения персональных предложений и скидок <a href="/login.php">введите свой логин и пароль</a></p>';
	}	
	return;	
	
}

function getBirthday() {
	session_start(); 		
	if($_SESSION['auth'])
	{
		$birthday = getUserBirthday();
		if(!$birthday)
		{
			echo '<hr><div class="birthday_block"><p>Введите свою дату рождения и получите подарок от нашего салона:</p>
			<form action="birthday.php" method="post">
	              <input name="birthday" type="text" placeholder="дата рождения">
	              <p class="field_info">дата в формате ДД.ММ.ГГГГ</p>
	              
	              <input name="submit" type="submit" value="Отправить">
	              </form></div>';		
		}
		else
		{			
			$birth_arr = explode('.', $birthday);
			$current_date = new DateTime();
			$current_year = $current_date->format('Y');	
			$current_month = $current_date->format('m');	
			$current_day = $current_date->format('d');	

			$target_str = '';

			if($birth_arr[1] == $current_month)
			{
				if($birth_arr[0] == $current_day)
				{
					echo '<hr><div class="birthday_info"><p class="action-font">Поздравляем с Днем Рождения!</p><p class="action-font">Вам подарок: персональная скидка 5% на все услуги салона.</p></div>';
				}
				elseif($birth_arr[0] > $current_day)
				{
					$target_str = $current_year.'-'.$birth_arr[1].'-'.$birth_arr[0];
				}
				else
				{
					$target_year = $current_year + 1;
					$target_str = $target_year.'-'.$birth_arr[1].'-'.$birth_arr[0];
				}
			}
			elseif($birth_arr[1] > $current_month)
			{
				$target_str = $current_year.'-'.$birth_arr[1].'-'.$birth_arr[0];
			}
			else
			{
				$target_year = $current_year + 1;
					$target_str = $target_year.'-'.$birth_arr[1].'-'.$birth_arr[0];
			}

			if($target_str)
			{
				$target_date = new DateTime($target_str);
				$interval = $target_date->diff($current_date);					
				echo '<hr><div class="birthday_info"><p class="action-font">До Вашего Дня Рождения осталось дней: <span class="action_timer">'.$interval->days.' </span></p></div>';
			}		


		}
		
		
	}
	
	return;	
	
}



?>