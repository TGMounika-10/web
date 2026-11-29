
<?php
session_start();

// Set Session
if (isset($_POST['submit'])) {
    $_SESSION['username'] = $_POST['username'];
}

// Destroy Session
if (isset($_GET['logout'])) {
    session_unset();
    session_destroy();
    header("Location: session.php");
    exit();
}
?>

<html>
<head>
    <title>PHP Session Handling</title>
</head>
<body>

<h2>PHP Session Handling</h2>

<form method="post">
    Enter Username:
    <input type="text" name="username" required>
    <input type="submit" name="submit" value="Create Session">
</form>

<br>

<?php
if (isset($_SESSION['username'])) {
    echo "Welcome, " . htmlspecialchars($_SESSION['username']);
    echo "<br><br>";
    echo "<a href='session.php?logout=1'>Logout / Destroy Session</a>";
} else {
    echo "No Active Session";
}
?>

</body>
</html>
