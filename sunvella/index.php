<?php require 'config.php';
$title = 'Home';
require 'includes/header.php'; ?>
<section id="home" class="slider" aria-roledescription="carousel">
    <?php foreach (BANNERS as $i => $slide):
        $b = banner_img($i + 1, $slide['image']); ?>
        <div class="slide s<?= $i % 3 ?><?= $i ? '' : ' on' ?>" <?php if ($b): ?>
                style="background:linear-gradient(90deg,#000b,#0003),url('<?= e($b) ?>') center/cover" <?php endif; ?>>
            <div>
                <h1><?= e($slide['title']) ?></h1>
                <p><?= e($slide['text']) ?></p>
                <a class="btn light" href="index.php?cat=<?= urlencode($slide['category']) ?>#products">Shop
                    <?= e($slide['category']) ?></a>
            </div>
            <?php if (!$b): ?><img src="<?= e(img($slide['product'])) ?>" alt=""><?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="dots"><?php for ($i = 1; $i <= 3; $i++)
        echo "<button aria-label=\"Show banner $i\"></button>"; ?></div>
</section>
<section id="about" class="wrap text">
    <h2>About SunVella</h2>
    <h3>What we offer</h3>
    <p>SunVella is an online sunglasses shop for US customers, with a compact collection spanning aviator, wayfarer,
        oversized, cat-eye, round, sport and classic shapes.</p>
    <h3>How we work</h3>
    <p>You email us about a style, we confirm availability, product specifications and total cost by email, and you
        choose whether to proceed.</p>
    <h3>Choosing a shape</h3>
    <p>Angular frames add definition and rounded frames soften strong lines, but the best pair is the one you enjoy
        wearing.</p>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php $cats = array_unique(array_column(PRODUCTS, 1));
$cat = is_string($_GET['cat'] ?? null) ? $_GET['cat'] : '';
if (!in_array($cat, $cats, true))
    $cat = ''; ?>
<section id="products" class="wrap">
    <h2><?= e($cat ?: 'All sunglasses') ?></h2>
    <p>Styles for men and women. Choose by shape, not by label.</p>
    <div class="cats"><a
            href="index.php#products">All</a><?php foreach ($cats as $c)
                echo '<a href="index.php?cat=' . urlencode($c) . '#products">' . e($c) . '</a>'; ?>
    </div>
    <?php foreach ($cats as $c) {
        if ($cat && $c !== $cat)
            continue;
        echo '<h2>' . e($c) . '</h2><div class="grid">';
        foreach (PRODUCTS as $s => $p)
            if ($p[1] === $c)
                card($s);
        echo '</div>';
    } ?>
</section>
<section id="pricing" class="wrap">
    <h2>Pricing</h2>
    <p>Per pair in US dollars, before shipping and any sales tax. We confirm the full total in writing before you pay.
    </p>
    <div class="scroll">
        <table>
            <tr>
                <th>Style</th>
                <th>Category</th>
                <th>Price</th>
            </tr>
            <?php foreach (PRODUCTS as [$n, $c, $pr])
                echo '<tr><td>' . e($n) . '</td><td>' . e($c) . '</td><td>' . money($pr) . '</td></tr>'; ?>
        </table>
    </div>
    <p><a class="btn" href="#products">Shop sunglasses</a></p>
</section>
<section class="wrap">
    <h2>How to order</h2>
    <ol>
        <li>Choose a style and select “Email to order”.</li>
        <li>Send us your questions and shipping ZIP code.</li>
        <li>We reply with availability, lens details, shipping, tax and total before you pay.</li>
    </ol>
</section>
<section id="faq" class="wrap text">
    <h2>Frequently asked questions</h2>
    <details>
        <summary>How do I order?</summary>
        <p>Select “Email to order” on a style. Your email app opens with the style name filled in.</p>
    </details>
    <details>
        <summary>Do I pay on this website?</summary>
        <p>No. The website takes no payment and collects no card details.</p>
    </details>
    <details>
        <summary>Are the lenses UV protective or polarized?</summary>
        <p>Ask us before buying. We confirm the specifications of the exact pair in writing.</p>
    </details>
    <details>
        <summary>What size are the frames?</summary>
        <p>Email us for lens, bridge and temple measurements.</p>
    </details>
    <details>
        <summary>What about shipping?</summary>
        <p>Cost and estimated delivery date come with our reply.</p>
    </details>
    <p>Contact: <a href="mailto:<?= e(BUSINESS_EMAIL) ?>"><?= e(BUSINESS_EMAIL) ?></a></p>
</section>
<?php require 'includes/footer.php';