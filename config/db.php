<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "expense_tracker";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    // You can log the error or handle it silently if needed, but don't output it to the user
    die("Connection failed: " . $conn->connect_error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Expense Tracker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color:hsla(338, 48.00%, 66.10%, 0.85);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(96, 90, 125, 0.38);
            text-align: center;
        }
        h1 {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Expense Tracker</h1>
        <p>Use the application to manage your finances effectively.</p>
    </div>
</body>
</html>