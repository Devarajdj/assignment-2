<?php
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$course = $_POST['course'];
$address = $_POST['address'];
?>
<!DOCTYPE html>
<html><head><title>Success</title>
<link rel="stylesheet" href="style.css"></head>
<body>
<div class="container" style="text-align:center">
<h2 style="color:green">✅ Registration Successful!</h2>
<h3>Your Details</h3>
<p><b>Name:</b> <?php echo $name; ?></p>
<p><b>Email:</b> <?php echo $email; ?></p>
<p><b>Phone:</b> <?php echo $phone; ?></p>
<p><b>Gender:</b> <?php echo $gender; ?></p>
<p><b>Course:</b> <?php echo $course; ?></p>
<p><b>Address:</b> <?php echo $address; ?></p>
<button onclick="window.print()">Print Details</button>
<br><br>
<a href="index.html">Go Back</a>
</div>
</body></html>
