<?php
$conn=mysqli_connect("localhost","root","","mae");
if(!$conn){
    die("cant connect");
}
$mobile=$_POST['mobile'];
$password=$_POST['password'];

$sql="SELECT * FROM customer WHERE mobile='$mobile' AND password='$password'";
$result=mysqli_query($conn,$sql);                           

if(mysqli_num_rows($result)>0){
echo"success";
exit();
}else{
    echo"failed";
}

mysqli_close($conn);



?>