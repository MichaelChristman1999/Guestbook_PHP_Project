<?php
class DB{

    private $PDO = null;
    private $dsn;

    public function __construct($driver=DRIVER, $host=HOST, $user=USER,$pass=PASS,$db=DB) {
        $this->setDsn($driver, $db);
        $this->connect();
    }

    public function getPDO()
    {
        return $this->PDO;
    }

    public function setPDO($PDO)
    {
        $this->PDO = $PDO;
    }

    public function getDsn()
    {
        return $this->dsn;
    }

    /** * @param mixed $dsn */

    public function setDsn($driver, $db, $host)
    {
        $this->dsn = $driver.":dbname=".$db.":host=".$host;
    }

    public function connect($user,$pass)
    {
        try {
            $this->PDO = new PDO($this->getDsn(), $user, $pass);
            if (!$this->PDO) {
                throw new Exception("Cannot connect");
            }
        } catch (Exception $e) {
            echo "Something went wrong";
            echo "Error: " . $e->getMessage();
        }
    }

    function getAllRecords($table){
        $query = "SELECT * FROM $table";
        return $this->PDO->query($query);
    }

    function insertRecord($table,$data)
    {
//    $params = [NULL, $data[1], $data[2], $data[3], $data[4]];
//    $query = "INSERT INTO $table VALUES(id,company,symbol,sector,price)";
//    $stmt = $this->PDO->prepare($query);
//    return $stmt->execute($params);
        $query = "INSERT INTO $table VALUES(NULL, $data[1],$data[2],$data[3],$data[4])";
        $this->PDO->exec($query);
        return true;
    }

    function truncateTable($table){
        $query="TRUNCATE TABLE $table";
        return $this->PDO->query($query);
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