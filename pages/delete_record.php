<?php
session_start();
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM transactions WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        $message = "Transaction deleted successfully.";
        $status = "success";
    } else {
        $message = "Error deleting transaction: " . $conn->error;
        $status = "error";
    }
    header("Location: view_records.php?message=" . urlencode($message) . "&status=" . urlencode($status));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Delete Transaction</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            padding: 20px;
            text-align: center;
        }
        .message {
            margin: 20px auto;
            padding: 15px;
            border-radius: 5px;
            width: 50%;
            color: #fff;
        }
        .success {
            background-color: #28a745;
        }
        .error {
            background-color: #e74c3c;
        }
    </style>
</head>
<body>
    <?php if (isset($message)): ?>
        <div class="message <?php echo $status; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php endif; ?>
</body>
</html>
