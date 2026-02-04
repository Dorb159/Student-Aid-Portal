<!DOCTYPE html>
<html lang="en">
<head>
    <title>Document</title>
    <link rel="stylesheet" href="/Student-Aid-Portal/User-Management/CSS/login.css">
</head>
<body>

<div class="container">
    <h2>Student Registration</h2>

    <form method="POST" action="register.php">
        <label>Full Name</label>
        <input type="text" name="fullname" placeholder="Delima, Rhexzel Pellerin" required>

        <label>Mobile Number</label>
        <input type="text" name="mobile" placeholder="09XXXXXXXXX" required>

        <label>Guardian Name</label>
        <input type="text" name="guardian_name" placeholder="Mother / Father / Sibling">

        <label>Address</label>
        <textarea name="address" rows="1 " placeholder="TANGKE1, CITY OF NAGA CEBU"></textarea>

        <button type="submit">Register Student</button>
    </form>
</div>
    
</body>
</html>
