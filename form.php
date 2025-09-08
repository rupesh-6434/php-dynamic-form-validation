<?php
// form.php - Dynamic Form Generator with Validation

// Initialize error messages and form values
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'password' => '',
    'mobile' => '',
    'gender' => ''
];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form values
    $values['name'] = trim($_POST['name']);
    $values['email'] = trim($_POST['email']);
    $values['password'] = trim($_POST['password']);
    $values['mobile'] = trim($_POST['mobile']);
    $values['gender'] = $_POST['gender'] ?? '';

    // Validation
    if (empty($values['name']) || !preg_match("/^[a-zA-Z ]*$/", $values['name'])) {
        $errors['name'] = "Please enter a valid name (letters only).";
    }

    if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = "Invalid email format.";
    }

    if (strlen($values['password']) < 6) {
        $errors['password'] = "Password must be at least 6 characters long.";
    }

    if (!preg_match("/^[0-9]{10}$/", $values['mobile'])) {
        $errors['mobile'] = "Mobile number must be 10 digits.";
    }

    if (empty($values['gender'])) {
        $errors['gender'] = "Please select a gender.";
    }

    // If no errors, save data
    if (empty($errors)) {
        $data = implode(" | ", $values) . "\n";
        file_put_contents("responses.txt", $data, FILE_APPEND);
        echo "<p style='color:green;'>Form submitted successfully!</p>";
        $values = ['name' => '', 'email' => '', 'password' => '', 'mobile' => '', 'gender' => ''];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dynamic Form with Validation</title>
</head>
<body>
    <h2>Dynamic Form Example</h2>
    <form method="POST" action="">
        Name: <input type="text" name="name" value="<?= $values['name'] ?>"><br>
        <span style="color:red;"><?= $errors['name'] ?? '' ?></span><br>

        Email: <input type="text" name="email" value="<?= $values['email'] ?>"><br>
        <span style="color:red;"><?= $errors['email'] ?? '' ?></span><br>

        Password: <input type="password" name="password" value="<?= $values['password'] ?>"><br>
        <span style="color:red;"><?= $errors['password'] ?? '' ?></span><br>

        Mobile: <input type="text" name="mobile" value="<?= $values['mobile'] ?>"><br>
        <span style="color:red;"><?= $errors['mobile'] ?? '' ?></span><br>

        Gender:
        <input type="radio" name="gender" value="Male" <?= $values['gender']=="Male"?"checked":"" ?>> Male
        <input type="radio" name="gender" value="Female" <?= $values['gender']=="Female"?"checked":"" ?>> Female
        <br>
        <span style="color:red;"><?= $errors['gender'] ?? '' ?></span><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
