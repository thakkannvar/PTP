<?php
	if(!isset($_SESSION))
	{
		session_start();
	}
	include ("dbconnection.php");


	//first parameter
	$oper = $_REQUEST['oper'];

	if($oper=="saveDialDetails"){

		$selectDial = $_REQUEST['selectDial'];
		$dialName = $_REQUEST['dialName'];
		$description = $_REQUEST['description'];

		//ID AUTOINCREMENT
		$saveQuery = mysql_query("INSERT INTO db_dialmaster(dialName,description) VALUES('$dialName','$description')");

		if($saveQuery){
			echo"1<--->Dial Details Saved";
		}else{
			echo"0<--->Database fail to store Dial Details. Please Try Again [".mysql_error()."]";
		}
	}
/*	if($oper=="newDialId"){
		
		//dialId is autoincrement
		$newIdQuery = mysql_query("SELECT MAX(dialId)AS dialId FROM db_dialmaster");
		
		if($newIdQuery){
			
			$newIdCount = mysql_num_rows($newIdQuery);
			
			$dialId = 0;

		    $newIdRow = mysql_fetch_array($newIdQuery);
			
			$dialId = $newIdRow['dialId'];

			if($newIdQuery==0){

				$dialId = $dialId + 1;

				//dial number sequence showing purpose only
				$newIdCount = 1;

			}else{
				$dialId = $dialId + 1;

				//dial number sequence showing purpose only
				$newIdCount = $newIdCount + 1;
				
			}

			$newIdCount = $newIdCount + 1;

			echo "1<--->".$dialId."<--->".$newIdCount;
				
		}
		else{
			echo "0<--->database fail to fetch New Dial Id. please Try again [".mysql_error()."]";
		}
	}*/

	if($oper=="getIds"){

		$getIdsQuery = mysql_query("SELECT dialId, dialName FROM db_dialmaster");

		if($getIdsQuery){
			
			$idsCount = mysql_num_rows($getIdsQuery);

			if($idsCount>0){
				
				$str = "<option value='-1'>Select</option>";
				$i = 1;
				
				while($row = mysql_fetch_array($getIdsQuery)){

					$str = $str."<option value='".$row['dialId']."'>".$i." - ".$row['dialName']."</option>";

					$i = $i+1;
				}
				echo "1<--->".$str;

			}else{

				echo "0<--->No Record Found";
			}


		}else{
			echo "0<--->database fail to fetch Dial Ids. please Try again [".mysql_error()."]";
		}
	

	}
	if($oper=="getDialDetails"){

		$dialId = $_REQUEST['dialId'];

		$getDialDetailsQuery = mysql_query("SELECT * FROM db_dialmaster WHERE dialId = '$dialId'");

		if($getDialDetailsQuery){
			$row = mysql_fetch_array($getDialDetailsQuery);

			$dialName = $row['dialName'];
			$description = $row['description'];

			echo "1"."<--->".$dialName."<--->".$description;
		}else{
			echo "0"."Database Fial To Fetch The Dial Details [".mysql_error()."]";
		}


	}
	if($oper=="updateDialDetails"){

		$dialId = $_REQUEST['dialId'];
		$dialName = $_REQUEST['dialName'];
		$description = $_REQUEST['description'];

		$updateQuery = mysql_query("UPDATE db_dialmaster SET
			dialName = '$dialName',
			description = '$description'
			WHERE dialId ='$dialId'");

		if($updateQuery){
			echo "1<--->Dial Details Updated";
		}else{
			echo "0<--->Dial Details NOT Updated. Please Try Again [".mysql_error()."]";
		}

	}
	if($oper=="deleteDialDetails"){

		$dialId = $_REQUEST['dialId'];
	
		$deleteQuery = mysql_query("DELETE FROM db_dialmaster WHERE dialId = '$dialId'");

		if($deleteQuery){
			echo "1<--->Dial Delected";
		}else{
			echo "0<--->Dial NOT Delected. Please Try Again [".mysql_error()."]";
		}

	}

?>