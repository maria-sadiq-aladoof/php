<?php

// if (
//     isset($_POST['email']) &&
//     isset($_POST['password'])
// ) {

//     $email = trim($_POST['email'], FILTER_SANITIZE_EMAIL);
//     $password = trim($_POST['password']);

//     if (empty($email) || empty($password)) {

//         echo "Please fill all fields";
//     } else {

//         echo "Login Success";

//         echo "<br>";
//         echo "Email: $email";
//     }
// } else {

//     echo "No Data";
// }


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($email) || empty($password)) {

        echo "Please fill all fields";
    } else {

        echo "Login Success";

        echo "<br>";
        echo "Email: $email";
    }
} else {

    echo "No Data";


    $email = trim($_POST['email']);

    $email = htmlspecialchars($email);
    $password = strlen($_POST['password']);
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo "Valid Email";
    } else {

        echo "Invalid Email";
    }
}
