<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$room_id = $_GET['id'];

if ($_POST) {
    $check_in = $_POST['check_in'];
    $check_out = $_POST['check_out'];
    $uid = $_SESSION['user_id'];

    $sql = "INSERT INTO reservations (user_id, room_id, check_in, check_out)
            VALUES ($uid, $room_id, '$check_in', '$check_out')";
    $conn->query($sql);

    echo "Reservation complete! <a href='my_reservations.php'>View reservations</a>";
    exit;
}
?>

<form method="post">
    Check-in: <input type="date" name="check_in"><br>
    Check-out: <input type="date" name="check_out"><br>
    <button>Reserve</button>
</form>