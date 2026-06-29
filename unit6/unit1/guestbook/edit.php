<?php
include "dbconnect.php";
$success = false;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <link href="guestbook.css" rel="stylesheet">
</head>
<body>
<h1>Michael's Guestbook</h1>
<?php
include "inc_nav.php";

$id = $_GET['id'];

$query = "SELECT * FROM guest WHERE id=$id";
$result = mysqli_query($conn, $query);
$row=mysqli_fetch_array($result);
if($result){
    //echo "Thank you for signing in to our guestbook";
}
else {
    echo "Something went wrong";
    echo mysqli_error($conn);
}
?>
<form action="update.php" method="post">
    <input name="name" value="<?= $row['name'] ?>">
    <input name="email" value="<?= $row['email'] ?>">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <input type="submit">
</form>
</body>
</html>