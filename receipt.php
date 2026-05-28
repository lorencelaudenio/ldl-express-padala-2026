<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['ref'])) {
    echo "<div class='alert error'>No reference number provided.</div>";
    include 'includes/footer.php';
    exit;
}

$ref = $_GET['ref'];

$stmt = $conn->prepare("
SELECT * FROM transactions WHERE reference_no = ?
");

$stmt->bind_param("s", $ref);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) {
    echo "<div class='alert error'>Transaction not found.</div>";
    include 'includes/footer.php';
    exit;
}
?>

<div class="receipt-box">

    <h2>Transaction Receipt</h2>

    <p><b>Reference No:</b> <?= $data['reference_no'] ?></p>
    <p><b>Date:</b> <?= $data['created_at'] ?></p>

    <hr>

    <h3>Sender</h3>
    <p><?= $data['sender_name'] ?></p>
    <p><?= $data['sender_phone'] ?></p>

    <h3>Receiver</h3>
    <p><?= $data['receiver_name'] ?></p>
    <p><?= $data['receiver_phone'] ?></p>

    <hr>

    <p><b>Amount:</b> ₱<?= number_format($data['amount'],2) ?></p>
    <p><b>Fee:</b> ₱<?= number_format($data['fee'],2) ?></p>
    <p><b>Status:</b> <?= $data['status'] ?></p>

    <hr>

    <p><b>Branch:</b> <?= $data['branch_name'] ?> - <?= $data['city'] ?></p>

    <p><b>Claim Code:</b> <?= $data['claim_code'] ?></p>

    <button onclick="window.print()" class="btn">Print Receipt</button>

</div>

<?php include 'includes/footer.php'; ?>