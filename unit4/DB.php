<?php
define('TABLE_GUESTS', 'guest');
define('TABLE_USERS', 'users');

class DB
{
public function connect()
{
    $conn = mysqli_connect('localhost', 'root', "");
//$conn = mysqli_connect('localhost', 'christmm16', "87gyXj");
    if ($conn) {
        //echo "Connection was successful";
        mysqli_select_db($conn, "guestbook");
        //mysqli_select_db($conn, "christmm16_guestbook");
    } else {
        echo "Error:";
        echo mysqli_error($conn);
    }
}


public function insertOneRecord($table,$data) {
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
        return $this->makeQuery($query);
    }

    public function verifyPassword($username,$password,$table){
        $query = "SELECT password FROM $table WHERE username = '$username'";
        $result = $this->makeQuery($query);
        if(mysqli_num_rows($result) >0){
            $row = mysqli_fetch_array($result);
            if($password == $row['password']){
                return true;
            }else{
                return false;
            }
        }
    }

    public function getOneRecord($id, $table)
    {
        $query = "SELECT * FROM $table WHERE id='$id'";
        return $this->makeQuery($query);
    }

    public function getAllRecords($table){
        $query = "SELECT * FROM $table";
        return $this->makeQuery($query);
    }

    public function deleteOneRecord($id,$table){
        $query = "DELETE FROM $table WHERE id='$id'";
        return $this->makeQuery($query);
    }

    public function updateOneRecord($data,$table){
        $id = $data['id'];
        $name = $data['name'];
        $email= $data['email'];
        $query = "UPDATE $table SET name='$name', email='$email'
               WHERE id='$id'";
        return $this->makeQuery($query);
    }

    public function verifyUser($username, $table){
        $query = "SELECT * FROM $table WHERE username='$username'";
        $result = $this->makeQuery($query);
        if(mysqli_num_rows($result) > 0){
            //User exists
            return true;
        }
        return false;
    }

    public function makeQuery($query){
        return $this->mysqli_query($query);
    }
}