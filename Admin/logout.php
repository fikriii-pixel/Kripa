<?php
session_start();
session_destroy();

setcookie('username', '', time() - 3600, "/");
setcookie('role', '', time() - 3600, "/");
setcookie('id_user', '', time() - 3600, "/");

header("Location:login.php");
exit();
