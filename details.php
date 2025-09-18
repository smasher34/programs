<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save details logic here...
    header('Location: programs.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Wallet & Personal Details</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .details-container {
            max-width: 500px;
            margin: 60px auto;
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 4px 18px rgba(35,40,52,0.08);
            padding: 32px 24px;
        }
        .section-title {
            font-size: 1.3em;
            margin-bottom: 18px;
            color: #232834;
            font-weight: bold;
            text-align: center;
        }
        .form-group { margin-bottom: 18px; }
        label { display: block; margin-bottom: 6px; color: #232834; }
        input[type="text"], input[type="number"] {
            width: 100%; padding: 10px; border-radius: 6px; border: 1px solid #ccc;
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
</head>
<body>
    <div class="details-container">
        <form method="post">
            <div class="section-title">Personal Details</div>
            <div class="form-group">
                <label>Whatsapp NO:</label>
                <input type="text" name="whatsapp" required>
            </div>
            <div class="form-group">
                <label>Instagram Name:</label>
                <input type="text" name="instagram" required>
            </div>
            <div class="form-group">
                <label>Wallet NO:</label>
                <input type="text" name="walletno" required>
            </div>
            <div class="form-group">
                <label>Location:</label>
                <input type="text" name="location" required>
            </div>
            <div class="form-group">
                <label>Occupation:</label>
                <input type="text" name="occupation" required>
            </div>
            <div class="form-group">
                <label>Age:</label>
                <input type="number" name="age" required>
            </div>
            <button class="btn-main" type="submit">Update</button>
        </form>
    </div>
</body>
</html>
