<?php
session_start();
include "config/database.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['reserve'])) {

    $user_id = $_SESSION['user_id'];
    $table_id = $_POST['table_id'];
    $date = $_POST['reservation_date'];
    $time = $_POST['reservation_time'];
    $guests = $_POST['number_of_guests'];

    $check = "SELECT * FROM reservations
              WHERE table_id='$table_id'
              AND reservation_date='$date'
              AND reservation_time='$time'
              AND status != 'Cancelled'";

    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {

        echo "Sorry! This table is already reserved for this date and time.";

    } else {

        $sql = "INSERT INTO reservations
                (user_id, table_id, reservation_date, reservation_time, number_of_guests)
                VALUES ('$user_id', '$table_id', '$date', '$time', '$guests')";

        if (mysqli_query($conn, $sql)) {
            echo "Table Reserved Successfully!";
        } else {
            echo "Reservation Failed!";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reserve a Table</title>
</head>

<body>

<h2>🍽️ Reserve a Table</h2>

<p>Welcome, <?php echo $_SESSION['name']; ?>!</p>

<form method="POST">

    <label>Select Table:</label>

    <select name="table_id" required>

        <?php

        $result = mysqli_query(
            $conn,
            "SELECT * FROM tables WHERE status='Available'"
        );

        while ($row = mysqli_fetch_assoc($result)) {

            echo "<option value='".$row['table_id']."'>";
            echo "Table ".$row['table_number']." - ".$row['capacity']." people";
            echo "</option>";

        }

        ?>

    </select>

    <br><br>

    <label>Date:</label>

    <input type="date"
           name="reservation_date"
           min="<?php echo date('Y-m-d'); ?>"
           required>

    <br><br>

    <label>Time:</label>

    <input type="time"
           name="reservation_time"
           required>

    <br><br>

    <label>Number of Guests:</label>

    <input type="number"
           name="number_of_guests"
           min="1"
           required>

    <br><br>

    <button type="submit" name="reserve">
        Reserve Table
    </button>

</form>

<br>

<a href="my_reservations.php">My Reservations</a>

<br><br>

<a href="logout.php">Logout</a>

<br><br>

<a href="index.php">Back to Home</a>

</body>
</html>