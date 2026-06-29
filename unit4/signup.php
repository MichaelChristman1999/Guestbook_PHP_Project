<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
$gfn->showHeader();
    $message = "Please sign my guestbook. It's free!";
    $showForm = true;
    if(isset($_POST['submit'])){
        try{
            unset($_POST['submit']);
            if (insertOneRecord($conn, TABLE_GUESTS, $_POST)) {
                $message = "Thank you for registering. <a href='login.php'>Login here</a>";
                $showForm = false;

            } else {
                throw new Exception("Sorry, something went wrong. Unable to sign guestbook.");
            }
        }catch (Exception $e){
            $message = $e->getMessage();
        }
    }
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

        <form name="guest_book" id="guest_book" action="signup.php" method="post">
            <div class="guestbook_controls">
                <label for="name">Name:</label>
                <input name="name" id="name">
            </div>
            <div class="guestbook_controls">
                <label for="email">Email:</label>
                <input name="email" id="email">
            </div>
            <div class="guestbook_controls">
                <input class="btn-submit" type="submit" name="submit">
                <input class="btn-reset" type="reset" name="reset" value="Start Over">
            </div>
        </form>

    </main>
    <footer>
        <footer>&copy;2020 Michael Christman</footer>    </footer>
</div>
</body>
</html>