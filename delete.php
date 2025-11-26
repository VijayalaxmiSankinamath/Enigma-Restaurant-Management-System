<?php
require_once __DIR__ . '/vendor/autoload.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Fname = $_POST["Fname"];
    $Lname = $_POST["Lname"];

    // Create connection
    $conn = new mysqli('localhost', 'root', '', 'Reserve');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Prepare and bind
    $stmt = $conn->prepare("DELETE FROM bookings WHERE fname = ? AND lname = ?");
    $stmt->bind_param("ss", $Fname, $Lname);

    // Execute the statement
    if ($stmt->execute()) {
        echo "Booking deleted successfully";
    } else {
        echo "Error deleting booking: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Booking</title>
    <style>
        form {
            width: 300px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        div {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
        input[type="text"], input[type="submit"] {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }
    </style>
</head>
<body>

<h2>Delete Booking</h2>

<form method="post" action="">
    <div>
        <label for="Fname">First Name:</label>
        <input type="text" id="Fname" name="Fname" required>
    </div>
    <div>
        <label for="Lname">Last Name:</label>
        <input type="text" id="Lname" name="Lname" required>
    </div>
    <div>
        <input type="submit" value="Delete Booking">
    </div>
</form>

</body>
</html>
