<?php

require_once __DIR__ . '/vendor/autoload.php';

use Twilio\Rest\Client;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $Fname = $_POST["Fname"];
    $Lname = $_POST["Lname"];
    $Phone = $_POST["Phno"];
    $mail = $_POST["email"];
    $Sdate = $_POST["Selectdate"];
    $Stime = $_POST["Seelecttime"];
    $People = $_POST["quantity"];
    $Table = $_POST["table"];

    // Create connection
    $conn = new mysqli('localhost', 'root', '', 'Reserve');

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $stmt = $conn->prepare("SELECT * FROM bookings WHERE tables = ? AND selecttime = ? AND selectdate = ?");
    $stmt->bind_param("sss", $Table, $Stime, $Sdate);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Sorry, this table is already reserved!";
    } else {
        $stmt = $conn->prepare("INSERT INTO bookings (fname, lname, phno, email, selectdate, selecttime, people, tables) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssssii", $Fname, $Lname, $Phone, $mail, $Sdate, $Stime, $People, $Table);

        if ($stmt->execute()) {
            echo "New booking created successfully";

            $account_sid = '';
            $auth_token = '';
            $twilio_number = '';

            $twilio = new Client($account_sid, $auth_token);

            try {
                $message = $twilio->messages->create(
                    $Phone, // to
                    array(
                        "from" => $twilio_number,
                        "body" => "Your booking for table $Table on $Sdate at $Stime is confirmed. Thank you!\nTo cancel missed call to number : +916362099910"
                    )
                );
                echo "\nSMS sent successfully....";
            } catch (Exception $e) {
                // Handle the exception
                echo "\nError in sending SMS";
            }
        } else {
            echo "Error: " . $stmt->error;
        }
    }

    $stmt->close();
    $conn->close();
}
?>
