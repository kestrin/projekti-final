<?php
require 'config.php';

if ($_POST) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$pass')";
    $conn->query($sql);

    echo "Registration successful. <a href='login.php'>Login</a>";
}
?>

<form method="post">
    Name: <input name="name"><br>
    Email: <input name="email"><br>
    Password: <input name="password" type="password"><br>
    <button>Register</button>
</form>