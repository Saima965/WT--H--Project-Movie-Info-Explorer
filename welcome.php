<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background:gray;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            
            width: 350px;
            
        }

        

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        p {
            font-size: 16px;
            margin-bottom: 20px;
        }

        a {
            display: inline-block;
            background: #ff5e62;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
           
        }

        a:hover {
            background: #ff9966;
        }
    </style>
</head>
<body>
<div class="container">

    <h2><strong>Welcome,</strong> <?php echo $_SESSION["username"]; ?>!</h2>
	<p><strong>login at</strong> <?php echo $_SESSION["login_time"]; ?>!</p>
    <p>You are successfully logged in.</p>
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
