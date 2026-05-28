<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

session_start();

if (!isset($_SESSION['user_id']) || 
   ($_SESSION['role'] !== 'admin' && $_SESSION['role'] !== 'agent')) {
    header("Location: ../login.php");
    exit;
}

include '../includes/db.php';
include '../includes/header.php';

/* SECURITY CHECK */
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit;
}

$role = $_SESSION['role'];
$branch_id = $_SESSION['branch_id'] ?? null;

$where = "";

if ($role === 'agent' && !empty($branch_id)) {
    $where = " WHERE branch_id = " . intval($branch_id);
}
?>

<h2>Dashboard</h2>

<?php
// COUNTS
$total = $conn->query("
    SELECT COUNT(*) as c 
    FROM transactions
    $where
")->fetch_assoc()['c'];

$pending = $conn->query("
    SELECT COUNT(*) as c 
    FROM transactions
    $where
    " . ($where ? "AND" : "WHERE") . " status='pending'
")->fetch_assoc()['c'];

$processing = $conn->query("
    SELECT COUNT(*) as c 
    FROM transactions
    $where
    " . ($where ? "AND" : "WHERE") . " status='processing'
")->fetch_assoc()['c'];

$claimed = $conn->query("
    SELECT COUNT(*) as c 
    FROM transactions
    $where
    " . ($where ? "AND" : "WHERE") . " status='claimed'
")->fetch_assoc()['c'];

?>

<!-- DASHBOARD CARDS -->
<div class="dashboard-cards">

    <div class="card">
        <h3>Total Transactions</h3>
        <p><?= $total ?></p>
    </div>

    <div class="card">
        <h3>Pending</h3>
        <p><?= $pending ?></p>
    </div>

    <div class="card">
        <h3>Processing</h3>
        <p><?= $processing ?></p>
    </div>

    <div class="card">
        <h3>Claimed</h3>
        <p><?= $claimed ?></p>
    </div>

</div>

<!-- RECENT TRANSACTIONS -->
<h3>Recent Transactions</h3>

<table class="table">
    <tr>
        <th>Reference</th>
        <th>Receiver</th>
        <th>Amount</th>
        <th>Status</th>
        <th>Date</th>
        <th>Branch</th>
        <th>Days Overdue</th>
    </tr>

<?php
$sql = "
SELECT t.*, b.branch_name, b.city
FROM transactions t
LEFT JOIN branches b ON t.branch_id = b.id
WHERE 1=1
";

if ($role === 'agent' && !empty($branch_id)) {
    $sql .= " AND t.branch_id = " . intval($branch_id);
}

$sql .= " ORDER BY t.id DESC LIMIT 20";
$result = $conn->query($sql);



while ($row = $result->fetch_assoc()):
?>

<tr>
    <td><?= htmlspecialchars($row['reference_no']) ?></td>
    <td><?= htmlspecialchars($row['receiver_name']) ?></td>
    <td>₱<?= number_format($row['amount'], 2) ?></td>
    <td>
        <span class="status <?= $row['status'] ?>">
            <?= ucfirst($row['status']) ?>
        </span>
    </td>
    <td><?= date("M d, Y h:i A", strtotime($row['created_at'])) ?></td>
    <td><?= $row['branch_name'] ?> - <?= $row['city'] ?></td>
    <td>
        <?php
            $created = new DateTime($row['created_at']);
            $now = new DateTime();
            $days = $created->diff($now)->days;

            if ($days <= 1) {
                echo "🟢 $days day";
            } elseif ($days <= 3) {
                echo "🟡 $days days";
            } else {
                echo "🔴 $days days";
            }
        ?>
    </td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../includes/footer.php'; ?>