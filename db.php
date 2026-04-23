<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "todo_db";

$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    die("error al conectarse " . mysqli_connect_error());
}
?>