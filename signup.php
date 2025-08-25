<?php
session_start();

// Initialize variables
$errors = [];
$username = $email = $password = $confirmPassword = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate username
    if (empty($_POST["username"])) {
        $errors["username"] = "Username is required";
    } else {
        $username = sanitizeInput($_POST["username"]);
        if (strlen($username) < 5) {
            $errors["username"] = "Username must be at least 5 characters";
        } elseif (!preg_match("/^[a-zA-Z0-9._-]+$/", $username)) {
            $errors["username"] = "Username can only contain letters, numbers, periods, dashes, or underscores";
        }
    }

    // Validate email
    if (empty($_POST["email"])) {
        $errors["email"] = "Email is required";
    } else {
        $email = sanitizeInput($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }
    }

    // Validate password
    if (empty($_POST["password"])) {
        $errors["password"] = "Password is required";
    } else {
        $password = $_POST["password"];
        if (strlen($password) < 8) {
            $errors["password"] = "Password must be at least 8 characters";
        } elseif (!preg_match("/[@#$%]/", $password)) {
            $errors["password"] = "Password must contain at least one special character (@, #, $, %)";
        }
    }

    // Validate confirm password
    if (empty($_POST["confirmPassword"])) {
        $errors["confirmPassword"] = "Please confirm your password";
    } else {
        $confirmPassword = $_POST["confirmPassword"];
        if ($password !== $confirmPassword) {
            $errors["confirmPassword"] = "Passwords do not match";
        }
    }

    // If no errors, process the form
    if (empty($errors)) {
        $_SESSION["newUser"] = $username; // Save username to session for demo
        $_SESSION["newEmail"] = $email;
        $success = true;
    }
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up</title>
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
            background-color: black;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: gray;
        }

        label {
            color: white;
            display: block;
            text-align: left;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"], input[type="password"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 10px;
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

        .error { color: red; margin-bottom: 10px; text-align: left; }
        .success { color: lightgreen; margin-bottom: 10px; }
    </style>
</head>
<body>
<div class="container">
    <h2>Create an Account</h2>

    <?php if (!empty($errors)): ?>
        <?php foreach ($errors as $err): ?>
            <div class="error"><?php echo $err; ?></div>
        <?php endforeach; ?>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="success">
            Registration successful!<br>
            <a href="index.php" style="color: #2575fc;">Login Now</a>
        </div>
    <?php else: ?>
        <form method="post" action="">
            <label>Username</label>
            <input type="text" name="username" value="<?php echo htmlspecialchars($username); ?>">

            <label>Email</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>">

            <label>Password</label>
            <input type="password" name="password">

            <label>Confirm Password</label>
            <input type="password" name="confirmPassword">

            <input type="submit" value="Sign Up">
        </form>
    <?php endif; ?>
</div>
</body>
</html>
