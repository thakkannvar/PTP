<?php
	if(!isset($_SESSION))
	{
		session_start();
	}
	include ("dbconnection.php");


	//first parameter
	$oper = $_REQUEST['oper'];

	if($oper=="saveadapterDetails"){

		$selectAdapter = $_REQUEST['selectAdapter'];
		$adapterName = $_REQUEST['adapterName'];
		$description = $_REQUEST['description'];

		//ID AUTOINCREMENT
		$saveQuery = mysql_query("INSERT INTO db_adaptermaster(adapterName,description) VALUES('$adapterName','$description')");

		if($saveQuery){
			echo"1<--->adapter Details Saved";
		}else{
			echo"0<--->Database fail to store adapter Details. Please Try Again [".mysql_error()."]";
		}
	}
/*	if($oper=="newadapterId"){
		
		//adapterId is autoincrement
		$newIdQuery = mysql_query("SELECT MAX(adapterId)AS adapterId FROM db_adaptermaster");
		
		if($newIdQuery){
			
			$newIdCount = mysql_num_rows($newIdQuery);
			
			$adapterId = 0;

		    $newIdRow = mysql_fetch_array($newIdQuery);
			
			$adapterId = $newIdRow['adapterId'];

			if($newIdQuery==0){

				$adapterId = $adapterId + 1;

				//adapter number sequence showing purpose only
				$newIdCount = 1;

			}else{
				$adapterId = $adapterId + 1;

				//adapter number sequence showing purpose only
				$newIdCount = $newIdCount + 1;
				
			}

			$newIdCount = $newIdCount + 1;

			echo "1<--->".$adapterId."<--->".$newIdCount;
				
		}
		else{
			echo "0<--->database fail to fetch New adapter Id. please Try again [".mysql_error()."]";
		}
	}*/

	if($oper=="getIds"){

		$getIdsQuery = mysql_query("SELECT adapterId, adapterName FROM db_adaptermaster");

		if($getIdsQuery){
			
			$idsCount = mysql_num_rows($getIdsQuery);

			if($idsCount>0){
				
				$str = "<option value='-1'>Select</option>";
				$i = 1;
				
				while($row = mysql_fetch_array($getIdsQuery)){

					$str = $str."<option value='".$row['adapterId']."'>".$i." - ".$row['adapterName']."</option>";

					$i = $i+1;
				}
				echo "1<--->".$str;

			}else{

				echo "0<--->No Record Found";
			}


		}else{
			echo "0<--->database fail to fetch adapter Ids. please Try again [".mysql_error()."]";
		}
	

	}
	if($oper=="getadapterDetails"){

		$adapterId = $_REQUEST['adapterId'];

		$getadapterDetailsQuery = mysql_query("SELECT * FROM db_adaptermaster WHERE adapterId = '$adapterId'");

		if($getadapterDetailsQuery){
			$row = mysql_fetch_array($getadapterDetailsQuery);

			$adapterName = $row['adapterName'];
			$description = $row['description'];

			echo "1"."<--->".$adapterName."<--->".$description;
		}else{
			echo "0"."Database Fial To Fetch The adapter Details [".mysql_error()."]";
		}


	}
	if($oper=="updateadapterDetails"){

		$adapterId = $_REQUEST['adapterId'];
		$adapterName = $_REQUEST['adapterName'];
		$description = $_REQUEST['description'];

		$updateQuery = mysql_query("UPDATE db_adaptermaster SET
			adapterName = '$adapterName',
			description = '$description'
			WHERE adapterId ='$adapterId'");

		if($updateQuery){
			echo "1<--->adapter Details Updated";
		}else{
			echo "0<--->adapter Details NOT Updated. Please Try Again [".mysql_error()."]";
		}

	}
	if($oper=="deleteadapterDetails"){

		$adapterId = $_REQUEST['adapterId'];
	
		$deleteQuery = mysql_query("DELETE FROM db_adaptermaster WHERE adapterId = '$adapterId'");

		if($deleteQuery){
			echo "1<--->adapter Delected";
		}else{
			echo "0<--->adapter NOT Delected. Please Try Again [".mysql_error()."]";
		}

	}

?>