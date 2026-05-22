 <?php

    /*
الاسم , العمر, التخصص , المهارات 
باستخدام variables , array ,echo
*/

    $name = "Maria";
    $age = 20;
    $major = "Computer Science";

    $skills = ["PHP", "HTML", "CSS", "Git"];

    echo "<h1>$name</h1>";
    echo "<p>Age: $age</p>";
    echo "<p>Major: $major</p>";

    echo "<h3>Skills:</h3>";

    foreach ($skills as $skill) {
        echo "<li>$skill</li>";
    }
