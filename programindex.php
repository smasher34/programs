<?php
$form = $_GET['form'] ?? 'signin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Programs - SignIn/SignUp</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    
    <script>
        function showSignUp() {
            document.getElementById('signin-form').classList.add('hidden');
            document.getElementById('signup-form').classList.remove('hidden');
        }
        function showSignIn() {
            document.getElementById('signup-form').classList.add('hidden');
            document.getElementById('signin-form').classList.remove('hidden');
        }
    </script>
</head>
<body>
    <div class="form-container">
        <form id="signin-form" method="post" action="programs.php" <?php if($form=='signup') echo 'class="hidden"'; ?>>
            <div class="form-title">SignIn to Programs</div>
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button class="btn-main" type="submit">SignIn</button>
            <div class="form-footer">
                <button type="button" class="btn-link" onclick="alert('Password reset not implemented')">Forgot Password?</button>
                <br>
                Don't have an account?
                <button type="button" class="btn-link" onclick="showSignUp()">SignUp</button>
            </div>
        </form>
        <form id="signup-form" method="post" action="details.php" <?php if($form!='signup') echo 'class="hidden"'; ?>>
            <div class="form-title">SignUp for Programs</div>
            <div class="form-group">
                <label>First name:</label>
                <input type="text" name="firstname" required>
            </div>
            <div class="form-group">
                <label>Last name:</label>
                <input type="text" name="lastname" required>
            </div>
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <button class="btn-main" type="submit">SignUp for Programs</button>
            <div class="form-footer">
                Already have an account?
                <button type="button" class="btn-link" onclick="showSignIn()">SignIn</button>
            </div>
        </form>
    </div>
    <script>
        // Show correct form on load
        <?php if($form=='signup'): ?>
        showSignUp();
        <?php endif; ?>
    </script>
</body>
</html>
