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
    <title></title>
    <link href="main.css" rel="stylesheet">
</head>
<body>
<h1>Michael's Guestbook</h1>
<?php
include "unit4/inc_nav.php";
$name = $_POST['name'];
$email = $_POST['email'];
$id = $_POST['id'];
//Setup the query and insert to DB table called guests
$query = "UPDATE guest SET name='$name', email='$email' WHERE id='$id'";
$result = mysqli_query($conn, $query);
if($result){
    echo "Record was successfully updated";
}
else {
    echo "Something went wrong";
    echo mysqli_error($conn);
}
?>
</body>
</html>