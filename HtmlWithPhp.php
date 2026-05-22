<?php
include 'index.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Developer Profile</title>
</head>

<body>

    <h1>Name: <?= $name ?></h1>

    <p>Age: <?= $age ?></p>

    <p>Major: <?= $major ?></p>

    <h3>Skills:</h3>

    <ul>

        <?php
        foreach ($skills as $skill) {
            echo "<li>$skill</li>";
        }
        ?>

    </ul>

    <?php if ($hasExperience): ?>

        <p>Experienced Developer</p>

    <?php else: ?>

        <p>Beginner Developer</p>

    <?php endif; ?>

</body>

</html>