<?php
$conn = mysqli_connect('localhost','root','','dental');
if(!$conn){
	echo "Connection Failed: ".mysqli_error($conn);
	exit;
}
?>
