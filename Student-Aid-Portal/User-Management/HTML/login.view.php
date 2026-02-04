<!DOCTYPE html>
<html>
<head>
    <title>Student Login</title>
    <link rel="stylesheet" href="/Student-Aid-Portal/User-Management/CSS/login.css">
</head>
<body>

<div id="box">
    <form method="post" action="">
        <h2>Student Login</h2>

        <?php if (!empty($error)): ?>
            <p class="error"><?= $error ?></p>
        <?php endif; ?>

        <input id="text" type="text" name="s_id" placeholder="SCC-26-0000001" required>
        <br><br>

        <input id="text" type="password" name="password" placeholder="Last Name" required>
        <br><br>

        <input id="button" type="submit" value="Login">
        <br><br>

        <p>Please <a href="register.php">Register Student</a> to continue.</p>
    </form>
</div>

</body>
</html>
