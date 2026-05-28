<?php
session_start();

include '../includes/db.php';
include '../includes/header.php';

/* ADMIN ONLY */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit;
}

$message = "";

/* UPDATE ROLE + BRANCH */
if (isset($_POST['update_role'])) {

    $user_id = intval($_POST['user_id']);
    $role = $_POST['role'];

    // branch_id can be NULL
    $branch_id = !empty($_POST['branch_id'])
        ? intval($_POST['branch_id'])
        : null;

    $stmt = $conn->prepare("
        UPDATE users
        SET role = ?, branch_id = ?
        WHERE id = ?
    ");

    $stmt->bind_param("sii", $role, $branch_id, $user_id);

    if ($stmt->execute()) {
        $message = "<div class='alert success'>User updated successfully.</div>";
    } else {
        $message = "<div class='alert error'>Failed to update user.</div>";
    }
}

/* GET USERS */
$users = $conn->query("
    SELECT *
    FROM users
    ORDER BY id DESC
");

/* GET BRANCHES */
$branches = $conn->query("
    SELECT *
    FROM branches
    ORDER BY branch_name ASC
");

/* STORE BRANCHES */
$branchList = [];

while ($b = $branches->fetch_assoc()) {
    $branchList[] = $b;
}
?>

<h2>Admin Settings</h2>

<?= $message ?>

<div class="table-responsive">

<table class="table">

    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Branch</th>
        <th>Action</th>
    </tr>

<?php while ($u = $users->fetch_assoc()): ?>

<tr>

<form method="POST">

    <td>
        <?= $u['id'] ?>
    </td>

    <td>
        <?= htmlspecialchars($u['fullname']) ?>
    </td>

    <td>
        <?= htmlspecialchars($u['email']) ?>
    </td>

    <!-- ROLE -->
    <td>
        <select name="role" required>

            <option value="customer"
                <?= $u['role'] === 'customer' ? 'selected' : '' ?>>
                Customer
            </option>

            <option value="agent"
                <?= $u['role'] === 'agent' ? 'selected' : '' ?>>
                Agent
            </option>

            <option value="admin"
                <?= $u['role'] === 'admin' ? 'selected' : '' ?>>
                Admin
            </option>

        </select>
    </td>

    <!-- BRANCH -->
    <td>

        <select name="branch_id">

            <option value="">
                No Branch
            </option>

            <?php foreach ($branchList as $branch): ?>

                <option
                    value="<?= $branch['id'] ?>"
                    <?= ($u['branch_id'] == $branch['id']) ? 'selected' : '' ?>
                >
                    <?= $branch['branch_name'] ?> - <?= $branch['city'] ?>
                </option>

            <?php endforeach; ?>

        </select>

    </td>

    <!-- ACTION -->
    <td>

        <input
            type="hidden"
            name="user_id"
            value="<?= $u['id'] ?>"
        >

        <button
            type="submit"
            name="update_role"
            class="btn"
        >
            Save
        </button>

    </td>

</form>

</tr>

<?php endwhile; ?>

</table>

</div>

<?php include '../includes/footer.php'; ?>