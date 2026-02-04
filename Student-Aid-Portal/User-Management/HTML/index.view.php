<!DOCTYPE html>
<html>
<head>
    <title>Student Dashboard</title>
    <link rel="stylesheet" href="/Student-Aid-Portal/User-Management/CSS/index.css">
</head>
<body>

<div class="container">
    <div class="top-links">
        <a href="profile.php" class="btn">View Profile</a>
        <a href="logout.php" class="btn logout">Logout</a>
    </div>

    <h1>Student Dashboard</h1>

    <div class="student-info">
        <p><strong>Hello, <?php echo $user_data['fullname']; ?></strong></p>
        <p><strong>SCC ID:</strong> <?php echo $user_data['s_id']; ?></p>
        <p><strong>Mobile:</strong> <?php echo $user_data['mobile']; ?></p>
        <p><strong>Guardian:</strong> <?php echo $user_data['guardian_name']; ?></p>
        <p><strong>Address:</strong> <?php echo $user_data['address']; ?></p>
    </div>

    <h2 style="margin-top: 25px; margin-bottom: 15px; color: #333;">Quick Access</h2>
    
    <div class="quick-links">
        <a href="my-grades.php" class="quick-link">📊 View My Grades</a>
        <a href="my-courses.php" class="quick-link">📚 My Courses</a>
        <a href="profile.php" class="quick-link">👤 My Profile</a>
    </div>
</div>

</body>
</html>
