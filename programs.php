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
