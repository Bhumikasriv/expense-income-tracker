<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        nav {
            background-color: #007bff;
            padding: 10px;
            border-radius: 5px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        nav a {
            color: #fff;
            margin: 0 10px;
            text-decoration: none;
            font-weight: bold;
            transition: color 0.3s;
        }
        nav a:hover {
            color: #d1e0ff;
        }
        hr {
            width: 100%;
            border: 0;
            height: 1px;
            background-color: #ddd;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>Expense Tracker</h1>
    <nav>
        <a href="../pages/dashboard.php">Dashboard</a> |
        <a href="../pages/add_income.php">Add Income</a> |
        <a href="../pages/add_expense.php">Add Expense</a> |
        <a href="../pages/view_records.php">View Records</a> |
        <a href="../logout.php">Logout</a>
    </nav>
    <hr>
</body>
</html>