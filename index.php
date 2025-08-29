<?php
$insert = false;
if (isset($_POST['name'])) {
    // set collection variable
    $server = "localhost";
    $username = "root";
    $password = "";
    
    // Connect to the database
    $con = mysqli_connect($server, $username, $password);
    
    if (!$con) {
        die("Connection to database failed due to: " . mysqli_connect_error());
    }

    // Collect post variables
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $desc = $_POST['desc'];
    
    $sql = "INSERT INTO `trip`.`trip` (`name`, `age`, `gender`, `email`, `phone`, `other`, `dt`) 
            VALUES ('$name', '$age', '$gender', '$email', '$phone', '$desc', current_timestamp())";

// execute the query

    if ($con->query($sql) === TRUE) {

        // flag for succesfull insertion
        $insert = true;
    } else {
        echo "ERROR: $sql <br> . $con->error";
    }

    $con->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome to travel form</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Story+Script&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <img class="bg" src="bg.jpg" alt="JNV Bageshwar" >
    <div class="container">
        <h3> Welcome to JNV bageshwar US trip Form</h3>
        <p>Enter your details and submit this form to conform your participation in the trip</p>
        
        <!-- <p class ="submitMsg">Thanks for submitting your form .we are happy to see you join us</p> -->

        <?php
        if ($insert == true) {
            echo "<p class='submitMsg'>Thanks for submitting your form. We are happy to see you join us.</p>";
        }
        ?>
        <form action="index.php" method="post">
            <input type="text" name="name" id="name" placeholder="enter your name">
            <input type="text" name="age" id="age" placeholder="enter your age">
            <input type="text" name="gender" id="gender" placeholder="enter your gender">
            <input type="email" name="email" id="email" placeholder="enter your email">
            <input type="phone" name="phone" id="phone" placeholder="enter your phone">
            <textarea name="desc" id="desc" cols="20" rows="10" placeholder="enter any other information"></textarea>
            <button class="btn">Submit</button>
            <button class="btn">Reset</button>

        </form>
    </div>
    <script src="index.js">

    </script>
</body>
</html>