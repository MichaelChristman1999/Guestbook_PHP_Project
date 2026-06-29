<?php
include_once "unit4/config.php";

$db_handle->getOneRecord($id,TABLE_GUEST);
$gfn->showHeader();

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
    <link href="main.css" rel="stylesheet">
</head>
<body>
<?php
if($showForm){
    showEditForm($result);
}
?>
<footer>&copy;2020 Michael Christman</footer>
</body>
</html>