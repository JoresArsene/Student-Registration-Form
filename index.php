<?php

require_once "database.php";

// Query to select students from students table
$query = "SELECT * FROM students";

// Implement query and get result
$result = mysqli_query($connection, $query);

// Declare and define an empty array to save students
$students = [];

// Check if any student is returned from the database
if(mysqli_num_rows($result) > 0) {

    // Fetch all results and save in students array
    $students = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
/*
echo "<pre>";
print_r($students);
echo "</pre>";
*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>

    <style>
        h1 {
            text-align: center;
        }

        table, tr {
            width: 80%;
            margin: 0 auto;
            border: 1px solid black;
            border-collapse: collapse;
        }
    </style>
</head>
<body>
    <h1>Students</h1>
    <table>
        <tr>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Matricule</th>
            <th>Email</th>
        </tr>

        <?php foreach($students as $student): ?>
        <tr>
            <td><?= $student['firstname'] ?></td>
            <td><?= $student['lastname'] ?></td>
            <td><?= $student['matricule'] ?></td>
            <td><?= $student['email'] ?></td>
        </tr>

        <?php endforeach ?>

    </table>
    
</body>
</html>