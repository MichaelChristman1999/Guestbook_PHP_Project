<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
$gfn->showHeader();
$success = false;

isAllowed();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title></title>
    <link href="main.css" rel="stylesheet">
</head>
<body>
<div class="main-container">
<main>
<h1>Michael's Guestbook</h1>
<?php
include "unit4/inc_nav.php";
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