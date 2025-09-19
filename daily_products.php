<?php
$usdt = 129;
$platform = $_GET['platform'] ?? 'whatsapp';
$type = $_GET['type'] ?? 'pictures';

// Product lists by selection
$products = [
    'whatsapp' => [
        'pictures' => ['Bronze','Silver','Gold','Diamond','Platinum'],
        'videos' => ['Gold','Diamond','Platinum'],
    ],
    'instagram' => [
        'pictures' => ['Silver','Gold','Diamond','Platinum'],
        'videos' => ['Gold','Diamond','Platinum'],
    ]
];
// Prices for demo
$prices = [
    'Bronze' => '7.98',
    'Silver' => '13.99',
    'Gold' => '19.89',
    'Diamond' => '27.26',
    'Platinum' => '38.96',
];
$activeProducts = $products[$platform][$type];
function navBtn($label, $isActive, $url) {
    $cls = $isActive ? 'selected' : '';
    return "<button class=\"nav-btn $cls\" onclick=\"window.location='$url'\">$label</button>";
}
function sideBtn($label, $isActive, $url) {
    $cls = $isActive ? 'selected' : '';
    return "<button class=\"$cls\" onclick=\"window.location='$url'\">$label</button>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Daily Products</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        // Randomize card positions on each reload
        document.addEventListener('DOMContentLoaded', function() {
            let cards = document.querySelectorAll('.product-card');
            cards.forEach(function(card, i) {
                let x = Math.random() * 320;
                let y = Math.random() * 120;
                card.style.left = (x + 10) + 'px';
                card.style.top = (y + 10) + 'px';
                card.style.zIndex = 10 + i;
                card.style.animationDelay = (Math.random()*4) + 's';
            });
        });
    </script>
</head>
<body>
    <div class="products-container">
        <div class="side-nav">
            <?php
            echo sideBtn('Whatsapp', $platform=='whatsapp', 'daily_products.php?platform=whatsapp&type='.$type);
            echo sideBtn('Instagram', $platform=='instagram', 'daily_products.php?platform=instagram&type='.$type);
            echo sideBtn('Wallet', false, 'wallet.php');
            echo sideBtn('LogOut', false, 'logout.php');
            ?>
        </div>
        <div style="margin-left:180px;">
            <span class="back-arrow" onclick="window.history.back()"><i class="fa fa-arrow-left"></i></span>
            <div class="nav-btns">
                <?php
                echo navBtn('Pictures', $type=='pictures', "daily_products.php?platform=$platform&type=pictures");
                echo navBtn('Videos', $type=='videos', "daily_products.php?platform=$platform&type=videos");
                ?>
            </div>
            <div class="heading-bar">
                <h3><?php echo ucfirst($platform).' - '.ucfirst($type); ?></h3>
                <div class="divider"></div>
                <div class="divider-vert"></div>
            </div>
            <div class="cards-area" style="height:240px;position:relative;">
                <?php foreach($activeProducts as $i => $p): ?>
                <div class="product-card" style="top:<?php echo rand(10,120);?>px;left:<?php echo rand(10,320);?>px;">
                    <?php echo $p; ?><br>
                    <span style="font-size:0.9em;font-weight:normal;"><?php echo $prices[$p]; ?> USDT</span>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="usdt-tag">USDT : <?php echo $usdt; ?></div>
        </div>
    </div>
</body>
</html>
