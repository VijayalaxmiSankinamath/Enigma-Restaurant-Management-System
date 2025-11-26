<?php
require_once __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

// Create connection
$conn = new mysqli('localhost', 'root', '', 'Reserve');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Query to select all records from the bookings table
$sql = "SELECT * FROM bookings";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>View Bookings</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
        }
        th, td {
            padding: 15px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

<h1>All Bookings</h1>

<table>
    <thead>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Phone Number</th>
            <th>Email</th>
            <th>Select Date</th>
            <th>Select Time</th>
            <th>Number of Guests</th>
            <th>Table Number</th>
        </tr>
    </thead>
    <tbody>
        <?php
        if ($result->num_rows > 0) {
            // Output data of each row
            while($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row["fname"] . "</td>";
                echo "<td>" . $row["lname"] . "</td>";
                echo "<td>" . $row["phno"] . "</td>";
                echo "<td>" . $row["email"] . "</td>";
                echo "<td>" . $row["selectdate"] . "</td>";
                echo "<td>" . $row["selecttime"] . "</td>";
                echo "<td>" . $row["people"] . "</td>";
                echo "<td>" . $row["tables"] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8'>No bookings found</td></tr>";
        }
        $conn->close();
        ?>
    </tbody>
</table>

</body>
</html>
