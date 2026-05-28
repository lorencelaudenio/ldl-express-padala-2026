<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$message = "";

if (isset($_POST['register'])) {

    $fullname = trim($_POST['fullname']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $message = "<div class='alert error'>Passwords do not match.</div>";
    } else {

        // check if email exists
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "<div class='alert error'>Email already exists.</div>";
        } else {

            $hashed = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
                INSERT INTO users (fullname, email, password, role)
                VALUES (?, ?, ?, 'customer')
            ");

            $stmt->bind_param("sss", $fullname, $email, $hashed);

            if ($stmt->execute()) {
                $message = "<div class='alert success'>Registration successful! You can now login.</div>";
            } else {
                $message = "<div class='alert error'>Something went wrong.</div>";
            }
        }
    }
}
?>

<h2>Register</h2>

<?php echo $message; ?>

<form method="POST" class="form-box">

    <input type="text" name="fullname" placeholder="Full Name" required>

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <input type="password" name="confirm_password" placeholder="Confirm Password" required>

    <button type="submit" name="register" class="btn">Create Account</button>

</form>

<?php include 'includes/footer.php'; ?>