<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bank";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_number = (int)$_POST['account_number'];
    $amount = (float)$_POST['amount'];

    if ($account_number <= 0 || $amount <= 0) {
        $error = "Invalid input!";
    } else {
        $sql = "SELECT CurrentBal FROM info WHERE ID = $account_number";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $balance = $result->fetch_assoc()['CurrentBal'];

            if ($balance >= $amount) {
                $update = "UPDATE info SET CurrentBal = CurrentBal - $amount WHERE ID = $account_number";
                $conn->query($update);
                $success = "✅ Withdrawal successful!";
            } else {
                $error = "❌ Insufficient balance!";
            }
        } else {
            $error = "❌ Account not found!";
        }
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Withdraw Money</title>
    <style>
        /* Body background */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: url('img3.gif') no-repeat center center fixed;
            background-size: cover;
        }

        
        .box {
            width: 250px;
            padding: 30px;
            background: rgba(0, 0, 0, 0.75); /* opaque dark box so it's visible */
            border-radius: 20px;
            text-align: center;
            color: white;
            box-shadow: 0 15px 40px rgba(0,0,0,0.8);
            backdrop-filter: blur(5px);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .box {
    height: 280px;
}

        /* Hover effect */
        .box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0,0,0,0.9);
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            outline: none;
        }

        button {
            width: 95%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #27ae60;
            color: white;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #219150;
        }

        .success {
            background: #2ecc71;
            padding: 10px;
            margin-top: 15px;
            border-radius: 6px;
        }

        .error {
            background: #e74c3c;
            padding: 10px;
            margin-top: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Withdraw Money</h2>

    <form method="POST">
        <input type="number" name="account_number" placeholder="Account ID" required>
        <input type="number" name="amount" placeholder="Amount" required>
        <button type="submit">Withdraw</button>
    </form>

    <?php if($success) echo "<div class='success'>$success</div>"; ?>
    <?php if($error) echo "<div class='error'>$error</div>"; ?>
</div>

</body>
</html>