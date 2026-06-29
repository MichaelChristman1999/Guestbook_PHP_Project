<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Guestbook Page</title>
    <link rel="stylesheet" href="guestbook.css" type="text/css"/>
</head>
<body>
<?php include "inc_nav.php"

?>
<form action="insert.php" method="post">
    <label>
        <input name="name" placeholder="name">
    </label><br>
    <label>
        <input name="email" placeholder="email">
    </label><br>
    <input type="submit">
</form>
</body>
</html>