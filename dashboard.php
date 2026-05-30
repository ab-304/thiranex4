<?php
session_start();

if(!isset($_SESSION['username']))
{
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>🛡 Secure Dashboard</h1>

    <p>
        Welcome,
        <b><?php echo $_SESSION['username']; ?></b>
    </p>

    <br>

    <p>
        Login Successful.
        Session is active.
    </p>

    <br>

    <a href="logout.php">
        <button>Logout</button>
    </a>

</div>

</body>
</html>