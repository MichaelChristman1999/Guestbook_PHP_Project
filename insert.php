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