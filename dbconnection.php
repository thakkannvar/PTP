<?php 
 $con = mysql_connect("localhost","root","",false,196608); 
 if(!$con){
 	die("Could not connet: ".mysql_error());
 }
	mysql_select_db('ptp');

 ?>
