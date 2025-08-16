<?php
$conn = new mysqli("localhost", "root", "", "condo_booking");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$identifier = $_POST['identifier'];

$sql = "SELECT * FROM bookings WHERE email = ? OR unit = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Your Bookings</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 80px;
            background-color: #f5f5f5;
        }

        h2 {
            color: #333;
        }

        table {
            margin: 20px auto;
            border-collapse: collapse;
            width: 90%;
            background-color: white;
        }

        th, td {
            border: 1px solid #444;
            padding: 10px;
        }

        th {
            background-color: #007BFF;
            color: white;
        }

        a {
            text-decoration: none;
            margin-top: 20px;
            display: inline-block;
            background-color: #007BFF;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
        }

        a:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<h2>Your Booking Records</h2>

<?php if ($result->num_rows > 0): ?>
    <table>
        <tr>
            <th>Name</th>
            <th>Unit</th>
            <th>Email</th>
            <th>Contact</th>
            <th>Facility</th>
            <th>Date</th>
            <th>Time</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['unit'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['contact'] ?></td>
                <td><?= $row['facility'] ?></td>
                <td><?= $row['date'] ?></td>
                <td><?= $row['time'] ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
<?php else: ?>
    <p>No bookings found for <strong><?= htmlspecialchars($identifier) ?></strong>.</p>
<?php endif; ?>

<a href="view.html">Back to Search</a>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>