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
    <style>
        .submit-container {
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
        .usdt-tag {
            text-align: right;
            color: #232834;
            font-weight: bold;
            font-size: 1.1em;
            margin-top: 18px;
        }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; color: #232834; }
        input[type="text"], select {
            width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc;
        }
        input[type="file"] {
            margin-top: 8px;
        }
        .btn-main {
            background: #e53935;
            color: #fff;
            border: none;
            padding: 12px 0;
            width: 100%;
            border-radius: 6px;
            font-size: 1.1em;
            cursor: pointer;
            margin-bottom: 8px;
        }
    </style>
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
