<?php
session_start();

$errors = [];
$username = $password = "";

// Fixed username and password for testing
$validUsername = "saima";
$validPassword = "456";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"];
    $password = $_POST["password"];

    if ($username === $validUsername && $password === $validPassword) {
        $_SESSION["username"] = $username;
		$_SESSION["login_time"] = date ("Y-m-d H:i:s");
        header("Location: welcome.php"); 
        exit();
    } else {
        $errors["login"] = "Invalid username or password";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <style>
        body {
			  background-image: url('back.jpg');
            font-family: Arial, sans-serif;
           
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background-color:black;
            padding: 30px;
            border-radius: 15px;
           
            width: 300px;
            text-align: center;
           
        }

        

        h2 {
            margin-bottom: 20px;
            color:gray;
        }

        .form-group {
            margin-bottom: 15px;
            text-align: left;
        }

        label {
			color:white;
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
        }

        input[type="submit"] {
            background: #2575fc;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            
        }

        input[type="submit"]:hover {
            background: #6a11cb;
        }

        .error {
            color: red;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>WELCOME TO MOVIE INFO EXPLORER</h2>

    <?php if (isset($errors["login"])): ?>
        <div class="error"><?php echo $errors["login"]; ?></div>
    <?php endif; ?>
     <p style="margin-top: 10px; color:white;">Don't have an account? <a href="signup.php" style="color: #2575fc; text-decoration:none;">Sign Up</a></p>

    <form method="post" action="">
        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <input type="submit" value="Login">
		
		
    </form>
</div>
</body>
</html>
