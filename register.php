



<?php
include 'config/db.php';

$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Basic username validation - optional but recommended
    if (strlen($username) < 3) {
        $message = "Username must be at least 3 characters long.";
    } else {
        $sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";
        if ($conn->query($sql) === TRUE) {
            $message = "Registration successful. <a href='index.php'>Login here</a>";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Register</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500&display=swap');

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #7f56d9, #9f79f7);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .register-container {
            background: white;
            padding: 40px 35px;
            border-radius: 16px;
            width: 350px;
            box-shadow: 0 12px 28px rgba(127, 86, 217, 0.4);
            text-align: center;
            animation: fadeInScale 0.7s ease forwards;
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        h2 {
            margin-bottom: 28px;
            font-weight: 700;
            color: #4b3f72;
            letter-spacing: 1.1px;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px 16px;
            margin: 12px 0;
            border-radius: 12px;
            border: 2px solid #ddd;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            box-shadow: inset 2px 2px 5px #f0f0f0;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #7f56d9;
            box-shadow: 0 0 10px #7f56d9;
            outline: none;
        }

        input[type="submit"] {
            margin-top: 25px;
            width: 100%;
            background: linear-gradient(45deg, #7f56d9, #9f79f7);
            border: none;
            color: white;
            font-size: 1.15rem;
            padding: 14px 0;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(127, 86, 217, 0.6);
            transition: background 0.4s ease, box-shadow 0.4s ease;
            user-select: none;
        }

        input[type="submit"]:hover {
            background: linear-gradient(45deg, #9f79f7, #7f56d9);
            box-shadow: 0 7px 20px rgba(159, 121, 247, 0.75);
        }

        input[type="submit"]:active {
            transform: scale(0.97);
        }

        .message {
            margin-top: 20px;
            font-size: 1rem;
            color: #28a745;
            font-weight: 600;
            word-wrap: break-word;
        }

        .message a {
            color: #7f56d9;
            font-weight: 700;
            text-decoration: none;
        }

        .message a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-container" role="main" aria-label="Registration form">
        <h2>Create Account</h2>
        <form method="POST" action="" autocomplete="off" novalidate>
            <input type="text" name="username" placeholder="Username" required aria-label="Username" autocomplete="username" />
            <input type="password" name="password" placeholder="Password" required aria-label="Password" autocomplete="new-password" />
            <input type="submit" value="Register" />
        </form>
        <?php if(!empty($message)) { echo "<p class='message'>$message</p>"; } ?>
    </div>
</body>
</html>
