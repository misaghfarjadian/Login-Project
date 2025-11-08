<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="login-check.php" method="post">
        <div class="frame main">
            
            <?php
                if (isset ($_GET['status'])) {
                     if ($_GET['status'] == 'invalid-username') {
                    echo "<p style='color: red;'>Invalid Username, Please Try again!</p>";
                    } 
                    elseif ( $_GET['status'] == 'wrong-password') {
                    echo "<p style='color: red;'> Wrong Password, Please Try agian";
                    }
                }
                else {echo "";}

                
            ?>

            <h3>Welcome to GitPub</h3>
            <label for="username-input">Username or email address:</label>
            <br>
            <input type="text" name="username" id="username-input" placeholder="Enter your username or email address:">
            <br><br>
            <label for="password-input">Password:</label>
            <br>
            <input type="password" name="password" id="password-input" placeholder="Enter your password">
            <br><br>
            <input class="login-submit" type="submit" value="Login!">
        </div>
    </form>
</body>

</html>