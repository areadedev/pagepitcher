<?php // routing logic

// Browser path request:
// - Stripped of query params with parse_url() to avoid 
//   e.g. /beta?source=google&ref=homepage which will serve 404 instead of /beta
$route_req = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Router switch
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

    case '/features':
        echo "";
        break;
        
    case '/faq':
        echo "privacy policy";
        break;        

    case '/blog':
        echo "privacy policy";
        break;

    default:
        echo "404 - page not found.<br>";
        echo "<a href='/'>Home.</a>";
        break;
}