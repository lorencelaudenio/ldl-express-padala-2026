<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// BLOCK CUSTOMER ROLE
if ($_SESSION['role'] === 'customer') {
    header("Location: index.php");
    exit;
}

include 'includes/header.php';
include 'includes/db.php';

$message = "";
$branches = $conn->query("SELECT * FROM branches");
?>

<h2>Send Money</h2>

<?php
if (isset($_POST['send'])) {

    $sender_name = $_POST['sender_name'];
    $sender_phone = $_POST['sender_phone'];

    $receiver_name = $_POST['receiver_name'];
    $receiver_phone = $_POST['receiver_phone'];

    $amount = floatval($_POST['amount']);
    $branch_id = $_POST['branch_id']; // ✅ FIXED
    $created_by = $_SESSION['user_id'];

    // Fee computation
    $fee = ($amount <= 1000) ? 50 : $amount * 0.05;
    $total = $amount + $fee;

    // Reference + Claim code
    $reference_no = 'LDL-' . date('Ymd') . '-' . rand(1000,9999);
    $claim_code = rand(100000,999999);

    //check if customer exist
    $customer_email = $_POST['customer_email'] ?? null;
    $customer_id = 0;

    if ($customer_email) {

        $stmt = $conn->prepare("
            SELECT id 
            FROM users 
            WHERE email = ? AND role = 'customer'
            LIMIT 1
        ");
        $stmt->bind_param("s", $customer_email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($row = $res->fetch_assoc()) {
            $customer_id = $row['id']; // ✅ FOUND → BIND
        }
    }

    $stmt = $conn->prepare("
    INSERT INTO transactions 
    (reference_no, sender_name, sender_phone, receiver_name, receiver_phone, amount, fee, claim_code, status, branch_id, created_by, customer_id)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?, ?, ?)
    ");

    $stmt->bind_param(
    "sssssddiisi",
    $reference_no,
    $sender_name,
    $sender_phone,
    $receiver_name,
    $receiver_phone,
    $amount,
    $fee,
    $claim_code,
    $branch_id,
    $created_by,
    $customer_id
    );

    if ($stmt->execute()) {

        header("Location: receipt.php?ref=" . urlencode($reference_no));
        exit;

    } else {
        $message = "<div class='alert error'>Error creating transaction.</div>";
    }
}
?>

<?php echo $message; ?>

<form method="POST" class="form-box">

    <h3>Sender Details</h3>
    <input type="text" name="sender_name" placeholder="Sender Name" required>
    <input type="text" name="sender_phone" placeholder="Sender Phone" required>

    <h3>Receiver Details</h3>
    <input type="text" name="receiver_name" placeholder="Receiver Name" required>
    <input type="text" name="receiver_phone" placeholder="Receiver Phone" required>

    <h3>Amount</h3>
    <input type="number" step="0.01" name="amount" placeholder="Enter Amount" required>

    <select name="branch_id" required>
        <option value="">Select Branch</option>

        <?php while ($b = $branches->fetch_assoc()): ?>
            <option value="<?= $b['id'] ?>">
                <?= $b['branch_name'] ?> - <?= $b['city'] ?>
            </option>
        <?php endwhile; ?>

    </select>

    <h3>Ask for Email (Optional)</h3>

    <input type="text" name="customer_email" placeholder="Enter customer email">

    <button type="submit" name="send" class="btn">Send Money</button>

</form>

<?php include 'includes/footer.php'; ?>