<?php
include 'includes/db.php';
include 'includes/header.php';

$isStaff = isset($_SESSION['user_id']) &&
          ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'agent');

function maskName($name) {
    $parts = explode(" ", $name);
    $masked = "";

    foreach ($parts as $p) {
        $masked .= substr($p, 0, 1) . str_repeat("*", max(strlen($p)-1, 0)) . " ";
    }

    return trim($masked);
}
?>

<h2>Track Transaction</h2>

<form method="GET" class="form-box">
    <input type="text" name="ref" placeholder="Enter Reference Number" required>
    <button class="btn">Track</button>
</form>

<?php
if (isset($_GET['ref'])) {

    $ref = trim($_GET['ref']);

    $stmt = $conn->prepare("
        SELECT 
            t.reference_no,
            t.receiver_name,
            t.amount,
            t.fee,
            t.status,
            t.created_at,
            t.claimed_at,
            b.branch_name,
            b.city
        FROM transactions t
        LEFT JOIN branches b ON t.branch_id = b.id
        WHERE t.reference_no = ?
    ");

    $stmt->bind_param("s", $ref);
    $stmt->execute();

    $result = $stmt->get_result();
    $data = $result->fetch_assoc();

    if ($data) {
?>

<div class="alert success">

    <h3>Transaction Details</h3>

    <p><b>Reference:</b> <?= htmlspecialchars($data['reference_no']) ?></p>

    <p><b>Receiver:</b> <?= maskName($data['receiver_name']) ?></p>

    <p><b>Amount:</b> ₱<?= number_format($data['amount'], 2) ?></p>

    <p><b>Fee:</b> ₱<?= number_format($data['fee'], 2) ?></p>

    <p><b>Status:</b>
        <?php
            switch ($data['status']) {
                case 'pending':
                    echo "🟡 Pending";
                    break;
                case 'processing':
                    echo "🔵 Processing";
                    break;
                case 'ready_for_pickup':
                    echo "🟠 Ready for Pickup";
                    break;
                case 'claimed':
                    echo "🟢 Claimed";
                    break;
                default:
                    echo "⚫ Unknown";
            }
        ?>
    </p>

    <p><b>Created:</b> <?= $data['created_at'] ?></p>

    <?php if ($data['claimed_at']): ?>
        <p><b>Claimed At:</b> <?= $data['claimed_at'] ?></p>
    <?php endif; ?>

    <!-- 🔥 ONLY FOR ADMIN / AGENT -->
    <?php if ($isStaff): ?>
        <hr>
        <p><b>Branch:</b> <?= $data['branch_name'] ?> - <?= $data['city'] ?></p>
        <p><b>Age:</b> <?= $days ?> day(s)</p>
        <p><b>Status Alert:</b> <?= $overdueText ?></p>
    <?php endif; ?>

</div>

<?php
    } else {
        echo "<div class='alert error'>No transaction found.</div>";
    }
}
?>

<?php include 'includes/footer.php'; ?>