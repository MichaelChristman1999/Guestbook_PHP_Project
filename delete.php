<?php
include "dbconnect.php";
$success = false;

isAllowed();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <link href="guestbook.css" rel="stylesheet">
</head>
<body>
<div class="main-container">
<main>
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
<h1>Michael's Guestbook</h1>
<?php
include "inc_nav.php";
$id = $_GET['id'];
//Setup the query and insert to DB table called guests
$query = "DELETE FROM guest WHERE id='$id'";
$result = mysqli_query($conn, $query);
if($result){
    echo "Record was successfully deleted";
}

else {
    echo "Something went wrong";
    echo mysqli_error($conn);
}
?>
</main>
</div>
</body>
</html>