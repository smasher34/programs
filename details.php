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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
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
