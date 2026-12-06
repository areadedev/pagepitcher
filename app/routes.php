<?php

// Router
$route_req = $_SERVER['REQUEST_URI'];

switch ($route_req) {
    case '/':
        echo "home";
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
        echo "404 - page not found.";
        break;
}


