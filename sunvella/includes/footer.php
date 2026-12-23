</main>
<footer>
    <div class="cols">
        <div>
            <h3><?= SITE ?></h3>
            <p>Sunglasses for men and women, for customers in the United States.</p>
        </div>
        <div>
            <h4>Shop</h4><a href="index.php#products">All sunglasses</a><a href="index.php#pricing">Price list</a>
        </div>
        <div>
            <h4>Help</h4><a href="index.php#faq">FAQ</a><a href="index.php#about">About us</a><a
                href="refund.php">Refund Policy</a>
        </div>
        <div>
            <h4>Legal</h4><a href="privacy.php">Privacy Policy</a><a href="terms.php">Terms &amp; Conditions</a>
        </div>
        <div>
            <h4>Contact</h4><a
                href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a><?php if (BUSINESS_ADDRESS): ?>
                <p><?= e(BUSINESS_ADDRESS) ?></p><?php endif; ?>
        </div>
    </div>
    <p>&copy; <?= date('Y') ?> <?= SITE ?>.All rights reserved.</p>
</footer>
</body>

</html>