<?php require 'config.php';
$title = 'Refund';
require 'includes/header.php'; ?>
<section class="wrap text">
    <h1>Refund Policy</h1>
    <h2>Return window</h2>
    <p>Request a return within 30 days of delivery. Items must be unworn, unscratched and in original packaging.</p>
    <h2>How to start</h2>
    <p>Email your order reference and reason. We reply with instructions.</p>
    <h2>Return shipping</h2>
    <p>You pay it unless the item is faulty, damaged or incorrect.</p>
    <h2>Refunds</h2>
    <p>Issued to the original payment method within 10 business days after inspection.</p>
    <h2>Your rights</h2>
    <p>Nothing here limits rights under applicable law.</p>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php require 'includes/footer.php';