<?php
$marks = array(85, 85, 95);

$marks[1] = 90;

$ave = ($marks[0] + $marks[1] + $marks[2]) / 3;

if ($ave >= 50) {
    $status = "PASSED";
} else {
    $status = "FAILED";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>PHP Basics</title>
</head>
<body>
    <p>Average: <?php echo $ave; ?></p>
    <p>Status: <?php echo $status; ?></p>
</body>
</html>
