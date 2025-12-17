<?php
// File: includes/header.php
?>
<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kuliner Nusantara - Resep Masakan Indonesia</title>
    <meta name="description" content="Temukan berbagai resep masakan Indonesia, tips memasak, dan berbagi pengalaman kuliner">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="modern-style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body>
<header id="main-header">
    <nav class="main-nav">
        <div class="logo">
            <h1><i class="fas fa-utensils"></i> Resep Kuliner</h1>
        </div>
        
        <div class="menu-toggle" id="mobile-menu">
            <span></span>
            <span></span>
            <span></span>
        </div>
        
        <ul id="nav-menu">
            <li><a href="index.php"><i class="fas fa-home"></i> Beranda</a></li>
            <li><a href="resep.php"><i class="fas fa-book-open"></i> Resep Masakan</a></li>
            <li><a href="tips.php"><i class="fas fa-lightbulb"></i> Tips Memasak</a></li>
            <li><a href="ulasan.php"><i class="fas fa-star"></i> Ulasan</a></li>
            <li><a href="forum.php"><i class="fas fa-comments"></i> Forum</a></li>
            <li><a href="kontak.php"><i class="fas fa-envelope"></i> Kontak</a></li>
            <li>
                <button class="theme-toggle" id="theme-toggle" aria-label="Toggle dark mode">
                    <i class="fas fa-moon"></i>
                </button>
            </li>
        </ul>
    </nav>
</header>
