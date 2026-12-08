<?php
include 'db.php';
session_start();

$message = "";

if (isset($_POST['submit'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role_id = $_POST['role_id'];
    $secret = $_POST['secret'];

    $valid = false;
    if ($role_id == 1 && $secret == 'MEMB2026') {
        $valid = true;
    } elseif ($role_id == 2 && $secret == 'LIBR2026'){
        $valid = true;
    }

    if (!$valid) {
        $message = "Invalid registration secret code!";
    } else {
        $check_email = "SELECT * FROM users WHERE email = '$email'";
        $result = mysqli_query($conn, $check_email);

        if (mysqli_num_rows($result) > 0) {
            $message = "This email is already registered!";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $sql = "INSERT INTO users (username, email, password, role_id) VALUES ('$username', '$email', '$hashed_password', '$role_id')";

            if (mysqli_query($conn, $sql)) {
                $message = "Registration succesful!";
            } else {
                $message = "Error: Something went wrong.";
            }
        }
    }
}
?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Metropolitan Library</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f4f4f4;
            color: #333;
        }
        header {
            background: #f20000;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }
        .container {
            max-width: 450px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button, input[type="submit"] {
            background: #f20000;
            color: white;
            border: none;
            padding: 10px 15px;
            width: 100%;
            margin-top: 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover, input[type="submit"]:hover {
            background: #910707;
        }
        .msg {
            color: red;
            text-align: center;
            font-weight: bold;
        }
        .links {
            text-align: center;
            margin-top: 15px;
        }
        .links a {
            color: #056799;
            text-decoration: none;
        }
        .links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h2>User Registration</h2>
        </header>

        <?php if (!empty($message)): ?>
            <p class="msg" style="color: <?php echo strpos($message, 'successful') !== false ? 'green' : 'red'; ?>;"><?php echo $message; ?></p>
        <?php endif; ?>

        <form method="POST" action="">
            <label>Username:</label>
            <input type="text" name="username" required>

            <label>Email:</label>
            <input type="email" name="email" required>

            <label>Password:</label>
            <input type="password" name="password" required>

            <label>Role:</label>
            <select name="role_id">
                <option value="1">Member</option>
                <option value="2">Librarian</option>
            </select>

            <label>Secret Code (MEMB2026 / LIBR2026):</label>
            <input type="text" name="secret" required>

            <input type="submit" name="submit" value="Register">
        </form>

        <div class="links">
            <p><a href="login.php">Already have an account? Login</a> | <a href="index.php">Home</a></p>
        </div>
    </div>

</body>
</html>