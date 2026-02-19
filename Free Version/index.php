<?php
// Posts Data
$posts = [
    ["Images/Tajmahal.jpg", "The Taj Mahal is an ivory-white marble mausoleum in Agra, India, built by Mughal Emperor Shah Jahan."],
    ["Images/Goa.jpeg", "Peaceful tropical beach with golden sand and calm sea waves."],
    ["Images/logo.jpeg", "Murdeshwar Temple houses the world’s second tallest Shiva statue."],
    ["Images/manali.jpeg", "Manali is a high-altitude hill station famous for adventure sports."]
];

$filteredPosts = $posts;

// Search Logic
if (isset($_GET['search'])) {

    $search = strtolower(trim($_GET['search']));
    $filteredPosts = [];

    foreach ($posts as $post) {

        $image = strtolower($post[0]);
        $description = strtolower($post[1]);

        if (strpos($image, $search) !== false || 
            strpos($description, $search) !== false) {

            $filteredPosts[] = $post;
        }
    }

    if (empty($filteredPosts)) {
        http_response_code(404);
        include("404page.php");
        exit();
    }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Creator Theme | Home</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body>

<header class="main-header">
    <div class="container header-flex">

        <div class="logo">
            <h1>CREATOR</h1>
        </div>

        <nav class="nav-menu">
            <ul class="nav-list">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="authorpage.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="category.php">Category</a></li>
            </ul>
        </nav>

        <!-- SEARCH FORM -->
        <form class="search-form" method="GET" action="index.php">
            <input type="text" name="search" placeholder="Search articles..." required>
            <button type="submit">Search</button>
        </form>

    </div>
</header>

<section class="Post-container">

    <div class="avatharimage">
        <a href="authorpage.php" class="author-link">
            <img src="Images/avatar" alt="Author Image">
        </a>
        <p>
            By <a href="authorpage.php" class="author-link">Shiva</a> | 24 April 2024
        </p>
    </div>

    <div class="postcontent">

        <?php
        foreach ($filteredPosts as $post) {
            echo '
            <div class="post-card">
                <img src="'.$post[0].'" alt="Post Image">
                <p>'.$post[1].'</p>
                <div class="post-actions">
                    <button class="btn">Share</button>
                    <button class="btn">Comment</button>
                </div>
            </div>';
        }
        ?>

    </div>

    <h3>About the Author</h3>
    <div class="author-bio">
        <img src="Images/avatar" alt="Author Image">
        <p>
            Shiva is a web developer and content creator who writes technical blogs on modern web technologies.
        </p>

        <div>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
            <a href="#"><i class="fab fa-x-twitter"></i></a>
        </div>
    </div>

    <h3>Comments</h3>
    <form method="post">
        <textarea rows="4" name="comment" placeholder="Write a comment"></textarea>
        <input type="submit" value="Post Comment">
    </form>

</section>

<footer class="site-footer">
    <div class="footer-container">

        <div class="footer-about">
            <h3>About Us</h3>
            <p>
                Free Creator Theme is a lightweight WordPress theme
                designed for bloggers and content creators with
                focus on readability and performance.
            </p>
        </div>

        <nav class="footer-menu">
            <h3>Quick Links</h3>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="authorpage.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <li><a href="category.php">Privacy Policy</a></li>
            </ul>
        </nav>

        <nav class="footer-menu">
            <h3>Social Media</h3>
            <ul>
                <li><a href="#">Instagram</a></li>
                <li><a href="#">Facebook</a></li>
                <li><a href="#">LinkedIn</a></li>
                <li><a href="#">Twitter</a></li>
            </ul>
        </nav>

    </div>

    <div class="footer-bottom">
        <p>© <?php echo date("Y"); ?> Free Creator Theme. All rights reserved.</p>
    </div>
</footer>

</body>
</html>
