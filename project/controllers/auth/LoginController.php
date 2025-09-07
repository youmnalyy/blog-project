<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $error = validateLogin($email, $password);

    if (!empty($error)) {
        setMessages("danger", $error);
        header("Location: index.php?page=login");
        exit;
    }

    if (loginUser($email, $password)) {
        setMessages("success", "User Login Sucessfully");
        header("Location: index.php?page=home");
        exit;
    } else {
        setMessages("danger", "email or password is incorrect");
        header("Location: index.php?page=login");
        exit;
    }
}
