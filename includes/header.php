<?php
/**
 * Shared Public Header Component
 * Arnold A. Malon Jr. - 4th-Year BS Computer Science Portfolio
 */
if (!defined('PAGE_TITLE')) {
    define('PAGE_TITLE', 'Arnold.exe | Arnold A. Malon Jr. - BS Computer Science Portfolio');
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title><?php echo htmlspecialchars(PAGE_TITLE); ?></title>
    
    <!-- Meta Descriptions & SEO -->
    <meta name="description" content="Personal Portfolio of Arnold A. Malon Jr. - 4th Year BS Computer Science Student (BSCS 4-B), Streamer, Developer, and PC Enthusiast.">
    <meta name="keywords" content="Arnold A. Malon Jr., Arnold.exe, Streamer, Computer Science, BSCS, Portfolio, Web Developer, PrivARcy, PC Building">
    <meta name="author" content="Arnold A. Malon Jr.">

    <!-- Pre-load Theme to prevent flash of wrong mode -->
    <script>
        (function() {
            try {
                const saved = localStorage.getItem('portfolio_theme') || 'dark';
                document.documentElement.setAttribute('data-theme', saved);
                if (saved === 'light') {
                    document.documentElement.classList.add('light-mode');
                }
            } catch (e) {}
        })();
    </script>

    <!-- Google Fonts: Outfit & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome 6 Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
