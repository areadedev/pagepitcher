<?php // Main page template

// Render header
require __DIR__ . "/../partials/header.php";

// Render path to beta-view.php through beta.php  
require $view; 

// Render footer
require __DIR__ . "/../partials/footer.php"; 