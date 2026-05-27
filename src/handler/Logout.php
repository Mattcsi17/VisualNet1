<?php
session_start();
$logout = $_SESSION["logout"];
session_destroy();
header('Location: '. $logout);
?>