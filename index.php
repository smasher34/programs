<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hunters Net</title>
    <style>
        body {
            margin: 0;
            font-family: 'Arial Black', Arial, sans-serif;
            min-height: 100vh;
            width: 100vw;
            overflow: hidden;
            background: #991616;
            position: relative;
        }
        /* Left curved gradient */
        .curve-left {
            position: absolute;
            left: 0;
            top: 0;
            width: 36vw;
            height: 100vh;
            z-index: 0;
            background: radial-gradient(ellipse 80% 100% at 0% 50%, #fff 0%, #fff0 80%);
        }
        /* Right curved gradient */
        .curve-right {
            position: absolute;
            right: 0;
            top: 0;
            width: 36vw;
            height: 100vh;
            z-index: 0;
            background: radial-gradient(ellipse 80% 100% at 100% 50%, #fff 0%, #fff0 80%);
        }
        .center-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 1;
            width: 100%;
        }
        .main-title {
            color: #fff;
            font-size: 4vw;
            font-weight: bold;
            margin-bottom: 1vw;
            letter-spacing: 1px;
        }
        .subtitle {
            color: #fff;
            font-size: 2vw;
            font-weight: bold;
            margin-bottom: 3vw;
        }
        .welcome-button {
            position: fixed;
            right: 3vw;
            bottom: 3vw;
            display: inline-block;
            padding: 1vw 2vw;
            font-size: 2vw;
            font-weight: bold;
            text-decoration: none;
            border-radius: 5px;
            cursor: pointer;
            transition: transform 0.3s ease, background-color 0.5s ease, color 0.5s ease;
            animation: pulse-color 3s infinite alternate ease-in-out;
            border: 2px solid transparent;
            z-index: 2;
            box-shadow: 0 4px 15px rgba(0,0,0,0.12);
        }
        .welcome-button.red-theme {
            background-color: #e53935;
            color: white;
            border-color: #e53935;
        }
        .welcome-button.white-theme {
            background-color: white;
            color: #e53935;
            border-color: #e53935;
        }
        @keyframes pulse-color {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.1);
            }
        }
        @media (max-width: 600px) {
            .main-title { font-size: 8vw; }
            .subtitle { font-size: 4vw; }
            .welcome-button { font-size: 4vw; padding: 3vw 6vw; right: 5vw; bottom: 5vw; }
            .curve-left, .curve-right { width: 60vw; }
        }
    </style>
</head>
<body>
    <div class="curve-left"></div>
    <div class="curve-right"></div>
    <div class="center-content">
        <div class="main-title">Marketing platform</div>
        <div class="subtitle">huntersnet.co.ke</div>
    </div>
    <a href="homepage.php" class="welcome-button red-theme" id="welcomeButton">WELCOME</a>
    <script>
        const welcomeButton = document.getElementById('welcomeButton');
        let isRedTheme = true;
        setInterval(() => {
            if (isRedTheme) {
                welcomeButton.classList.remove('red-theme');
                welcomeButton.classList.add('white-theme');
            } else {
                welcomeButton.classList.remove('white-theme');
                welcomeButton.classList.add('red-theme');
            }
            isRedTheme = !isRedTheme;
        }, 1500);
        welcomeButton.addEventListener('click', function(e) {
            // Let the link redirect, or use JS if you want to force it:
            // window.location.href = 'homepage.php';
        });
    </script>
</body>
</html>