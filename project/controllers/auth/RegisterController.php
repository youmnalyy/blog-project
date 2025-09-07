<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $error = validateRegister($name, $email, $password);

    if (!empty($error)) {
        setMessages("danger", $error);
        header("Location: index.php?page=register");
        exit;
    }

    if (registerUser($name, $email, $password)) {
        setMessages("success", "User Register Sucessfully");
        header("Location: index.php?page=home");
        exit;
    } else {
        setMessages("danger", "Fail Register User");
        header("Location: index.php?page=register");
        exit;
    }
}
