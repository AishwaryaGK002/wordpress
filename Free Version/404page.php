<?php
http_response_code(404); // Set proper 404 status
$pageTitle = "404 - Page Not Found";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <div class="error-404">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>
            Sorry, the page you are looking for does not exist
            or may have been moved.
        </p>

        <a class="back-home" href="index.php">Back to Home</a>
    </div>

</body>
</html>
