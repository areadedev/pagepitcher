<?php
// main template for the beta signup page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beta signup</title>
</head>
<body>

<?php 

// render header
require __DIR__ . "/../partials/header.php";

// render path to beta-view.php through beta.php  
require $view; 

// render footer
require __DIR__ . "/../partials/footer.php"; 

?>

</body>
</html>



