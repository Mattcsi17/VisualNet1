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

  if (!isset($_SESSION['loggedin'])) {
  header('Location: login');
  exit;
}

  if (!isset($_SESSION['company'])) {
  header('Location: login');
  exit;
}

   if ($_COOKIE['Login'] == false):
$Message = htmlspecialchars(urlencode("Your session has expired please log in again."));
header("Location: ../../login?Message=".$Message);
elseif ($_COOKIE['Login'] == true):
$value = 'Login';
setcookie("Login", $value, [
    'expires' => time()+3600,
    'path' => '/',
    'domain' => null,
    'secure' => false,
    'httponly' => true,
    'samesite' => 'lax',
]);

endif;

?>