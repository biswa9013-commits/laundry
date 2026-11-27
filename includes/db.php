<?php 
$host="localhost";
$user="root";
$pass= "";
$db="contact_details";
$conn=mysqli_connect($host,$user,$pass,$db);
if(!$conn){
    die("".mysqli_connect_error());
}
else{   
    $sql= "connection sucessfull";
}
?>