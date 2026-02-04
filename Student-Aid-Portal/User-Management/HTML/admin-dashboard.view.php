<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="/Student-Aid-Portal/User-Management/CSS/admin-dashboard.css">
<html>
<head>

<div class="container">
    <div class="top-links">
        <a href="profile.php" class="btn">View Profile</a> 
        <a href="logout.php" class="btn logout">Logout</a>
    </div>

    <h1>Admin Dashboard</h1>

    <div class="admin-info">
        <p><strong>Hello, <?php echo $user_data['fullname']; ?></strong></p>
        <p><strong>SCC ID:</strong> <?php echo $user_data['s_id']; ?></p>
        <p><strong>Mobile:</strong> <?php echo $user_data['mobile']; ?></p>
        <p><strong>Role:</strong> Administrator</p>
    </div>

    <h2 style="margin-top: 25px; margin-bottom: 15px; color: #333;">System Management</h2>
    
    <div class="management-grid">
        <a href="manage-students.php" class="management-card">
            <div class="icon">👨‍🎓</div>
            <h3>Students</h3>
            <p>Manage student records</p>
        </a>
        
        <a href="manage-courses.php" class="management-card">
            <div class="icon">📚</div>
            <h3>Courses</h3>
            <p>Manage course catalog</p>
        </a>
        
        <a href="manage-enrollments.php" class="management-card">
            <div class="icon">📝</div>
            <h3>Enrollments</h3>
            <p>Enroll students in courses</p>
        </a>
        
        <a href="manage-grades.php" class="management-card">
            <div class="icon">📊</div>
            <h3>Grades</h3>
            <p>Record and manage grades</p>
        </a>
        
        <a href="reports.php" class="management-card">
            <div class="icon">📈</div>
            <h3>Reports</h3>
            <p>View analytics & reports</p>
        </a>
        
        <a href="register.php" class="management-card">
            <div class="icon">➕</div>
            <h3>Add Student</h3>
            <p>Register new student</p>
        </a>
    </div>
</div>

</body>
</html>
