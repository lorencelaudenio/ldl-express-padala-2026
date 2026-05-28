<?php
session_start();
include '../includes/db.php';
include '../includes/header.php';

/* SECURITY CHECK */
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'customer') {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

/* GET CUSTOMER TRANSACTIONS */
$sql = "
SELECT t.*, b.branch_name, b.city
FROM transactions t
LEFT JOIN branches b ON t.branch_id = b.id
WHERE t.customer_id = ?
ORDER BY t.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>My Dashboard</h2>

<p>Welcome! Here are your transactions.</p>

<table class="table">
    <tr>
        <th>Reference</th>
        <th>Receiver</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Branch</th>
        <th>Date</th>
    </tr>

<?php while ($row = $result->fetch_assoc()): ?>

<tr>
    <td><?= htmlspecialchars($row['reference_no']) ?></td>
    <td><?= htmlspecialchars($row['receiver_name']) ?></td>
    <td>₱<?= number_format($row['amount'], 2) ?></td>

    <td>
        <span class="status <?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>

    <td>
        <?= $row['branch_name'] ?> - <?= $row['city'] ?>
    </td>

    <td><?= date("M d, Y h:i A", strtotime($row['created_at'])) ?></td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>