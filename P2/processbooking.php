<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstname = isset($_POST["firstname"]) ? htmlspecialchars($_POST["firstname"]) : "";
    $lastname = isset($_POST["lastname"]) ? htmlspecialchars($_POST["lastname"]) : "";
    $age = isset($_POST["age"]) ? htmlspecialchars($_POST["age"]) : "";
    $species = isset($_POST["species"]) ? htmlspecialchars($_POST["species"]) : "";
    $food = isset($_POST["food"]) ? htmlspecialchars($_POST["food"]) : "";
    $bookday = isset($_POST["bookday"]) ? htmlspecialchars($_POST["bookday"]) : "";
    $partysize = isset($_POST["partysize"]) ? htmlspecialchars($_POST["partysize"]) : "";

    $accom = isset($_POST["accom"]) ? "Yes" : "No";
    $fourday = isset($_POST["4day"]) ? "Yes" : "No";
    $tenday = isset($_POST["10day"]) ? "Yes" : "No";
} else {
    $firstname = "";
    $lastname = "";
    $age = "";
    $species = "";
    $food = "";
    $bookday = "";
    $partysize = "";
    $accom = "No";
    $fourday = "No";
    $tenday = "No";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Booking Confirmation</title>
</head>
<body>
    <h1>Rohirrim Tour Booking Confirmation</h1>
    <p>Thank you for your booking.</p>
    <p>Firstname: <?php echo $firstname; ?></p>
    <p>Lastname: <?php echo $lastname; ?></p>
    <p>Age: <?php echo $age; ?></p>
    <p>Species: <?php echo $species; ?></p>
    <p>Accommodation: <?php echo $accom; ?></p>
    <p>4 Day Tour: <?php echo $fourday; ?></p>
    <p>10 Day Tour: <?php echo $tenday; ?></p>
    <p>Menu preferences: <?php echo $food; ?></p>
    <p>Date: <?php echo $bookday; ?></p>
    <p>Number of travellers: <?php echo $partysize; ?></p>
</body>
</html>
