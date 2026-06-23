<?php
include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$course = $_POST['course'];
$year_level = $_POST['year_level'];

$sql = "UPDATE students SET 
        name='$name',
        course='$course',
        year_level='$year_level'
        WHERE id=$id";

$conn->query($sql);
?>