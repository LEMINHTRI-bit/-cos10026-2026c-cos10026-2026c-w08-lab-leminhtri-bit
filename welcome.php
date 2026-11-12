
<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome Page</title>
</head>
<body>

<?php include 'header.php'; ?>

<h2>Welcome!</h2>

<p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?>!</p>

<a href="logout.php">Logout</a>

<?php include 'footer.php'; ?>

</body>
</html>
