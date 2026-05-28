<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT 
    u.id,
    u.fullname,
    u.email,
    u.password,
    u.role,
    u.branch_id,
    b.branch_name,
    b.city
FROM users u
LEFT JOIN branches b ON u.branch_id = b.id
WHERE u.email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        // Set session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['branch_id'] = $user['branch_id'];
        $_SESSION['branch_name'] = $user['branch_name'];
        $_SESSION['branch_city'] = $user['city'];

        /* REDIRECT BASED ON ROLE */
        if ($user['role'] === 'admin' || $user['role'] === 'agent') {
            header("Location: admin/dashboard.php");
            exit;
        } else {
            header("Location: customer/dashboard.php");
            exit;
        }

    } else {
        $error = "Invalid email or password.";
    }
}
?>

<h2>Login</h2>

<?php if ($error): ?>
    <div class="alert error"><?= $error ?></div>
<?php endif; ?>

<form method="POST" class="form-box">

    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Password" required>

    <button type="submit" name="login" class="btn">Login</button>

</form>
<p>Don't have an account? <a href="register.php">Register here</a></p>

<?php include 'includes/footer.php'; ?>