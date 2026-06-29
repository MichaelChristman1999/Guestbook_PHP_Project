<?php
include_once "config.php";
$message = "User Registration";
$errors = [];
$showForm = true;
if (isset($_POST['submit'])) {
    try {
        unset($_POST['submit']);

        foreach ($_POST as $key => $value) {
            $item = trim($value);
            if (strlen($item) == 0) {
                $errors[] = $key . " is invalid.";
            } else {
                $_POST[$key] = $item;
            }
        }

        if(verifyUser($conn,$_POST['username'],TABLE_USERS)){
            $errors[] = "Username is taken.";
        }else{
            //No errors - good to go
            if(!$errors){
                $password = $_POST['password'];
                $confirm_password = $_POST['confirm_password'];

                if($password == $confirm_password){
                    unset($_POST['confirm_password']);
                    $_POST['password'] = password_hash($password,PASSWORD_DEFAULT);
                    if(insertOneRecord($conn,TABLE_USERS,$_POST)){
                        $message = "Thank you registering.  <a href='login.php'>Login here!</a>";
                        $showForm=false;
                    }else{
                        throw new Exception("Sorry, something went wrong.  Unable to register.");
                    }
                }else{
                    $errors[] = "Passwords do no match.";
                }
            }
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
    <link rel="stylesheet" href="guestbook.css">
</head>
<body>
<div class="main-container">
    <header>
        <h1>Michael's Cool Guestbook</h1>
        <div class="user-login">
            <nav>
                <ul>
                    <li><a href='index.php'>Home</a></li>
                    <li><a href='view.php'>View Guestbook</a></li>
                    <li><a href='signup.php'>Sign Guestbook</a></li>
                    <li><a href='register.php'>Register</a></li>
                    <li><a href='login.php'>Login</a></li>
                </ul>
            </nav>
            <p class="welcome">Welcome Guest</p>
        </div>
    </header>
    <main>
        <h1>User Registration</h1>
        <div class="error-messages">
        </div>
        <form name="registration_form" id="registration_form" action="register.php" method="post">
            <div class="registration_controls">
                <label for="username">Username:</label>
                <input name="username" id="username" required>
            </div>
            <div class="registration_controls">
                <label for="password">Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="registration_controls">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" name="confirm_password" id="confirm_password" required>
            </div>
            <div class="registration_controls">
                <input class="btn-submit" type="submit" name="submit" value="Register">
                <input class="btn-reset" type="reset" name="reset" value="Start Over">
            </div>
        </form>

    </main>
    <footer>
        <footer>&copy;2020 Michael Christman</footer>
    </footer>
</div>
</body>
</html>