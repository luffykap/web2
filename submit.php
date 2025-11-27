<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $phone = htmlspecialchars($_POST['phone']);
    $dob = htmlspecialchars($_POST['dob']);
    echo "<h3>Registration Successful!</h3>";
    echo "<strong>Name:</strong> $name<br>";
    echo "<strong>Email:</strong> $email<br>";
    echo "<strong>Phone:</strong> $phone<br>";
    echo "<strong>Date of Birth:</strong> $dob<br>";
} else {
    echo "<span style='color:red;'>Invalid request.</span>";
}
?>
