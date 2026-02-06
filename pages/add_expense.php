


<?php
session_start();
include '../config/db.php';
include '../includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $amount = $_POST['amount'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $user_id = $_SESSION['user_id'];

    $sql = "INSERT INTO transactions (user_id, type, amount, category, description, date)
            VALUES ($user_id, 'expense', $amount, '$category', '$description', '$date')";
    if ($conn->query($sql) === TRUE) {
        echo "<p class='success'>Expense added successfully.</p>";
    } else {
        echo "<p class='error'>Error: " . $conn->error . "</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Expense</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 40px;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            margin: 0;
        }

        h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        form {
            background-color: #fff;
            padding: 30px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.25);
            width: 100%;
            max-width: 450px;
            animation: fadeInUp 0.8s ease forwards;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        input[type="number"], input[type="text"], input[type="date"] {
            width: 100%;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            border: 1.5px solid #ccc;
            font-size: 1rem;
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
        }

        input[type="number"]:focus, input[type="text"]:focus, input[type="date"]:focus {
            border-color: #764ba2;
            box-shadow: 0 0 8px rgba(118, 75, 162, 0.6);
            outline: none;
        }

        input[type="submit"] {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            font-weight: 600;
            padding: 15px;
            border: none;
            border-radius: 12px;
            cursor: pointer;
            font-size: 1.1rem;
            width: 100%;
            transition: background 0.4s ease, transform 0.2s ease;
        }

        input[type="submit"]:hover {
            background: linear-gradient(135deg, #5a67d8, #6b46c1);
            transform: scale(1.05);
        }

        .success, .error {
            text-align: center;
            font-weight: 600;
            margin-top: 25px;
            padding: 12px 0;
            border-radius: 8px;
            width: 100%;
            max-width: 450px;
            margin-left: auto;
            margin-right: auto;
            animation: fadeIn 1s ease forwards;
        }

        .success {
            color: #2c7a2c;
            background-color: #d4edda;
            border: 1.5px solid #28a745;
        }

        .error {
            color: #7a2c2c;
            background-color: #f8d7da;
            border: 1.5px solid #dc3545;
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div>
        <h2>Add Expense</h2>
        <form method="POST">
            <label for="amount">Amount:</label>
            <input type="number" id="amount" name="amount" placeholder="Enter amount" required>

            <label for="category">Category:</label>
            <input type="text" id="category" name="category" placeholder="Category (optional)">

            <label for="description">Description:</label>
            <input type="text" id="description" name="description" placeholder="Description (optional)">

            <label for="date">Date:</label>
            <input type="date" id="date" name="date" required>

            <input type="submit" value="Add Expense">
        </form>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>

