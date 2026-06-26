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

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];
    $currentBal = $_POST['currentBal'];
    $mobileNo = $_POST['mobileNo'];
    $address = $_POST['address'];
    $points = $_POST['points'];

    $insert_info_sql = "INSERT INTO info (Name, Age, Email, CurrentBal, MobileNo, Address) VALUES ('$name', $age, '$email', $currentBal, '$mobileNo', '$address')";
    $conn->query($insert_info_sql);
    $new_id = $conn->insert_id;

    $insert_credits_sql = "INSERT INTO credits (ID, Points) VALUES ($new_id, $points)";
    $conn->query($insert_credits_sql);

    echo "<div class='success-message'>Customer added successfully!</div>";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add New Customer</title>
<style>
    /* Body style */
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-image: url('cimg.jpg');
        background-size: 576px 360px;
        background-position: center;
        background-attachment: fixed;
        color: #fff;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    /* Container box */
    .container {
        width: 100%;
        max-width: 400px; /* Perfect for screen */
        padding: 20px;
        background: rgba(0,0,0,0.8); /* semi-transparent black */
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.7);
    }

    h1 {
        text-align: center;
        margin-bottom: 25px;
        color: #ecf0f1;
        text-shadow: 2px 2px 6px rgba(0,0,0,0.5);
    }

    form {
        display: flex;
        flex-direction: column;
    }

    label {
        margin-top: 15px;
        font-weight: bold;
    }

    input {
        margin-top: 6px;
        padding: 10px;
        border-radius: 6px;
        border: none;
        outline: none;
        font-size: 16px;
    }

    input:focus {
        box-shadow: 0 0 5px #3498db;
    }

    /* Button design */
    button {
        margin-top: 20px;
        padding: 12px;
        background-color: #3498db;
        color: white;
        font-size: 18px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
        transition: 0.3s;
    }

    button:hover {
        background-color: #008000;
        transform: translateY(-2px);
        box-shadow: 0 6px 12px rgba(0,0,0,0.5);
    }

    /* Success message */
    .success-message {
        margin-top: 20px;
        padding: 12px;
        border-radius: 6px;
        text-align: center;
        background-color: #2ecc71;
        color: white;
        font-weight: bold;
        box-shadow: 0 4px 10px rgba(0,0,0,0.3);
    }

    /* Responsive for mobile */
    @media (max-width: 600px) {
        .container {
            padding: 20px;
        }

        input, button {
            font-size: 16px;
            padding: 10px;
        }

        h1 {
            font-size: 28px;
            
        }
    }
</style>
</head>
<body>

<div class="container">
    <h1 style="color:white";>Add New Customer</h1>
    <form method="post" action="<?php echo $_SERVER["PHP_SELF"]; ?>">
        <label for="name">Name:</label>
        <input type="text" name="name" required>

        <label for="age">Age:</label>
        <input type="number" name="age" required>

        <label for="email">Email:</label>
        <input type="email" name="email" required>

        <label for="currentBal">Current Balance:</label>
        <input type="number" name="currentBal" required>

        <label for="mobileNo">Mobile Number:</label>
        <input type="text" name="mobileNo" required>

        <label for="address">Address:</label>
        <input type="text" name="address" required>

        <label for="points">Credit Points:</label>
        <input type="number" name="points" required>

        <button type="submit" name="submit">Add Customer</button>
    </form>
</div>

</body>
</html>