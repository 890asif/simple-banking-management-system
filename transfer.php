<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bank";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$successMessage = $errorMessage = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Input sanitize + type casting
    $sender_account = (int)$_POST['sender_account'];
    $receiver_account = (int)$_POST['receiver_account'];
    $amount = (float)$_POST['amount'];

    // Validation
    if ($sender_account <= 0 || $receiver_account <= 0 || $amount <= 0) {
        $errorMessage = "Invalid input!";
    } elseif ($sender_account == $receiver_account) {
        $errorMessage = "Sender & Receiver cannot be same!";
    } else {

        // Check accounts
        $sender_sql = "SELECT CurrentBal FROM info WHERE ID = $sender_account";
        $receiver_sql = "SELECT CurrentBal FROM info WHERE ID = $receiver_account";

        $sender_result = $conn->query($sender_sql);
        $receiver_result = $conn->query($receiver_sql);

        if ($sender_result->num_rows > 0 && $receiver_result->num_rows > 0) {

            $sender_balance = $sender_result->fetch_assoc()['CurrentBal'];

            if ($sender_balance >= $amount) {

                // Start transaction
                $conn->begin_transaction();

                try {
                    // Deduct from sender
                    $update_sender = "UPDATE info SET CurrentBal = CurrentBal - $amount WHERE ID = $sender_account";
                    if (!$conn->query($update_sender)) {
                        throw new Exception($conn->error);
                    }

                    // Add to receiver
                    $update_receiver = "UPDATE info SET CurrentBal = CurrentBal + $amount WHERE ID = $receiver_account";
                    if (!$conn->query($update_receiver)) {
                        throw new Exception($conn->error);
                    }

                    // Commit
                    $conn->commit();
                    $successMessage = "✅ Money transfer successful!";

                } catch (Exception $e) {
                    $conn->rollback();
                    $errorMessage = "❌ Transaction Failed: " . $e->getMessage();
                }

            } else {
                $errorMessage = "❌ Insufficient balance!";
            }

        } else {
            $errorMessage = "❌ Account not found!";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Money Transfer</title>
    <style>
        body {
            font-family: Arial;
            background: url('img2.webp') no-repeat center center/cover;
            margin: 0;
        }

        .container {
            width: 300px;
            margin: 120px auto;
            padding: 15px;
            background: rgba(255,255,255,0.9);
            border-radius: 10px;
            text-align: center;
        }

        input, button {
            width: 90%;
            padding: 10px;
            margin-top: 10px;
        }

        button {
            background: #3498db;
            color: white;
            border: none;
            cursor: pointer;
        }

        .success {
            background: #2ecc71;
            color: white;
            padding: 10px;
            margin-top: 10px;
        }

        .error {
            background: #e74c3c;
            color: white;
            padding: 10px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Money Transfer</h2>

    <form method="POST">
        <input type="number" name="sender_account" placeholder="Sender ID" required>
        <input type="number" name="receiver_account" placeholder="Receiver ID" required>
        <input type="number" name="amount" placeholder="Amount" required>
        <button type="submit">Transfer</button>
    </form>

    <?php if($successMessage) echo "<div class='success'>$successMessage</div>"; ?>
    <?php if($errorMessage) echo "<div class='error'>$errorMessage</div>"; ?>

    
</div>

</body>
</html>