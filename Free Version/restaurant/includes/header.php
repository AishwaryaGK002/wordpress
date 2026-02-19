<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Restaurant</title>

<!-- MAIN GLOBAL STYLE -->
<link rel="stylesheet" href="/restaurant/css/global.css">

<!-- MENU PAGE STYLE (must be below global.css) -->
<link rel="stylesheet" href="/restaurant/css/menu.css">

<!-- AUTO LOAD PAGE CSS (optional for other pages) -->
<?php
$page = basename($_SERVER['PHP_SELF'], ".php");
$cssFile = $_SERVER['DOCUMENT_ROOT'] . "/restaurant/css/$page.css";
if(file_exists($cssFile)){
    echo '<link rel="stylesheet" href="/restaurant/css/'.$page.'.css">';
}
?>

</head>

<body>

<header class="navbar">
    <div class="logo">Restaurant</div>

    <nav class="nav-links">
        <a href="/restaurant/index.php">Home</a>
        <a href="/restaurant/menu.php">Menu</a>
        <a href="/restaurant/location.php">Location</a>
        <a href="/restaurant/contact.php">Contact</a>
    </nav>
</header>

<main>
