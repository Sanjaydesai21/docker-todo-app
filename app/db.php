<?php

$conn = mysqli_connect(
    "mysql-container",
    "root",
    "root",
    "todo_app"
);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

?>
