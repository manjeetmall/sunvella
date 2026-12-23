<?php
const SITE = 'SunVella';
const BUSINESS_EMAIL = 'orders@sunvella.com';
const BUSINESS_ADDRESS = '
350 Fifth Avenue, Suite 4200
New York, NY 10118
United States 🇺🇸'; 
const BANNERS = [
 ['image'=>'', 'title'=>'Meet the sun in style', 'text'=>'Aviator shapes with warm and cool lens tones.', 'category'=>'Aviator', 'product'=>'img1'],
 ['image'=>'', 'title'=>'Make an entrance', 'text'=>'Upswept cat-eye frames with vintage character.', 'category'=>'Cat-Eye', 'product'=>'img2'],
 ['image'=>'', 'title'=>'Built around movement', 'text'=>'A streamlined wraparound look for active days.', 'category'=>'Sport', 'product'=>'img3'],
];
const PRODUCTS = [
 'img4'=>['Meridian Aviator','Aviator',79,'Standard','A slim metal-look double bridge and teardrop lenses with a warm amber tone.'],
 'img5'=>['Skyline Aviator','Aviator',85,'Standard','A dark frame outline and cool smoke-blue lenses for a sharper take on the pilot shape.'],
 'img6'=>['Harbor Wayfarer','Wayfarer',69,'Standard','A bold angled frame in black with deep grey lenses that suits casual and smart outfits.'],
 'img7'=>['Canyon Wayfarer','Wayfarer',72,'Standard','The familiar trapezoid shape in a warm brown frame with brown lenses.'],
 'img8'=>['Riviera Oversized','Oversized',89,'Standard','Generous square lenses and a plum-toned frame for a statement look.'],
 'img9'=>['Sienna Cat-Eye','Cat-Eye',82,'Standard','Upswept corners and a rich red frame with a vintage-inspired feel.'],
 'img10'=>['Orbit Round','Round',65,'Standard','Circular lenses in a fine gold-tone frame with a relaxed, artistic character.'],
 'img11'=>['Velocity Sport','Sport',95,'Standard','A wraparound-style single lens with a streamlined outline for active days.'],
 'img12'=>['Heritage Classic','Classic Sunglasses',75,'Standard','Softly rounded rectangles with a tortoise-inspired brown frame for everyday wear.'],
];

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');

function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($n){ return '$' . number_format($n, 2); }
function img($slug){
  foreach (['jpg','png','webp','svg'] as $x) { $f="assets/img/$slug.$x"; if (is_file(__DIR__."/$f")) return $f.'?v='.filemtime(__DIR__."/$f"); }
  return '';
}
function banner_img($n,$file){
  $file=basename($file);
  if($file!=='' && is_file(__DIR__."/assets/img/$file")) return 'assets/img/'.rawurlencode($file).'?v='.filemtime(__DIR__."/assets/img/$file");
  return img("banner-$n");
}
function card($s){
  [$name,$cat,$price,,$desc]=PRODUCTS[$s]; ?>
  <article class="card">
    <div class="shot"><img src="<?=e(img($s))?>" alt="<?=e($name)?>" loading="lazy"></div>
    <p class="muted"><?=e($cat)?></p><h3><?=e($name)?></h3><p><?=e($desc)?></p>
    <strong><?=money($price)?></strong>
    <a class="btn" href="mailto:<?=e(BUSINESS_EMAIL)?>?subject=<?=rawurlencode('Order enquiry: '.$name)?>">Email to order</a>
  </article><?php
}