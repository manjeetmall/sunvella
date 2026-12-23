<?php require 'config.php';
$title = 'Terms';
require 'includes/header.php'; ?>
<section class="wrap text">
    <h1>Terms &amp; Conditions</h1>
    <h2>Order requests</h2>
    <p>A request is an offer to buy. A contract forms when we confirm the total, you accept and payment is received.</p>
    <h2>Prices and errors</h2>
    <p>Prices are in USD, excluding shipping and tax. We tell you about any error and you may cancel.</p>
    <h2>Product images</h2>
    <p>Images and colors are indicative and vary between screens.</p>
    <h2>Safe use</h2>
    <p>Never look directly at the sun through sunglasses. Check suitability before using a pair for driving or sport.
    </p>
    <h2>Acceptable use</h2>
    <p>Do not submit false details or interfere with the site.</p>
    <h2>Liability and law</h2>
    <p>To the extent the law allows, liability is limited to the amount paid. Mandatory consumer protections still
        apply.</p>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php require 'includes/footer.php';