<?php
include "db.php";

$name = $_POST['name'];
$course = $_POST['course'];
$year_level = $_POST['year_level'];

$sql = "INSERT INTO students (name, course, year_level)
        VALUES ('$name', '$course', '$year_level')";

$conn->query($sql);
?>