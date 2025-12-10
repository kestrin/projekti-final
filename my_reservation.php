<?php
session_start();
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}

$uid = $_SESSION['user_id'];

$res = $conn->query("
   SELECT r.id, rooms.room_number, r.check_in, r.check_out
   FROM reservations r
   JOIN rooms ON r.room_id = rooms.id
   WHERE r.user_id = $uid
");
?>

<h2>My Reservations</h2>
<?php while ($row = $res->fetch_assoc()): ?>
    <div>
        Room <?= $row['room_number'] ?> |
        <?= $row['check_in'] ?> → <?= $row['check_out'] ?>
    </div>
<?php endwhile; ?>

<a href="index.php">Back</a>