<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
            $gfn->showHeader();
            $messages = [];

            if (isset($_POST['submit'])) {
            $username = trim($_POST['username']);
            $password = trim($_POST['password']);
            try {
            if (strlen($username) > 0 && strlen($password) > 0) {
            $isValidPassword = verifyPassword($conn, $username, $password, TABLE_USERS);
            if ($isValidPassword) {
            $_SESSION['user'] = $username;
            header("Location:index.php");
            } else {
            throw new Exception("Sorry, something went wrong. Try again.");
            }
            } else {
            throw new Exception("Sorry, something went wrong. Try again.");
            }
            } catch (Exception $e) {
            $messages[] = $e->getMessage();
            }
            }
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
        <div class="error-messages">
        <?php
        foreach($messages as $message){
        echo "<p>*$message</p>";
        }
        ?>
        </div>
        <?php
            showLoginForm();
        ?>
</div>
        <h1>Login</h1>

        <form name="guest_book" id="guest_book" action="signup.php" method="post">
            <div class="guestbook_controls">
                <label for="name">Name:</label>
                <input name="name" id="name">
            </div>
            <div class="guestbook_controls">
                <label for="username">username:</label>
                <input name="username" id="username">
            </div>
            <div class="guestbook_controls">
                <label for="comment">Comment:</label>
                <textarea name="comment" id="comment"></textarea>
            </div>
            <div class="guestbook_controls">
                <input class="btn-submit" type="submit" name="submit">
                <input class="btn-reset" type="reset" name="reset" value="Start Over">
            </div>
        </form>
        <footer>&copy;2020 Michael Christman</footer>
</body>
</html>