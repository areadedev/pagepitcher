<?php
// html for header
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="/assets/css/style.css">
    <title><?php echo $title; ?></title>
</head>
<body>
<header>
    <div class="container-center flex-space-between flex-center-items-vertical" id="header-content-wrapper">
        <div>
            <a id="logo" href="/">
                <img src="/assets/images/logo.png" alt="paper plane logo">
                <p>PagePitcher</p>
            </a>
        </div>
        <div class="">
            <ul class="nav-links-desktop ">
                <li><a href="#">Features</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Blog</a></li>
            </ul>
        </div>
    </div>
    
</header>