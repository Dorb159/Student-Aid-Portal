<?php 
session_start();

require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/functions.php';

$user_data = check_login($con);
// Load the view
include $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/User-Management/HTML/index.view.php';
?>
