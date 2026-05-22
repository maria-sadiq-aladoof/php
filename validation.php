<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = htmlspecialchars(trim($_POST['email']));
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {

        echo "Please fill all fields";
    } else {

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

            echo "Valid Email <br>";
        } else {

            echo "Invalid Email <br>";
        }

        if (strlen($password) >= 8) {

            echo "Valid Password";
        } else {

            echo "Password too short";
        }
    }
}
