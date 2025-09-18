<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HuntersNet Kenya - Hair & Beauty</title>
    <link rel="stylesheet" href="style.css">
    <!-- Add font-awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
</head>
<body>
    <nav class="topbar">
        <a href="about.php">About</a>
        <div class="dropdown">
            <a href="products.php" class="dropbtn">Products</a>
            <div class="dropdown-content">
                <a href="#">Hair Gel</a>
                <a href="#">Nail Gel</a>
                <a href="#">Braids</a>
                <a href="#">Wigs</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="services.php" class="dropbtn">Services</a>
            <div class="dropdown-content">
                <a href="#">Manicure</a>
                <a href="#">Pedicure</a>
                <a href="#">Braiding</a>
                <a href="#">Wig Placing</a>
                <a href="#">Dreadlocks</a>
            </div>
        </div>
        <div class="dropdown">
            <a href="programs.php" class="dropbtn">Programs</a>
            <div class="dropdown-content">
                <a href="programindex.php?form=signup">
                    SignUp <i class="fa fa-user-plus" style="float:right;"></i>
                </a>
                <a href="programindex.php?form=signin">
                    SignIn <i class="fa fa-sign-in-alt" style="float:right;"></i>
                </a>
                <div class="dropdown-sub">
                    <a href="#">Whatsapp Views</a>
                    <div class="mini-list">
                        <a href="#">Short Videos</a>
                        <a href="#">Pictures</a>
                    </div>
                </div>
                <div class="dropdown-sub">
                    <a href="#">Instagram Views</a>
                    <div class="mini-list">
                        <a href="#">Stories</a>
                        <a href="#">Reels</a>
                    </div>
                </div>
                <a href="#">Tick Tock Views</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1>Welcome to HuntersNet Kenya</h1>
        <p>Your one-stop destination for premium hair products, gels, and professional manicure & pedicure services.</p>
        <div class="advert">
            <div class="slideshow">
                <img src="images/product1.jpg" class="slide" style="display:block;">
                <img src="images/product2.jpg" class="slide" style="display:none;">
                <img src="images/product3.jpg" class="slide" style="display:none;">
            </div>
        </div>
        <div class="ads">
            <div class="video-section">
                <iframe width="350" height="200" src="https://www.youtube.com/embed/VIDEO_ID_1?autoplay=1&mute=1&loop=1&playlist=VIDEO_ID_1" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                <!-- Add more videos as needed -->
            </div>
        </div>
        <div class="features">
            <div class="feature">
                <h2>Hair Products</h2>
                <p>Discover a range of quality hair care products for all hair types.</p>
            </div>
            <div class="feature">
                <h2>Gels</h2>
                <p>Style your hair with our selection of top-rated gels and styling products.</p>
            </div>
            <div class="feature">
                <h2>Manicure & Pedicure</h2>
                <p>Pamper yourself with our professional nail care services.</p>
            </div>
        </div>
    </div>
    <script>
    // Simple JS slideshow
    let slideIndex = 0;
    const slides = document.querySelectorAll('.slide');
    function showSlides() {
        slides.forEach((img, i) => img.style.display = 'none');
        slideIndex++;
        if (slideIndex > slides.length) slideIndex = 1;
        slides[slideIndex-1].style.display = 'block';
        setTimeout(showSlides, 2500);
    }
    if (slides.length > 0) showSlides();
    </script>
</body>
</html>
