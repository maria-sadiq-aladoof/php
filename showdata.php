<?php
include 'data.php'
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <h6>name: <?= $name ?></h6>
    <p>age: <?= $age ?></p>
    <p>major: <?= $major ?></p>
    <ui class="">
        <h3>skills:</h3>
        <?php
        foreach ($skills as $skill) {
            echo "<li>$skills</li>";
        }
        ?>
    </ui>
    <?php
    if ($hasExperience) {
        echo "<p>مطور خبير </p>";
    } else {
        echo "<p>مطور مبتدئ</p>";
    }
    ?>

</body>

</html>