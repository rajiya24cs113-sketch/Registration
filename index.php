<?php
$submitted = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars(trim($_POST["name"]));
    $email = htmlspecialchars(trim($_POST["email"]));
    $phone = htmlspecialchars(trim($_POST["phone"]));
    $dob = htmlspecialchars($_POST["dob"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);
    $address = htmlspecialchars(trim($_POST["address"]));

    $submitted = true;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Online Student Registration</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<?php if (!$submitted) { ?>

    <h1>Student Registration Form</h1>
    <p class="subtitle">Fill in your details to register</p>

    <form method="POST" id="registrationForm">

        <label>Full Name</label>
        <input type="text" name="name" placeholder="Enter your full name" required>

        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone" placeholder="Enter 10 digit number"
               pattern="[0-9]{10}" required>

        <label>Date of Birth</label>
        <input type="date" name="dob" required>

        <label>Gender</label>
        <select name="gender" required>
            <option value="">Select Gender</option>
            <option value="Female">Female</option>
            <option value="Male">Male</option>
            <option value="Other">Other</option>
        </select>

        <label>Select Course</label>
        <select name="course" required>
            <option value="">Select Course</option>
            <option value="Computer Science">Computer Science</option>
            <option value="Information Science">Information Science</option>
            <option value="Electronics">Electronics</option>
            <option value="Mechanical">Mechanical</option>
            <option value="Civil">Civil</option>
        </select>

        <label>Address</label>
        <textarea name="address" placeholder="Enter your address"
                  rows="4" required></textarea>

        <button type="submit">Submit Registration</button>

    </form>

<?php } else { ?>

    <div class="success">

        <h1>Registration Successful!</h1>

        <p class="subtitle">Your details have been submitted successfully.</p>

        <div class="result">

            <h2>Student Information</h2>

            <p><b>Full Name:</b> <?php echo $name; ?></p>
            <p><b>Email:</b> <?php echo $email; ?></p>
            <p><b>Phone:</b> <?php echo $phone; ?></p>
            <p><b>Date of Birth:</b> <?php echo $dob; ?></p>
            <p><b>Gender:</b> <?php echo $gender; ?></p>
            <p><b>Course:</b> <?php echo $course; ?></p>
            <p><b>Address:</b> <?php echo nl2br($address); ?></p>

        </div>

        <button onclick="window.print()">Print Details</button>

        <a href="index.php" class="back">Register Another Student</a>

    </div>

<?php } ?>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="script.js"></script>

</body>
</html>