<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "customer"; 


$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$message = "";
    $user = $_POST['username'] ;
    $email = $_POST['email'] ;
    $pass = $_POST['password'];
    $repeat = $_POST['repeat-password'] ;


    if (empty($user) || empty($email) || empty($pass) || empty($repeat)) {
        $message = "All fields are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please provide a valid email.";
    } elseif ($pass !== $repeat) {
        $message = "Passwords do not match.";
    } else {
     
        $check = $conn->prepare("SELECT cusid FROM customer WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email already exists.";
        } else {
       
            $hash = password_hash($pass, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("INSERT INTO customer (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $user, $email, $hash);

            if ($stmt->execute()) {
                echo '<script>window.location.href = "homepage.html";</script>';
                  $_SESSION['cusid'] = $cusid;
            } else {
                $message = "Error: Registration failed.";
            }
            $stmt->close();
        }
        $check->close();
    }
$conn->close();
?>

