<?php
//create connection
$con=new mysqli("localhost","root","","contactus");

//check connection
if($con->connect_error)
{
    die("Connection failed".$con->connect_error);
}

?>