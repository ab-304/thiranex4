<?php
include("db.php");

$message = "";

if(isset($_POST['register']))
{
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password))
    {
        $message = "Please fill all fields.";
    }
    else
    {
        $check = $conn->prepare("SELECT id FROM users WHERE username=?");
        $check->bind_param("s",$username);
        $check->execute();
        $check->store_result();

        if($check->num_rows > 0)
        {
            $message = "Username already exists.";
        }
        else
        {
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO users(username,password) VALUES(?,?)");
            $stmt->bind_param("ss",$username,$hashedPassword);

            if($stmt->execute())
            {
                $message = "Registration Successful!";
            }
            else
            {
                $message = "Registration Failed.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <h1>Create Account</h1>

    <?php if($message!="") echo "<p>$message</p>"; ?>

    <form method="POST">

        <input type="text"
               name="username"
               placeholder="Username">

        <input type="password"
               name="password"
               placeholder="Password">

        <button type="submit"
                name="register">
            Register
        </button>

    </form>

    <br>

    <a href="index.php">
        Already have an account? Login
    </a>

</div>

</body>
</html>