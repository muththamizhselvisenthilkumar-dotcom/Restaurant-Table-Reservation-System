<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT reservations.*, tables.table_number, tables.capacity
        FROM reservations
        JOIN tables ON reservations.table_id = tables.table_id
        WHERE reservations.user_id = '$user_id'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Reservations</title>
</head>

<body>

<h2>📋 My Reservations</h2>

<p>Welcome, <?php echo $_SESSION['name']; ?>!</p>

<?php

if (mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

?>

        <hr>

        <p>
            <strong>Table:</strong>
            <?php echo $row['table_number']; ?>
        </p>

        <p>
            <strong>Date:</strong>
            <?php echo $row['reservation_date']; ?>
        </p>

        <p>
            <strong>Time:</strong>
            <?php echo $row['reservation_time']; ?>
        </p>

        <p>
            <strong>Guests:</strong>
            <?php echo $row['number_of_guests']; ?>
        </p>

        <p>
            <strong>Status:</strong>
            <?php echo $row['status']; ?>
        </p>

<?php

    }

} else {

    echo "<p>No reservations found.</p>";

}

?>

<br>

<a href="reserve.php">Reserve Another Table</a>

<br><br>

<a href="logout.php">Logout</a>

<br><br>

<a href="index.php">Back to Home</a>

</body>
</html>