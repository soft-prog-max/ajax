<?php
include "db.php";

$result = $conn->query("SELECT * FROM students");

while ($row = $result->fetch_assoc()) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['name']}</td>
        <td>{$row['course']}</td>
        <td>{$row['year_level']}</td>
        <td>
            <button class='edit' 
                data-id='{$row['id']}'
                data-name='{$row['name']}'
                data-course='{$row['course']}'
                data-year='{$row['year_level']}'>Edit</button>

            <button class='delete' data-id='{$row['id']}'>Delete</button>
        </td>
    </tr>";
}
?>