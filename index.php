<?php
session_start();
include 'includes/header.php';
?>

<div class="landing-page">

    <!-- HERO SECTION -->
    <div class="hero">
        <h1>LDL Express Padala</h1>
        <p>Fast. Secure. Reliable Money Remittance Service</p>

        <a href="track.php" class="btn">Track Your Transaction</a>
    </div>

    <!-- SERVICES -->
    <div class="section">
        <h2>Our Services</h2>

        <div class="card">
            <h3>Send Money</h3>
            <p>Send funds securely through our nationwide branch network.</p>
        </div>

        <div class="card">
            <h3>Claim Money</h3>
            <p>Receive remittances quickly at any authorized branch.</p>
        </div>

        <div class="card">
            <h3>Branch Network</h3>
            <p>Trusted branches available for fast and safe transactions.</p>
        </div>

    </div>

    <!-- WHY CHOOSE US -->
    <div class="section">
        <h2>Why Choose Us?</h2>

        <ul>
            <li>✔ Fast transaction processing</li>
            <li>✔ Secure claim system with claim code</li>
            <li>✔ Nationwide branch support</li>
            <li>✔ Real-time transaction tracking</li>
        </ul>
    </div>

    <!-- CTA -->
    <div class="cta">
        <h2>Track Your Remittance Anytime</h2>
        <p>Just enter your reference number to get real-time updates.</p>

        <a href="track.php" class="btn">Go to Tracking</a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>