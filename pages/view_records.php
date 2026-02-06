<?php
session_start();
include '../config/db.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];

// Default SQL query
$sql = "SELECT * FROM transactions WHERE user_id = $user_id ORDER BY date DESC";

// Check if a search is performed
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $searchType = $_POST['searchType'];
    $searchValue = $_POST['searchValue'];

    if ($searchType == "type") {
        $sql = "SELECT * FROM transactions WHERE user_id = $user_id AND type LIKE '%$searchValue%' ORDER BY date DESC";
    } elseif ($searchType == "month") {
        $sql = "SELECT * FROM transactions WHERE user_id = $user_id AND MONTH(date) = '$searchValue' ORDER BY date DESC";
    } elseif ($searchType == "date") {
        $sql = "SELECT * FROM transactions WHERE user_id = $user_id AND date = '$searchValue' ORDER BY date DESC";
    }
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>All Transactions</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap');

        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: #333;
            padding: 30px 20px;
            margin: 0;
            min-height: 100vh;
        }

        h2 {
            color: #fff;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
            letter-spacing: 1.1px;
        }

        /* Search form styles */
        form {
            display: flex;
            justify-content: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 10px;
        }
        select, input[type="text"] {
            padding: 10px 15px;
            font-size: 1rem;
            border: none;
            border-radius: 6px;
            outline: none;
            width: 200px;
            transition: box-shadow 0.3s ease;
        }
        select:focus, input[type="text"]:focus {
            box-shadow: 0 0 8px rgba(255, 255, 255, 0.8);
        }

        button {
            background-color: #ff6b6b;
            border: none;
            color: white;
            font-weight: 700;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        button:hover {
            background-color: #ff4757;
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            animation: fadeInTable 1s ease forwards;
        }
        th, td {
            padding: 14px 18px;
            text-align: left;
        }
        th {
            background-color: #764ba2;
            color: #fff;
            font-weight: 700;
            letter-spacing: 0.8px;
        }
        tr:nth-child(even) {
            background-color: #f7f7f7;
        }
        tr:hover {
            background-color: #d6b3ff;
            transition: background-color 0.3s ease;
        }

        a {
            color: #ff6b6b;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        a:hover {
            color: #ff4757;
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 600px) {
            form {
                flex-direction: column;
                align-items: center;
            }
            select, input[type="text"], button {
                width: 100%;
                max-width: 300px;
            }
            th, td {
                padding: 10px 12px;
                font-size: 0.9rem;
            }
        }

        /* Animations */
        @keyframes fadeInTable {
            from {
                opacity: 0;
                transform: translateY(20px);
            } to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <h2>All Transactions</h2>

    <!-- Search Form -->
    <form method="POST" action="">
        <select name="searchType" aria-label="Search Type">
            <option value="type">Income/Expense</option>
            <option value="month">Month (1-12)</option>
            <option value="date">Specific Date (YYYY-MM-DD)</option>
        </select>
        <input type="text" name="searchValue" placeholder="Enter value" required aria-label="Search Value">
        <button type="submit">Search</button>
    </form>

    <table>
        <thead>
            <tr>
                <th>Type</th>
                <th>Amount</th>
                <th>Category</th>
                <th>Description</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo ucfirst(htmlspecialchars($row['type'])); ?></td>
                <td>₹<?php echo number_format($row['amount'], 2); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td><?php echo htmlspecialchars($row['description']); ?></td>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
                <td><a href="delete_record.php?id=<?php echo $row['id']; ?>" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a></td>
            </tr>
            <?php } ?>
            <?php if ($result->num_rows == 0) { ?>
                <tr><td colspan="6" style="text-align:center; padding: 20px; color: #777;">No transactions found.</td></tr>
            <?php } ?>
        </tbody>
    </table>

<?php include '../includes/footer.php'; ?>
</body>
</html>
