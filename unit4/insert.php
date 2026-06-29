<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
$gfn->showHeader();
$success = false;

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Personal Guest Book</title>
    <link href="main.css" rel="stylesheet">
</head>
<body>
<h1>Michael's Cool Guestbook</h1>
<?php
include "unit4/inc_nav.php";
$name = $_POST['name'];
$email = $_POST['email'];

//Setup the query and insert to DB table called guests
$query = "INSERT INTO guest VALUES(null, '$name', '$email')";
$result = mysqli_query($conn, $query);
if($result){
    echo "Thank you for signing in to our guestbook";
}
else {
    echo "Something went wrong";
    echo mysqli_error($conn);
}
?>
</body>
</html>