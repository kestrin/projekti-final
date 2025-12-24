<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = $_POST["full_name"];
    $email = $_POST["email"];
    $check_in = $_POST["check_in"];
    $check_out = $_POST["check_out"];
    $room_type = $_POST["room_type"];
    $persons = $_POST["persons"];

    $stmt = $conn->prepare(
        "INSERT INTO reservations 
        (full_name, email, check_in, check_out, room_type, persons) 
        VALUES (?, ?, ?, ?, ?, ?)"
    );

    $stmt->bind_param(
        "sssssi",
        $full_name,
        $email,
        $check_in,
        $check_out,
        $room_type,
        $persons
    );

    if ($stmt->execute()) {
        echo "Rezervimi u ruajt me sukses!";
    } else {
        echo "Gabim gjatë rezervimit!";
    }

    $stmt->close();
    $conn->close();
}
?>
reserve.php
Displaying rezervo.html.