<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "bank";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM info";
$result = $conn->query($sql);

$customers = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $customers[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Customer Information</title>
<style>
    /* Body and background */
    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
        background-image: url('cimg.jpg');
        background-size: 576px 360px;
        background-position: center;
        background-attachment: fixed;
        color: #fff;
    }

    /* Container starts from top */
    .container {
        max-width: 1200px;
        margin: 40px auto; /* top margin smaller, horizontally centered */
        padding: 30px;
        background-color: rgba(0,0,0,0.8); /* semi-transparent black */
        border-radius: 10px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.5);
    }

    h1 {
        text-align: center;
        margin-bottom: 30px;
        font-size: 36px;
        color: #fff;
        text-shadow: 2px 2px 5px rgba(0,0,0,0.7);
    }

    /* Table design */
    table {
        width: 100%;
        border-collapse: collapse;
        background-color: rgba(255,255,255,0.05);
        border-radius: 8px;
        overflow: hidden;
    }

    th, td {
        padding: 15px;
        text-align: center;
        border-bottom: 1px solid rgba(255,255,255,0.3);
    }

    th {
        background-color: rgba(0,0,0,0.7);
        color: #fff;
        font-size: 18px;
    }

    tr:nth-child(even) {
        background-color: rgba(255,255,255,0.1);
    }

    tr:hover {
        background-color: rgba(255,255,255,0.2);
        transition: 0.3s;
    }

    /* Responsive for smaller screens */
    @media (max-width: 768px) {
        h1 { font-size: 28px; }
        th, td { padding: 10px; font-size: 14px; }
    }
</style>
</head>
<body>

<div class="container">
    <h1>Customer Information</h1>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
            <th>Email</th>
            <th>Current Balance</th>
            <th>Mobile Number</th>
            <th>Address</th>
        </tr>
        <?php foreach ($customers as $customer): ?>
        <tr>
            <td><?php echo htmlspecialchars($customer['ID']); ?></td>
            <td><?php echo htmlspecialchars($customer['Name']); ?></td>
            <td><?php echo htmlspecialchars($customer['Age']); ?></td>
            <td><?php echo htmlspecialchars($customer['Email']); ?></td>
            <td><?php echo htmlspecialchars($customer['CurrentBal']); ?></td>
            <td><?php echo htmlspecialchars($customer['MobileNo']); ?></td>
            <td><?php echo htmlspecialchars($customer['Address']); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>