
<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap');

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            height: 100vh;
            background-image: url('https://images.unsplash.com/photo-1516478177769-9fe3c6e8ea8a?auto=format&fit=crop&w=1470&q=80');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Dark overlay for contrast */
        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.65);
            z-index: 1;
            backdrop-filter: blur(4px);
        }

        /* Container */
        .login-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            width: 380px;
            max-width: 90%;
            padding: 40px 35px 35px 35px;
            border-radius: 16px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.3);
            text-align: center;
            animation: fadeSlideIn 0.8s ease forwards;
        }

        @keyframes fadeSlideIn {
            0% {
                opacity: 0;
                transform: translateY(30px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        h2 {
            font-weight: 700;
            margin-bottom: 30px;
            color: #4b3f72;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            text-shadow: 1px 1px 3px rgba(75, 63, 114, 0.4);
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 14px 18px;
            margin: 12px 0;
            border: 2px solid #d3d3d3;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.4s ease;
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

        p {
            margin: 22px 0 0;
            font-weight: 500;
            color: #5e517a;
            font-size: 0.95rem;
        }
        a {
            color: #7f56d9;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #9f79f7;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 400px) {
            .login-container {
                padding: 30px 25px 25px 25px;
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <div class="overlay"></div>
    <div class="login-container" role="main" aria-label="Login form">
        <h2>Login</h2>
        <form method="POST" action="login.php" autocomplete="off">
            <input type="text" name="username" placeholder="Username" required aria-label="Username" autocomplete="username" />
            <input type="password" name="password" placeholder="Password" required aria-label="Password" autocomplete="current-password" />
            <input type="submit" value="Login" />
        </form>
        <p>Don't have an account? <a href="register.php">Register</a></p>
    </div>
</body>
</html>
