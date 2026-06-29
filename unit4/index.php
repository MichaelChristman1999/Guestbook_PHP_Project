<<?php
include_once "config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Michael's Cool Guestbook</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<div class="main-container">
    <?php $gfn->showHeader() ?>
    <main>
        <h1>Welcome to my Guestbook!</h1>
        <p>Please sign my guestbook. It's free!</p>
        <p>Thank you!</p>
    </main>
    <footer>
        <?= $gfn->getFooter() ?>
    </footer>
</div>
</body>
</html>