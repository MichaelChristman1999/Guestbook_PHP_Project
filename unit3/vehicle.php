<?php
session_start();
include_once "base.php";
include_once "boat.php";
include_once "car.php";
include_once "plane.php";
include_once "functions.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Assignment</title>
    <link rel="stylesheet" href="main.css?v=<?php echo time(); ?>">
</head>
<body>
<div class="main-container">
    <?php showHeader() ?>
    <main>
        <?php
        if (isset($_GET['obj'])) {
            if (in_array($_GET['obj'], array_keys($vehicleObjects))) {
                createObject($_GET['obj']);
            } else {
                showInvalid();
            }
        } else {
            startOver();
        }
        ?>
    </main>
</div>
<footer>&copy;2020 Michael Christman</footer>
</body>
</html>