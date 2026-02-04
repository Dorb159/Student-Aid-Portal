<?php
// functions.php - Integrated with Grading System

// Session timeout (10 minutes)
define("SESSION_TIMEOUT", 600);

function check_login($con)
{
    if (isset($_SESSION['user_id'])) {

        // Auto logout after inactivity
        if (isset($_SESSION['LAST_ACTIVITY']) &&
            (time() - $_SESSION['LAST_ACTIVITY'] > SESSION_TIMEOUT)) {

            session_unset();
            session_destroy();
            header("Location: login.php");
            exit;
        }

        // Update last activity time
        $_SESSION['LAST_ACTIVITY'] = time();

        $id = $_SESSION['user_id'];
        $query = "SELECT * FROM users WHERE id = '$id' LIMIT 1";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) == 1) {
            return mysqli_fetch_assoc($result);
        }
    }

    // Not logged in → redirect
    header("Location: login.php");
    exit;
}

// Helper function to calculate letter grade
function calculateLetterGrade($numericGrade) {
    if ($numericGrade >= 97) return '1.00';
    elseif ($numericGrade >= 94) return '1.25';
    elseif ($numericGrade >= 91) return '1.50';
    elseif ($numericGrade >= 88) return '1.75';
    elseif ($numericGrade >= 85) return '2.00';
    elseif ($numericGrade >= 82) return '2.25';
    elseif ($numericGrade >= 79) return '2.50';
    elseif ($numericGrade >= 76) return '2.75';
    elseif ($numericGrade >= 75) return '3.00';
    else return '5.00'; // Failed
}

// Helper function to get remarks
function getRemarks($letterGrade) {
    return ($letterGrade != '5.00') ? 'Passed' : 'Failed';
}

// Helper function to calculate GPA
function calculateGPA($courses) {
    $totalPoints = 0;
    $totalUnits = 0;
    foreach ($courses as $course) {
        if ($course['letter_grade']) {
            $totalPoints += floatval($course['letter_grade']) * $course['units'];
            $totalUnits += $course['units'];
        }
    }
    return $totalUnits > 0 ? $totalPoints / $totalUnits : 0;
}

// Helper function for proper case formatting
function properCase($string) {
    return ucwords(strtolower(trim($string)));
}
?>
