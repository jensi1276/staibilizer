<?php
$conn = new mysqli("localhost","root","","stabilizer_shop");
if($conn->connect_error){
    die("DB Connection Failed: ".$conn->connect_error);
}
?>