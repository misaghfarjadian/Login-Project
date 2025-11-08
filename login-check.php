<?php
$username = $_POST['username'];
$password = $_POST['password'];

if ($username == 'aaa') {
    if ($password == '123') {
        header("location: login-success.html");
        // echo "Login success";
    } else {
        // echo "correct user and wrong pass";
        header ("location: index.php?status=wrong-password");
    }
} else {
    // echo "Usern is wrong";
    header ("location: index.php?status=invalid-username");
}


?>