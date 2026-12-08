<?php

// Router
$route_req = $_SERVER['REQUEST_URI'];

switch ($route_req) {
    case '/':
        require __DIR__ . "/home.php";
        break;

    case '/beta':
        require __DIR__ . "/beta.php";
        break;

    case '/proposal':
        echo "proposal";
        break;
    
    case '/about':
        echo "about";
        break;
    
    case '/privacy-policy':
        echo "privacy policy";
        break;
    
    default:
        echo "404 - page not found.<br>";
        echo "<a href='/'>Home.</a>";
        break;
}


