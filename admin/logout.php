<?php
require_once dirname(__DIR__) . '/inc/bootstrap.php';
clear_remembered_login();
$_SESSION = array();
session_destroy();
header('Location: login.php');
exit;

