<?php include "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Blog</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1a73e8;
            --accent-color: #ff6f61;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, #4a90e2 100%);
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800">
    <?php include "navbar.php"; ?>
    <div class="hero-section text-white py-16 text-center rounded-b-3xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">Welcome to Simple Blog</h1>
            <p class="text-lg md:text-xl">A demo blog site with Admin & Customer roles. Explore our stories or <a href="blog.php" class="underline text-white hover:text-orange-300">check out the blog</a>.</p>
        </div>
    </div>
</body>
</html>