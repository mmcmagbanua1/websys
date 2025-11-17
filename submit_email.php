<?php
include 'db_connect.php';

if (isset($_POST['email'])) {
    $email = $_POST['email'];
    $email = $conn->real_escape_string($email);

    // Insert into kapon_email table
    $sql = "INSERT INTO kapon_email (email) VALUES ('$email')";
    if ($conn->query($sql) === TRUE) {
        echo "Email recorded successfully!";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
$conn->close();
?>
