
<?php
session_start();

$username = $_POST['username'];
$password = $_POST['password'];
$token = $_POST['token'];

if ($username == "admin" && $password == "123456" && $token == "login123") {
    $_SESSION['username'] = $username;
    header("Location: welcome.php");
    exit();
} else {
    echo "Invalid username or password.";
    echo '<br><a href="login.html">Try again</a>';
}
?>
