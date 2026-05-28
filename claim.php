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

include 'includes/db.php';
include 'includes/header.php';

$message = "";
?>

<h2>Claim Money</h2>

<?php
if (isset($_POST['claim'])) {

    $reference = trim($_POST['reference_no']);
    $claim_code = trim($_POST['claim_code']);

    // Check transaction
    $stmt = $conn->prepare("
        SELECT id, status 
        FROM transactions 
        WHERE reference_no = ? AND claim_code = ?
    ");

    $stmt->bind_param("ss", $reference, $claim_code);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if ($row) {

        if ($row['status'] == 'claimed') {
            $message = "<div class='alert error'>Already claimed.</div>";
        } else {

            // Update status to claimed
            $update = $conn->prepare("
                UPDATE transactions 
                SET status = 'claimed', claimed_at = NOW() 
                WHERE reference_no = ?
            ");

            $update->bind_param("s", $reference);

            if ($update->execute()) {
                $message = "<div class='alert success'>Money successfully claimed!</div>";
            } else {
                $message = "<div class='alert error'>Failed to claim transaction.</div>";
            }
        }

    } else {
        $message = "<div class='alert error'>Invalid reference number or claim code.</div>";
    }
}
?>

<?php echo $message; ?>

<form method="POST" class="form-box">

    <input type="text" name="reference_no" placeholder="Reference Number" required>

    <input type="text" name="claim_code" placeholder="Claim Code" required>

    <button type="submit" name="claim" class="btn">Claim Money</button>

</form>

<?php include 'includes/footer.php'; ?>