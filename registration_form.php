<?php
$success = isset($_GET['success']) && $_GET['success'] == 1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    
    <?php if ($success): ?>
        <p class="success">Student registered successfully!</p>
    <?php endif; ?>

    <form action="process.php" method="POST" onsubmit="return validateForm()">
        <h2>Students' Registry</h1>
        <legend>
            <div>
            <label for="matricule">Matricule</label><br>
            <input type="text" id="matricule" name="matricule" placeholder="Enter Your Matricule">
            </div><br>

            <div>
            <label for="email">E-mail</label><br>
            <input type="email" id="email" name="email" placeholder="Enter Your Email">
            </div><br>

            <div>
            <label for="firstname">First Name</label><br>
            <input type="text" id="firstname" name="firstname" placeholder="Enter Your First Name">
            </div><br>

            <div>
            <label for="lastname">Last Name</label><br>
            <input type="text" id="lastname" name="lastname" placeholder="Enter Your Last Name">
            </div><br>

            <div>
            <label for="dateofbirth">Date of Birth</label><br>
            <input type="date" id="dateofbirth" name="dateofbirth" placeholder="Enter Your DoB">
            </div><br>

            <div>
            <label for="placeofbirth">Place of Birth</label><br>
            <input type="text" id="placeofbirth" name="placeofbirth" placeholder="Enter Your PoB">
            </div><br>

            <button type="submit" onsubmit="return validateForm()">Register</button>
        </legend>
    </form>
    
</body>
</html>