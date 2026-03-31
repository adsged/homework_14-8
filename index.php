<?php
session_start(); 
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
				<h1>SPA-салон &laquo;Демо&raquo;</h1>
			</div>
		</div>
	</div>
	<section class="container">
		<div class="row">
			<main class="col-12 col-xl-8">				
				<div class="spa-services">
					<div class="spa-service">
						<div class="spa-service__img">
							<img src="img/flower-food-relax-produce-pxhere.jpg" alt="Физиотерапия">
						</div>
						<div class="spa-service__text">
							Физиотерапия
						</div>						
					</div>
					<div class="spa-service">
						<div class="spa-service__img">
							<img src="img/flower-food-relax-rest-pxhere.com.jpg" alt="Медитации">	
						</div>
						<div class="spa-service__text">
							Медитации
						</div>						
					</div>
					<div class="spa-service">
						<div class="spa-service__img">
							<img src="img/nature-plant-board-pxhere.jpg" alt="Ароматерапия">	
						</div>
						<div class="spa-service__text">
							Ароматерапия
						</div>						
					</div>
					<div class="spa-service">
						<div class="spa-service__img">
							<img src="img/water-light-interior-pxhere.jpg" alt="Сауна">	
						</div>
						<div class="spa-service__text">
							Сауна
						</div>						
					</div>
				</div>

				<div class="spa-action">
					<h2>Акция для всех посетителей нашего салона</h2>
					<div class="spa-action__img">
						<img src="img/woman-leg-relax-pxhere.jpg" alt="Маcсаж">
					</div>
					<div class="spa-action__text">
						Только на этой неделе: при заказе любой уcлуги в нашем салоне вы получаете <span class="action-font">скидку&nbsp;50%</span> на массаж!
					</div>
				</div>				
			</main>	
			<aside class="col-12 col-xl-4">
				<div class="account">
					<?php
					require_once("functions.php");
					personalAction();
					getBirthday();
					?>
				</div>
						
			</aside>
		</div>
	</section>

	<footer class="container">
		&copy; SPA-салон &laquo;Демо&raquo; 2026
	</footer>

</body>
</html>












