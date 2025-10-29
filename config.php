<?php
$conn = new mysqli("localhost", "root", "", "jegyertekesito");

if($conn->connect_error){
   die("Connection failed! ".$conn->connect_error);
}
?>