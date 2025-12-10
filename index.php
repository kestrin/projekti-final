<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$rooms = $conn->query("SELECT * FROM rooms");
?>

<h2>Available Rooms</h2>
<?php while ($r = $rooms->fetch_assoc()): ?>
    <div>
        Room <?= $r['room_number'] ?> - <?= $r['type'] ?> - $<?= $r['price'] ?>
        <a href="reserve.php?id=<?= $r['id'] ?>">Reserve</a>
    </div>
<?php endwhile; ?>

<a href="my_reservations.php">My Reservations</a>
<a href="logout.php">Logout</a> 