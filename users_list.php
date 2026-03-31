<?php
$start_users = array('user_01' => 'passWord_0001',
'user_02' => 'passWord_0002',
'user_03' => 'passWord_0003',
'user_04' => 'passWord_0004',
'user_05' => 'passWord_0005',
'user_06' => 'passWord_0006',
'user_07' => 'passWord_0007',
);

$coded_users = array();

foreach ($start_users as $key => $value) {
	$coded_users[$key] = sha1($value);
}

$json = json_encode($coded_users, JSON_UNESCAPED_UNICODE);
file_put_contents(__DIR__ . '/data/users.json', $json);

echo '<html>
  <body>
  <h1>Создание массива пользователей</h1>
  <p>Массив пользователей создан</p>
  </body>
  </html>';