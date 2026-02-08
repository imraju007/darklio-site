<?php
require_once('../Config.php');
$config = new Config();

unset($_COOKIE['email']);
unset($_COOKIE['password']);
// empty value and expiration one hour before
$res = setcookie('email', '', time() - 3600, "/");
$res = setcookie('password', '', time() - 3600, "/");

header('Location: ' . $config->host. "/login");
exit();
?>