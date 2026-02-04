<!DOCTYPE html>
<html>
<head>
    <title>Student Profile</title>
    <link rel="stylesheet" href="/Student-Aid-Portal/User-Management/CSS/profile.css">
</head>
<body>

<h2>Student Profile</h2>

<p><strong>Full Name:</strong> <?php echo $user['fullname']; ?></p>
<p><strong>SCC ID:</strong> <?php echo $user['s_id']; ?></p>
<p><strong>Mobile:</strong> <?php echo $user['mobile']; ?></p>
<p><strong>Guardian:</strong> <?php echo $user['guardian_name']; ?></p>
<p><strong>Address:</strong> <?php echo $user['address']; ?></p>

<a href="index.php">Back to Dashboard</a>

</body>
</html>