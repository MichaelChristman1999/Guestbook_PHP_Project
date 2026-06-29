<?php include_once "config.php";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Personal Guestbook App</title>
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>
<div class="main-container">
    <header>
        <h1>Michael's Cool Guestbook</h1>
        <div class="user-login">
            <nav><ul>
                    <li><a href='index.php'>Home</a></li>
                    <li><a href='view.php'>View Guestbook</a></li>
                    <li><a href='signup.php'>Sign Guestbook</a></li>
                    <li><a href='register.php'>Register</a></li>
                    <li><a href='login.php'>Login</a></li></ul></nav>
            <p class="welcome">Welcome Guest</p>
        </div>
    </header>
    <main>
        <h1>Welcome to my guestbook!</h1>
        <p>Please sign into my guestbook</p>
        <p>Thank you!</p>
    </main>
        <footer>&copy;2020 Michael Christman</footer>
</div>
</body>
</html>