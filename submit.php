<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("Invalid request method.");
}

function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

$fullName = cleanInput($_POST["fullName"] ?? "");
$email = cleanInput($_POST["email"] ?? "");
$phone = cleanInput($_POST["phone"] ?? "");
$dob = cleanInput($_POST["dob"] ?? "");
$gender = cleanInput($_POST["gender"] ?? "");
$course = cleanInput($_POST["course"] ?? "");
$address = cleanInput($_POST["address"] ?? "");

$errors = [];

if ($fullName === "") {
    $errors[] = "Full name is required.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "A valid email address is required.";
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    $errors[] = "Mobile number must contain exactly 10 digits.";
}

if ($dob === "") {
    $errors[] = "Date of birth is required.";
}

if ($gender === "") {
    $errors[] = "Gender is required.";
}

if ($course === "") {
    $errors[] = "Course is required.";
}

if ($address === "") {
    $errors[] = "Address is required.";
}

if (!empty($errors)) {
    echo "<div class='success-box'><h2>Submission Failed</h2>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo "</div>";
    exit;
}
?>

<div class="success-box">
    <h2>Registration Successful</h2>
    <p>Your application has been submitted successfully.</p>

    <div class="details">
        <p><strong>Full Name:</strong> <?php echo $fullName; ?></p>
        <p><strong>Email Address:</strong> <?php echo $email; ?></p>
        <p><strong>Mobile Number:</strong> <?php echo $phone; ?></p>
        <p><strong>Date of Birth:</strong> <?php echo $dob; ?></p>
        <p><strong>Gender:</strong> <?php echo $gender; ?></p>
        <p><strong>Course Applied For:</strong> <?php echo $course; ?></p>
        <p><strong>Address:</strong> <?php echo nl2br($address); ?></p>
    </div>
</div>
