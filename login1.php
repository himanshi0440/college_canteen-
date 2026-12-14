<?php
session_start();

$user = $_POST['username'];
$pass = $_POST['password'];

$servername = "localhost";
$username = "root";      
$password = "";          
$dbname = "customer"; 

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (empty($user) || empty($pass)) {
    echo "<script>alert('Both fields are required.'); window.history.back();</script>";
    exit;
} else {

    $stmt = $conn->prepare("SELECT cusid, password FROM customer WHERE username = ?");
    $stmt->bind_param("s", $user);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($cusid, $dbpass);
        $stmt->fetch();

        if (password_verify($pass, $dbpass)) {
           
            $_SESSION['cusid'] = $cusid;

           
            header("Location: homepage.html");
            exit;
        } else {
            echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('Invalid username or password.'); window.history.back();</script>";
    }
    $stmt->close();
}

$conn->close();
?>
