# starting PHP app locally
 
1. Start server

In the app root directory, run the following command:

```bash
php -S localhost:8000 -t public public/index.php
```

- php -S starts PHP's built-in web server.
- localhost:8000 runs it on port 8000.
- -t public tells PHP that your public folder is the document root and all routes go through public/index.php


2. Open your browser

- Navigate to http://localhost:8000
- public/index.php will be executed


3. Close server

- Press control + c to stop the server 


# Development workflow

1. Write code in VS Code

2. Run PHP server in Terminal

3. View your app in the browser

4. Refresh browser to see changes

5. Commit changes with Git


# Structure explained:

"app/"      ->   main application code and functionality

"lib/"      ->   external libraries and code

"public/"   ->   files that can be accessed by users directly  

"workers/"  ->   background taskes that run independently of user requests

.gitignore  ->   which files and folders not to track

Readme.md   ->   project documentation, setup instructions and notes


# Simple stack:

Backend: PHP

Database: SQLite

Frontend: HTML, CSS, JavaScript

Server: Nginx on Ubuntu (to be decicded)

Payments: Stripe (to be decided)


# Guiding philosophy:

No framework: Plain PHP instead of Laravel

Minimal dependencies: Only add libraries when necessary

KISS: Keep things simple

DRY: Reuse code where it makes sense

No unnecessary abstraction:Don't create classes just for architectural purity

One server: Keep infrastructure simple

Build and iterate: Prioritise shipping over perfect architecture
