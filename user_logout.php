<?php
require_once 'user/controllers/AuthController.php';
$auth = new AuthController();
$auth->logout();
header('Location: login.php');
exit;
