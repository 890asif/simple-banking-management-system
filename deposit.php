<?php
// Database connection details
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bank";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle deposit logic when the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $account_number = $_POST['account_number'];
    $amount = $_POST['amount'];

    // Validate the input (you should add more validation based on your requirements)

    // Check if the account exists
    $check_account_sql = "SELECT CurrentBal FROM info WHERE ID = $account_number";
    $account_result = $conn->query($check_account_sql);

    if ($account_result->num_rows > 0) {
        // Add amount to the account
        $update_account_sql = "UPDATE info SET CurrentBal = CurrentBal + $amount WHERE ID = $account_number";
        $conn->query($update_account_sql);

        echo "<div class='success-message'>Deposit successful!</div>";
        // Redirect to the customers.php page
        header("Location: customers.php");
        exit();
    } else {
        echo "<div class='error-message'>Account not found!</div>";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deposit Money</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: grey; /* Updated background color */
            background-image: url('img4.jpg');
            color: #fff;
            overflow: hidden; /* Prevent scrollbar flash during animations */
        }

        .container {
    max-width: 300px;
    margin: 170px auto; /* Center the container */
    padding: 20px;
    background: rgba(0, 0, 0, 0.6); /* semi-transparent black */
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.3);
    color: white; /* text color */
    text-align: center;
    animation: fadeInUp 1s ease-out; /* Fade in animation */
}

     .container h1 {
    margin-bottom: 20px;
}

/* Input Fields */
.container input {
    width: 90%;
    padding: 12px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
    outline: none;
}

/* Button */
.container button {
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

.container button:hover {
    background: #219150;
}

/* Success & Error Messages */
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

/* Animation Keyframes */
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

<div class="container">
    <h1>Deposit Money</h1>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <label for="account_number">Account Number:</label>
        <input type="text" name="account_number" required>

        <label for="amount">Amount:</label>
        <input type="number" name="amount" required>

        <button type="submit">Deposit Money</button>
    </form>

    <!-- Success or Error Messages will be displayed here -->
</div>

</body>
</html>
