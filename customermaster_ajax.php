<?php
	if(!isset($_SESSION))
	{
		session_start();
	}
	include ("dbconnection.php");


	//first parameter
	$oper = $_REQUEST['oper'];

	if($oper=='newCustomerId')
	{
		$newIdQuery = mysql_query("SELECT MAX(customerId)AS customerId FROM db_customermaster");
		
		if($newIdQuery){
			
			$newIdCount = mysql_num_rows($newIdQuery);
			$customerId = 0;
			if($newIdCount>0)
			{
				while($newIdRow = mysql_fetch_array($newIdQuery)){
					$customerId = $newIdRow['customerId'];

					if($customerId==0){
						$customerId = 1;

					}else{
						$customerId = $customerId + 1;
						
					}

					$newIdCount = $newIdCount + 1;

					echo "1<--->".$customerId."<--->".$newIdCount;
				}
				
			}else{
				echo "0<--->database Query fail to fetch New Customer Id. please Try again";
			}


		}else{
			echo "0<--->database fail to fetch New Customer Id. please Try again";
		}

	}

	if($oper=='saveCustomerDetails')
	{

		$customerName = $_REQUEST['customerName'];	
		$address = $_REQUEST['address'];	
		$contactPerson = $_REQUEST['contactPerson'];
		$contactNo = $_REQUEST['contactNo'];	
		$companyPhone = $_REQUEST['companyPhone'];	
		$state = $_REQUEST['state'];	
		$email = $_REQUEST['email'];	
		$gstNo = $_REQUEST['gstNo'];
		$state = $_REQUEST['state'];

		$query = mysql_query("INSERT INTO db_customermaster(name,address,phone,email,companyPhone,gstNo,state,contactPerson) VALUES('$customerName','$address','$contactNo','$email','$companyPhone','$gstNo','$state','$contactPerson')");

		if($query){
			echo"1<--->Customer Details Saved";
		}else{
			echo"0<--->Database fail to store Customer Details. Please Try Again [".mysql_error()."]";
		}
	}
	if($oper=='getCustomerIds')
	{
		$getIdsQuery = mysql_query("SELECT customerId, name FROM db_customermaster");
		
		if($getIdsQuery){
			
			$idsCount = mysql_num_rows($getIdsQuery);

			if($idsCount>0){
				
				$str = "<option value='-1'>Select</option>";
				$i = 1;
				
				while($row = mysql_fetch_array($getIdsQuery)){

					$str = $str."<option value='".$row['customerId']."'>".$i." - ".$row['name']."</option>";

					$i = $i+1;
				}
				echo "1<--->".$str;

			}else{

				echo "1<---><option value='-1'>No Record Found</option>";
			}


		}else{
			echo "0<--->database fail to fetch Customer Ids. please Try again [".mysql_error()."]";
		}
	}
	if($oper=='getCustomerDetails')
	{
		$customerId = $_REQUEST['customerId'];

		$getIdsQuery = mysql_query("SELECT * FROM db_customermaster WHERE customerId = '$customerId'");
		if($getIdsQuery){
			$row = mysql_fetch_array($getIdsQuery);

			$name = $row['name'];
			$address = $row['address'];
			$contactPerson = $row['contactPerson'];
			$phone = $row['phone'];
			$email = $row['email'];
			$companyPhone = $row['companyPhone'];
			$gstNo = $row['gstNo'];
			$state = $row['state'];

			echo "1"."<--->".$name."<--->".$address."<--->".$contactPerson."<--->".$phone."<--->".$email."<--->".$companyPhone."<--->".$gstNo."<--->".$state;
		}else{
			echo "0"."Database Fial To Fetch The Customer Details [".mysql_error()."]";
		}
	}

	if($oper=='updateCustomerDetails')
	{
		$customerId = $_REQUEST['customerId'];
		$customerName = $_REQUEST['customerName'];
		$address = $_REQUEST['address'];
		$contactPerson = $_REQUEST['contactPerson'];
		$contactNo = $_REQUEST['contactNo'];
		$email = $_REQUEST['email'];
		$companyPhone = $_REQUEST['companyPhone'];
		$gstNo = $_REQUEST['gstNo'];
		$state = $_REQUEST['state'];

		$updateQuery = mysql_query("UPDATE db_customermaster SET
			name = '$customerName',
			address = '$address',
			phone = '$contactNo',
			email = '$email',
			companyPhone = '$companyPhone',
			gstNo = '$gstNo',
			state = '$state',
			contactPerson = '$contactPerson'
			WHERE customerId ='$customerId'");

		if($updateQuery){
			echo "1<--->Customer Details Updated";
		}else{
			echo "0<--->Customer Details NOT Updated. Please Try Again [".mysql_error()."]";
		}
	}
	if($oper=='deleteCustomer')
	{
		$customerId = $_REQUEST['customerId'];
		
		$deleteQuery = mysql_query("DELETE FROM db_customermaster WHERE customerId = '$customerId'");

		if($deleteQuery){
			echo "1<--->Customer Delected";
		}else{
			echo "0<--->Customer Details NOT Delected. Please Try Again [".mysql_error()."]";
		}
	}
?>