<?php
// Get selection from query params
$platform = $_GET['platform'] ?? 'whatsapp';
$type = $_GET['type'] ?? 'pictures';
$user = 'Martha';
$hour = date('G');
if ($hour < 12) $greeting = 'Good morning';
elseif ($hour < 18) $greeting = 'Good afternoon';
else $greeting = 'Good evening';
$usdt = 129;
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
    <title>Programs - HuntersNet</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <style>
        .programs-topbar {
            background: #232834;
            color: #fff;
            padding: 12px 24px;
            font-size: 1.1em;
            display: flex;
            align-items: center;
            justify-content: space-between;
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
        .usdt-tag {
            text-align: right;
            color: #232834;
            font-weight: bold;
            font-size: 1.1em;
            margin-top: 18px;
        }
        .main-content {
            margin-top: 28px;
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
        .main-actions {
            margin-left: 180px;
        }
        .main-actions button.action-btn {
            background: #e53935;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 16px 32px;
            margin: 10px 10px 0 0;
            font-size: 1.1em;
            cursor: pointer;
        }
        .back-arrow {
            font-size: 1.5em;
            color: #e53935;
            cursor: pointer;
            margin-bottom: 18px;
            display: inline-block;
        }
    </style>
</head>
<body>
    <div class="programs-topbar">
        <div><?php echo "$greeting, $user!"; ?></div>
        <div>USDT : <?php echo $usdt; ?></div>
    </div>
    <div class="container main-content">
        <div class="side-nav">
            <?php
            echo sideBtn('Whatsapp', $platform=='whatsapp', 'programs.php?platform=whatsapp&type='.$type);
            echo sideBtn('Instagram', $platform=='instagram', 'programs.php?platform=instagram&type='.$type);
            echo sideBtn('Wallet', false, 'wallet.php');
            echo sideBtn('LogOut', false, 'logout.php');
            ?>
        </div>
        <div class="main-actions">
            <span class="back-arrow" onclick="window.history.back()"><i class="fa fa-arrow-left"></i></span>
            <div class="nav-btns">
                <?php
                echo navBtn('Pictures', $type=='pictures', "programs.php?platform=$platform&type=pictures");
                echo navBtn('Videos', $type=='videos', "programs.php?platform=$platform&type=videos");
                ?>
            </div>
            <button class="action-btn" onclick="window.location='daily_products.php?platform=<?php echo $platform; ?>&type=<?php echo $type; ?>'">Daily Products</button>
            <button class="action-btn" onclick="window.location='submitviews.php?platform=<?php echo $platform; ?>&type=<?php echo $type; ?>'">Submit Views</button>
            <button class="action-btn">Display Ads</button>
        </div>
    </div>
</body>
</html>
