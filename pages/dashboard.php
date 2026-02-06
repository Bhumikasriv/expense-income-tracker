

<?php
session_start();
include '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

$sql = "SELECT 
            SUM(CASE WHEN type='income' THEN amount ELSE 0 END) AS total_income,
            SUM(CASE WHEN type='expense' THEN amount ELSE 0 END) AS total_expense 
        FROM transactions 
        WHERE user_id = $user_id";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

$balance = $row['total_income'] - $row['total_expense'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap');

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            color: #444;
            padding: 40px 20px;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        h2 {
            color: #fff;
            text-align: center;
            width: 100%;
            max-width: 450px;
            margin-bottom: 40px;
            font-weight: 700;
            letter-spacing: 1.2px;
            animation: fadeInDown 1s ease forwards;
        }

        .dashboard {
            background: #fff;
            padding: 35px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            max-width: 450px;
            width: 100%;
            text-align: center;
            animation: fadeInUp 1s ease forwards;
        }

        p {
            font-size: 1.4rem;
            margin: 18px 0;
            font-weight: 600;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        .income {
            color: #28a745;
            animation: fadeIn 1.2s ease forwards 0.3s;
        }

        .expense {
            color: #e74c3c;
            animation: fadeIn 1.2s ease forwards 0.6s;
        }

        .balance {
            font-weight: 700;
            color: #333;
            font-size: 1.6rem;
            animation: fadeIn 1.2s ease forwards 0.9s;
            letter-spacing: 1px;
        }

        /* Animations */
        @keyframes fadeIn {
            to { opacity: 1; }
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div>
        <h2>Dashboard</h2>
        <div class="dashboard">
            <p class="income">Total Income: ₹<?php echo number_format($row['total_income'], 2); ?></p>
            <p class="expense">Total Expense: ₹<?php echo number_format($row['total_expense'], 2); ?></p>
            <p class="balance">Balance: ₹<?php echo number_format($balance, 2); ?></p>
        </div>
    </div>

<?php include '../includes/footer.php'; ?>
</body>
</html>


