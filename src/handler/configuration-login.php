<?php

$secure = false;
$httponly = true;
$samesite = 'lax';
$maxlifetime = time()+3600;

session_set_cookie_params([
            'lifetime' => $maxlifetime,
            'path' => '/',
            'domain' => $_SERVER['HTTP_HOST'],
            'secure' => $secure,
            'httponly' => $httponly,
            'samesite' => $samesite
        ]);


session_start();


if(isset($_POST['company']))
{

    $_SESSION["company"] = $_POST['company'];


if(isset($_POST['loginmsg']))
{

    $_SESSION["loginmsg"] = $_POST['loginmsg'];
}

}

if(isset($_POST['logout']))
{

    $_SESSION["logout"] = $_POST['logout'];
}
?>