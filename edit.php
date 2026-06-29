<?php
include_once "config.php";

isAllowed();

$message = "Make your edit below.";
$showForm = false;

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $result = getOneRecord($conn, $id, TABLE_GUESTS);
        if ($result) {
            $showForm = true;
        } else {
            throw new Exception("The record couldn't be retrieved");
        }
    } catch (Exception $e) {
        $message = $e->getMessage();
    }
}

if(isset($_POST['submit'])){
    try{
        if(updateOneRecord($conn,$_POST,TABLE_GUESTS)){
            $message = "Record was updated!";
            $showForm=false;
        }else{
            throw new Exception("Sorry, something went wrong.  Unable to sign guestbook.");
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
    <title></title>
    <link href="guestbook.css" rel="stylesheet">
</head>
<body>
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
<?php
if($showForm){
    showEditForm($result);
}
?>
<footer>&copy;2020 Michael Christman</footer>
</body>
</html>