<!-- Form Submission, PHP Validation and Redirection -->
 <!-- Handles form input and saves it in the database -->
<?php

require_once "database.php";

// Simple PHP Validation
$fields = ['matricule', 'email', 'firstname', 'lastname', 'dateofbirth', 'placeofbirth'];

foreach ($fields as $field) {
    if (Empty($_POST[$field])) {
        die("Error: All fields are required.");
    }
}

// Sanitize inputs
$matricule = $_POST['matricule'];
$email = $_POST['email'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$dateofbirth = $_POST['dateofbirth'];
$placeofbirth = $_POST['placeofbirth'];

$sql = "INSERT INTO students (matricule, email, firstname, lastname, dateofbirth, placeofbirth)
VALUES (?, ?, ?, ?, ?, ?)";

$stmt = $connection->prepare($sql);
$stmt->bind_param("ssssss", $matricule, $email, $firstname, $lastname, $dateofbirth, $placeofbirth);

if ($stmt->execute()) {
    header("Location: index.php?success=1");
    exit();
} else {
    echo "Error: " . $connection->error;
}

$stmt->close();
$conn->close();
?>