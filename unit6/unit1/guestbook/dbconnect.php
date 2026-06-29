<?php
$conn = mysqli_connect('localhost', 'christmm16', "87gyXj");
if($conn){
    //echo "Connection was successful";
    mysqli_select_db($conn, "christmm16_guestbook");
}
else {
    echo "Error:";
    echo mysqli_error($conn);
}

?>