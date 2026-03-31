<?php
require_once("functions.php");
$birthday = isset($_POST['birthday']) ? $_POST['birthday'] : null;

if (null !== $birthday) {

    
    $current_user = getCurrentUser();    
    
    if($current_user)
    {
        $user_birthday = trim(htmlspecialchars(strip_tags($birthday)));
        $data = file_get_contents(__DIR__ . '/data/birthday.json');
        $json_arr = json_decode($data, true);
        $json_arr[$current_user] = $user_birthday;
        $json = json_encode($json_arr, JSON_UNESCAPED_UNICODE);
        file_put_contents(__DIR__ . '/data/birthday.json', $json);        
    }        

}

header("Location: /index.php");  
exit();


?>