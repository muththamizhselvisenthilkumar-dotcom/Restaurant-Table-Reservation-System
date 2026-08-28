<?php
include "../config/database.php";

$sql = "SELECT reservations.*, users.name, users.email,
        tables.table_number
        FROM reservations
        JOIN users ON reservations.user_id = users.user_id
        JOIN tables ON reservations.table_id = tables.table_id";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
</head>

<body>

<h1>🔐 Admin Dashboard</h1>

<h2>All Reservations</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Customer</th>
    <th>Email</th>
    <th>Table</th>
    <th>Date</th>
    <th>Time</th>
    <th>Guests</th>
    <th>Status</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
?>

<tr>

    <td><?php echo $row['name']; ?></td>

    <td><?php echo $row['email']; ?></td>

    <td><?php echo $row['table_number']; ?></td>

    <td><?php echo $row['reservation_date']; ?></td>

    <td><?php echo $row['reservation_time']; ?></td>

    <td><?php echo $row['number_of_guests']; ?></td>

    <td><?php echo $row['status']; ?></td>

</tr>

<?php
}
?>

</table>

<br>

<a href="../index.php">Back to Home</a>

</body>
</html>