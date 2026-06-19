<?php
session_start();
require_once 'user.php';
User::logout();
header("Location: login.php");
exit;
?>
