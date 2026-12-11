<?php // single entry point for incoming website requests (the routing)

/* If request is a file (CSS, JS, image, etc.) we let PHP's server handle it instead the our router */
// - parse_url() = disects (or parses) the url into it's components e.g. http, example.com, /home etc.
// - PHP_URL_PATH = makes parse_url() output the path of the url e.g. /blog/post-1
// - $_SERVER['REQUEST_URI'] = the requested uri e.g. "/index.php"
// - Using parse_url() strips away any potential query parameters
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// __DIR__ = path to directory containing the current PHP file e.g. /Users/username/app/public
// $uri = returns the path requested by the user/browser e.g. /assest/css/style.css
$file = __DIR__ . $uri;

// Let PHP's built-in server handle existing static files
// - $uri (the requested path) is not the homepage AND 
// - is_file($file) is in fact a file and not just a path
// - if both are true, return false which PHP's built-in server understands as 
//   stop executing router script and serve the requested file, then move on to the router script.
if ($uri !== '/' && is_file($file)) {
    return false;
}

// Routing
require_once __DIR__ . '/../app/routes.php';

