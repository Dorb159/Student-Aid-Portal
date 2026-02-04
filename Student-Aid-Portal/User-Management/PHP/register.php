<?php
require_once $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/Functions/connection.php';

function properCase($string) {
    return ucwords(strtolower(trim($string)));
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
 
    // AUTO FORMAT INPUTS
    $fullname      = properCase($_POST['fullname']);       // Delima, Rhexzel Pellerin
    $mobile        = trim($_POST['mobile']);
    $guardian_name = properCase($_POST['guardian_name']);  // Mother / Father
    $address       = strtoupper(trim($_POST['address'])); // ADDRESS CAPS
    $role          = 'student'; // <-- Explicitly set role

    if (!empty($fullname) && !empty($mobile)) {

        // Extract LAST NAME (before comma)
        $lastname = trim(explode(",", $fullname)[0]);

        // Password = Capitalized Lastname (hashed)
        $password = password_hash($lastname, PASSWORD_DEFAULT);

        // Insert student data including role
        $query = "INSERT INTO users (password, fullname, mobile, guardian_name, address, role)
                  VALUES ('$password', '$fullname', '$mobile', '$guardian_name', '$address', '$role')";
        mysqli_query($con, $query);

        // Get auto-increment ID
        $last_id = mysqli_insert_id($con);

        // Generate SCC ID
        $year = date("y");
        $number = str_pad($last_id, 7, "0", STR_PAD_LEFT);
        $s_id = "SCC-$year-$number";

        // Update s_id
        $update = "UPDATE users SET s_id='$s_id' WHERE id='$last_id'";
        mysqli_query($con, $update);

        header("Location: login.php");
        die;
    }
    else {
        echo "Please fill in required fields!";
    }
}

include $_SERVER['DOCUMENT_ROOT'] . '/Student-Aid-Portal/User-Management/HTML/register.view.php';
?>