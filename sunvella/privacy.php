<?php require 'config.php';
$title = 'Privacy';
require 'includes/header.php'; ?>
<section class="wrap text">
    <h1>Privacy Policy</h1>
    <h2>What we collect</h2>
    <p>Your name, email, shipping address, notes and cart contents when you send a request.</p>
    <h2>How we use it</h2>
    <p>To answer and fulfil requests, support you, prevent abuse and meet legal duties. We do not sell your information.
    </p>
    <h2>Who handles it</h2>
    <p>Hosting and email providers, plus delivery and payment providers if you proceed.</p>
    <h2>Cookies and fonts</h2>
    <p>An essential session cookie holds your cart. Google Fonts receives your IP address when fonts load.</p>
    <h2>Retention and security</h2>
    <p>Records are kept as needed for orders, accounting and law. No online system is completely secure.</p>
    <h2>Your choices</h2>
    <p>Email us to access, correct or delete your information. State law may give further rights.</p>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php require 'includes/footer.php';