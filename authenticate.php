<?php

include('database/connection.php');

session_start();

if (isset($_POST['login'])) {
    $username = $conn->real_escape_string($_POST['username']);
    $password = $_POST['password'];

    $sql_username = "SELECT * FROM users WHERE username= '$username'";

    $result = $conn->query($sql_username);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['role'] = $row['role'];

            if ($row['role'] == 'admin') {
                header("Location: ./admin/index.php");
            } elseif ($row['role'] == 'client') {
                header("Location: home.php");
            }
        } else {
            $_SESSION['error_message'] = "Incorrect password";
            header("Location: login.php");
        }
    } else {
        $_SESSION['error_message'] = "Username not found";
        header("Location: login.php");
    }
} else {
    header("location: login.php");
}
?>
