
<?php
// Set Cookie
if (isset($_POST['set'])) {
    $name = $_POST['username'];
    setcookie("user", $name, time() + 3600, "/");
    header("Location: cookie.php");
    exit();
}

// Delete Cookie
if (isset($_GET['delete'])) {
    setcookie("user", "", time() - 3600, "/");
    header("Location: cookie.php");
    exit();
}
?>

<html>
<head>
    <title>PHP Cookie Handling</title>
</head>
<body>

<h2>PHP Cookie Handling</h2>

<form method="post">
    Enter Username:
    <input type="text" name="username" required>
    <input type="submit" name="set" value="Set Cookie">
</form>

<br>

<?php
if (isset($_COOKIE['user'])) {
    echo "Welcome, " . htmlspecialchars($_COOKIE['user']);
    echo "<br><br>";
    echo "<a href='cookie.php?delete=1'>Delete Cookie</a>";
} else {
    echo "No Cookie Found";
}
?>

</body>
</html>
