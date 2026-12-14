<?php
$days = array(
    "Dimanche",
    "Lundi",
    "Mardi",
    "Mercredi",
    "Jeudi",
    "Vendredi",
    "Samedi"
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Days of the Week</title>
</head>
<body>
    <p>
        <?php
        foreach ($days as $day) {
            echo $day . "<br>";
        }
        ?>
    </p>
</body>
</html>
