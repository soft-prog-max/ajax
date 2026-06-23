<!DOCTYPE html>
<html>
<head>
    <title>CRUD AJAX PHP</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<h2>Student CRUD System</h2>

<input type="hidden" id="student_id">

<input type="text" id="name" placeholder="Name">
<input type="text" id="course" placeholder="Course">
<input type="text" id="year_level" placeholder="Year Level">

<button id="save">Save</button>
<button id="update">Update</button>

<hr>

<h3>Student List</h3>
<table border="1" width="100%">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Course</th>
            <th>Year Level</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="data"></tbody>
</table>

<script src="script.js"></script>

</body>
</html>