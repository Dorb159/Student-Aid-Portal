<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/connection.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/functions.php';


$user_data = check_login($con);



$result = mysqli_query($con, "SELECT * FROM users");

include $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/User-Management/HTML/admin-dashboard.view.php';
?>s