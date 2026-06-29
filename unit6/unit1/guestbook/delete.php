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
</body>
</html>