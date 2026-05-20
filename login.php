<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Check if user exists in database
    // Note: You may need to adjust the table name and column names based on your SAMP database structure
    $stmt = $conn->prepare("SELECT * FROM players WHERE name = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Check password - SAMP typically stores passwords as MD5 hash
        // Adjust this based on your server's password hashing method
        if (md5($password) == $user['password'] || $password == $user['password']) {
            $_SESSION['username'] = $username;
            $_SESSION['logged_in'] = true;
            header("Location: welcome.php");
            exit();
        } else {
            header("Location: index.php?error=1");
            exit();
        }
    } else {
        header("Location: index.php?error=1");
        exit();
    }
}
?>
