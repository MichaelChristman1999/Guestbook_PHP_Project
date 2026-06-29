<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
$gfn->showHeader();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Personal Guestbook App</title>
    <link rel="stylesheet" href="main.css">
</head>
<body>
<div class="main-container">
    <main>
        <h1>Please sign my guestbook. It's free!</h1>

        <?php

        showGuestBook($conn, TABLE_GUESTS);

        ?>

    </main>
    <footer>
        <footer>&copy;2020 Michael Christman</footer>    </footer>
</div>
</body>
</html>