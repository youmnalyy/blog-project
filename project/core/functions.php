<?php

session_start();

function setMessages($type, $message)
{
    $_SESSION['message'] = [
        "type" => $type,
        "message" => $message,
    ];
}

function showMessages()
{
    if (isset($_SESSION['message'])) {
        $type = $_SESSION['message']['type'];
        $message = $_SESSION['message']['message'];

        echo "<div class='alert alert-$type'>$message</div>";

        unset($_SESSION['message']);
    }
}

function registerUser($name, $email, $password)
{
    $conn = $GLOBALS['conn'];
    $hashPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO users(`name`,`email`,`password`) Values ('$name','$email','$hashPassword')";

    try {
        $res = mysqli_query($conn, $sql);

        if ($res) {
            $_SESSION['user'] = [
                "name" => $name,
                "email" => $email,
            ];
            return true;
        } else {
            return false;
        }
    } catch (\Throwable $th) {
        return false;
    }
}

function loginUser($email, $password)
{
    $conn = $GLOBALS['conn'];

    $sql = "SELECT * FROM users where email = '$email'";

    try {
        $res = mysqli_query($conn, $sql);
        if (mysqli_num_rows($res) == 0) {
            return false;
        }

        $user = mysqli_fetch_assoc($res);

        if (password_verify($password, trim($user['password']))) {
            $_SESSION['user'] = [
                "name" => $user['name'],
                "email" => $user['email'],
            ];
            return true;
        }

        return false;
    } catch (\Throwable $th) {
        return false;
    }
}