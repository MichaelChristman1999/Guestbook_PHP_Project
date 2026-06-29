<?php
define('TABLE_GUESTS', 'guest');
define('TABLE_USERS', 'users');
$conn = mysqli_connect('localhost', 'root', "");
//$conn = mysqli_connect('localhost', 'christmm16', "87gyXj");
if($conn){
    //echo "Connection was successful";
    mysqli_select_db($conn, "guestbook");
    //mysqli_select_db($conn, "christmm16_guestbook");
}
else {
    echo "Error:";
    echo mysqli_error($conn);
}

function insertOneRecord($handle,$table,$data) {
    //$name = $data['name'];
    //$username = $data['username'];
    //$comment = $data['comment'];
    $str = "";
    foreach ($data as $value) {
        $str .= "'$value',";
    }

    $str = rtrim($str, ',');
    echo $str;
    $query = "INSERT INTO $table VALUES(NULL, $str)";
    return makeQuery($handle, $query);
}

function verifyPassword($handle,$username,$password,$table){
    $query = "SELECT password FROM $table WHERE username = '$username'";
    $result = makeQuery($handle, $query);
    if(mysqli_num_rows($result) >0){
        $row = mysqli_fetch_array($result);
        if($password == $row['password']){
            return true;
        }else{
            return false;
        }
    }
}

function getOneRecord($handle,$id,$table){
    $query = "SELECT * FROM $table WHERE id='$id'";
    return makeQuery($handle, $query);
}

function getAllRecords($handle,$table){
    $query = "SELECT * FROM $table";
    return makeQuery($handle,$query);
}

function deleteOneRecord($handle,$id,$table){
    $query = "DELETE FROM $table WHERE id='$id'";
    return makeQuery($handle,$query);
}

function updateOneRecord($handle,$data,$table){
    $id = $data['id'];
    $name = $data['name'];
    $email= $data['email'];
    $query = "UPDATE $table SET name='$name', email='$email'
               WHERE id='$id'";
    return makeQuery($handle,$query);
}

function verifyUser($handle,$username, $table){
    $query = "SELECT * FROM $table WHERE username='$username'";
    $result = makeQuery($handle,$query);
    if(mysqli_num_rows($result) > 0){
        //User exists
        return true;
    }
    return false;
}

function makeQuery($handle,$query){
    return mysqli_query($handle,$query);
}

?>