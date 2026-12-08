<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Municipal Library</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #910707;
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
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
        }
        h3 {
            border-bottom: 2px solid #f20000;
            padding-bottom: 5px;
            color: #f20000;
        }
        ul {
            list-style-type: none;
            padding: 0;
        }
        ul li {
            margin: 10px 0;
        }
        ul li a {
            display: block;
            background: #eef2f5;
            padding: 10px 15px;
            text-decoration: none;
            color: #333;
            border-radius: 4px;
            border-left: 4px solid #f20000;
        }
        ul li a:hover {
            background: #e2e8f0;
            color: #910707;
        }
        .logout-btn {
            display: inline-block;
            background: #d9534f;
            color: white;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .logout-btn:hover {
            background: #c9302c;
        }
    </style>
</head>
<body>

    <div class="container">
        <header>
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        </header>

        <p><strong>Role:</strong> <?php echo ($_SESSION['role_id'] == 2) ? 'Librarian' : 'Member'; ?></p>
        <hr>

        <?php if ($_SESSION['role_id'] == 2) { ?>
           
            <h3>Librarian Menu</h3>
            <ul>
                <li><a href="#">Manage Books (Placeholder)</a></li>
                <li><a href="#">View Borrowings (Placeholder)</a></li>
            </ul>
        <?php } else { ?>
            
            <h3>Member Menu</h3>
            <ul>
                <li><a href="#">Search Catalog (Placeholder)</a></li>
                <li><a href="#">My Reservations (Placeholder)</a></li>
            </ul>
        <?php } ?>

        <hr>
        <a href="logout.php" class="logout-btn">Logout</a>
    </div>

</body>
</html>