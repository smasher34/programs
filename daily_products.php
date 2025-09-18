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
    <style>
        .products-container {
            max-width: 600px;
            margin: 48px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(35,40,52,0.08);
            padding: 32px 24px;
            position: relative;
            min-height: 400px;
        }
        .heading-bar {
            margin-bottom: 24px;
            position: relative;
        }
        .heading-bar h3 {
            color: #232834;
            font-size: 1.3em;
            font-weight: bold;
            margin: 0 0 8px 0;
            text-decoration: underline;
            text-underline-offset: 8px;
            text-decoration-thickness: 5px;
            text-decoration-color: #e53935;
            display: inline-block;
            position: relative;
        }
        .heading-bar .divider {
            position: absolute;
            left: 0;
            bottom: 0;
            width: 100%;
            height: 7px;
            background: #e53935;
        }
        .heading-bar .divider-vert {
            position: absolute;
            left: 50%;
            bottom: -7px;
            width: 7px;
            height: 24px;
            background: #e53935;
            transform: translateX(-50%);
        }
        .nav-btns {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }
        .nav-btn {
            background: #fff;
            color: #e53935;
            border: 2px solid #e53935;
            border-radius: 8px 8px 0 0;
            padding: 10px 22px;
            font-size: 1.1em;
            cursor: pointer;
            margin-right: 4px;
            transition: background 0.2s, color 0.2s;
        }
        .nav-btn.selected {
            background: #232834;
            color: #fff;
        }
        .side-nav {
            float: left;
            width: 160px;
            margin-right: 24px;
        }
        .side-nav button {
            display: block;
            width: 100%;
            background: #fff;
            color: #e53935;
            border: 1px solid #e53935;
            border-radius: 6px;
            margin-bottom: 10px;
            padding: 10px 0;
            font-size: 1em;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
        }
        .side-nav button.selected, .side-nav button:hover {
            background: #232834;
            color: #fff;
        }
        .back-arrow {
            font-size: 1.5em;
            color: #e53935;
            cursor: pointer;
            margin-bottom: 18px;
            display: inline-block;
        }
        .cards-area {
            position: relative;
            min-height: 220px;
        }
        .product-card {
            position: absolute;
            min-width: 120px;
            min-height: 70px;
            background: #232834;
            color: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(35,40,52,0.08);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-size: 1.1em;
            font-weight: bold;
            padding: 18px 18px 10px 18px;
            opacity: 0.95;
            animation: floatCard 8s infinite linear;
        }
        @keyframes floatCard {
            0% { transform: translateY(0) translateX(0);}
            20% { transform: translateY(-10px) translateX(10px);}
            40% { transform: translateY(10px) translateX(-10px);}
            60% { transform: translateY(-5px) translateX(15px);}
            80% { transform: translateY(10px) translateX(-5px);}
            100% { transform: translateY(0) translateX(0);}
        }
        .usdt-tag {
            text-align: right;
            color: #232834;
            font-weight: bold;
            font-size: 1.1em;
            margin-top: 18px;
        }
    </style>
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
