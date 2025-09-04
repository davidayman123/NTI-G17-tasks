<?php
$servername='localhost';
$username= 'root';
$password= '';
$dbname= 'school_db';
$conn=mysqli_connect($servername,$username,$password,$dbname);
if($conn){
    echo'you are connected <br>';
}
else{
    echo 'disconnected';
}
// if($_SERVER['REQUEST_METHOD']=== 'POST'){
//     $dbName= $_POST['db'];
//     $query="CREATE DATABASE IF NOT EXISTS $dbName";
//     if(mysqli_query($conn,$query)){
//     echo "is successful created";
//     }
//     else{
//         echo "faild";
//     }
// }
// mysqli_close($conn);

?>
<!DOCTYPE html>
<html>
<body>

<!-- <form action="" method="POST">
    <input type="text" placeholder="write your db name" name="db">
    <button type="submit">create</button>
</form> -->
</body>
</html>