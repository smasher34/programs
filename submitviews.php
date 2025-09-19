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
$activeProducts = $products[$platform][$type];
$selectedProduct = $activeProducts[0];
if (isset($_GET['product']) && in_array($_GET['product'], $activeProducts)) {
    $selectedProduct = $_GET['product'];
}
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
    <title>Submit Views</title>
    <link rel="stylesheet" href="style.css">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script>
        function onProductChange(sel) {
            var url = new URL(window.location.href);
            url.searchParams.set('product', sel.value);
            window.location = url.toString();
        }
    </script>
</head>
<body>
    <div class="submit-container">
        <div class="side-nav">
            <?php
            echo sideBtn('Whatsapp', $platform=='whatsapp', 'submitviews.php?platform=whatsapp&type='.$type);
            echo sideBtn('Instagram', $platform=='instagram', 'submitviews.php?platform=instagram&type='.$type);
            echo sideBtn('Wallet', false, 'wallet.php');
            echo sideBtn('LogOut', false, 'logout.php');
            ?>
        </div>
        <div style="margin-left:180px;">
            <span class="back-arrow" onclick="window.history.back()"><i class="fa fa-arrow-left"></i></span>
            <div class="nav-btns">
                <?php
                echo navBtn('Pictures', $type=='pictures', "submitviews.php?platform=$platform&type=pictures");
                echo navBtn('Videos', $type=='videos', "submitviews.php?platform=$platform&type=videos");
                ?>
            </div>
            <div class="heading-bar">
                <h3><?php echo ucfirst($platform).' - '.ucfirst($type); ?></h3>
                <div class="divider"></div>
                <div class="divider-vert"></div>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Views:</label>
                    <input type="text" name="views" required>
                </div>
                <div class="form-group">
                    <label>Product:</label>
                    <select name="product" onchange="onProductChange(this)">
                        <?php foreach($activeProducts as $p): ?>
                        <option value="<?php echo $p; ?>" <?php if($selectedProduct==$p) echo 'selected'; ?>><?php echo $p; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Upload Screenshot:</label>
                    <input type="file" name="screenshot" required>
                </div>
                <button class="btn-main" type="submit">Submit Views</button>
            </form>
            <div class="usdt-tag">USDT : <?php echo $usdt; ?></div>
        </div>
    </div>
</body>
</html>
