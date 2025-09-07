<?php

function validateRequired($value, $fieldName)
{
    return empty($value) ? "$fieldName is required" : null;
}

function validateEmail($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? null : "Invalid Email";
}

function uniqueEmail($email)
{
    $conn = $GLOBALS['conn'];
    $sql = "SELECT email FROM users where email = '$email'";
    $res = mysqli_query($conn, $sql);
    if (!mysqli_num_rows($res) == 0) {
        return "Email is already taken";
    }
}

function validatePassword($password)
{
    if (strlen($password) < 6) {
        return "Password must be 6 char";
    }

    if (!preg_match("/[A-Z]/", $password)) {
        return "Password must contain uppercase";
    }

    if (!preg_match("/[a-z]/", $password)) {
        return "Password must contain lowecase";
    }

    if (!preg_match("/[0-9]/", $password)) {
        return "Password must contain number";
    }

    return null;
}

function validateRegister($name, $email, $password)
{
    $fields = [
        "name" => $name,
        "email" => $email,
        "password" => $password,
    ];

    foreach ($fields as $fieldName => $value) {
        if ($error = validateRequired($value, $fieldName)) {
            return $error;
        }
    }

    if ($error = validateEmail($email)) {
        return $error;
    }

    if ($error = uniqueEmail($email)) {
        return $error;
    }

    if ($error = validatePassword($password)) {
        return $error;
    }
}
function validateLogin($email, $password)
{
    $fields = [
        "email" => $email,
        "password" => $password,
    ];

    foreach ($fields as $fieldName => $value) {
        if ($error = validateRequired($value, $fieldName)) {
            return $error;
        }
    }

    if ($error = validateEmail($email)) {
        return $error;
    }
}
