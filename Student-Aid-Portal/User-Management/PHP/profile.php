<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/functions.php';


$user = check_login($con);
include $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/User-Management/HTML/profile.view.php';
?>