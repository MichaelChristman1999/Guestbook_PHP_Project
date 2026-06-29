<?php
include "unit4/config.php";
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

//Setup the query and insert to DB table called guests
$query = "SELECT * FROM `guest`";
$result = mysqli_query($conn, $query);
if($result){
    //echo "Thank you for signing in to our guestbook";
}
else {
    echo "Something went wrong";
    echo mysqli_error($conn);
}
?>
<table>
    <thead>
    <tr>
        <td>Id</td><td>Name</td><td>Email</td><td>Actions</td>
    </tr>
    </thead>

    <tbody>


  	<?php
  		while($row=mysqli_fetch_array($result)){

            echo "<tr>";
            echo "<td>" . $row['id'] . "</td><td>" . $row['name'] . "</td><td>" . $row['email'] . "</td>";
            echo "<td>";
            echo "<a href='edit.php?id=" . $row['id'] . "'>Edit</a> | ";
            echo "<a href='delete.php?id=" . $row['id'] . "'>Delete</a>";
            echo "</td>";
            echo "</tr>";
        }
		?>

  </tbody>
</table>
</body>
</html>