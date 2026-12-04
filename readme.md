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
