<?php
session_start();
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/connection.php';

$error = "";

if ($_SERVER['REQUEST_METHOD'] === "POST") {

    if (isset($_POST['s_id'], $_POST['password'])) {

        $s_id = trim($_POST['s_id']);
        $password = trim($_POST['password']);

        if (!empty($s_id) && !empty($password)) {

            $query  = "SELECT * FROM users WHERE s_id = '$s_id' LIMIT 1";
            $result = mysqli_query($con, $query);

            if ($result && mysqli_num_rows($result) === 1) {

                $user = mysqli_fetch_assoc($result);

                if (password_verify($password, $user['password'])) {

                    $_SESSION['user_id']  = $user['id'];
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['s_id']     = $user['s_id'];
                    $_SESSION['role']     = $user['role'];

                    switch ($user['role']) {
                        case 'admin':
                            header("Location: admin-dashboard.php");
                            break;
                        case 'student':
                            header("Location: index.php");
                            break;
                        default:
                            header("Location: index.php");
                    }
                    exit;
                }
            }

            $error = "❌ Invalid SCC ID or Password";

        } else {
            $error = "❌ Please fill in all fields";
        }
    }
}

// Load the view
include $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/User-Management/HTML/login.view.php';
