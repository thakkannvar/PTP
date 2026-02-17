<?php
	if(!isset($_SESSION))
	{
		session_start();
	}
	include ("dbconnection.php");
	set_time_limit (0);

 error_reporting(E_ERROR | E_PARSE);
	//first parameter
	$oper = $_REQUEST['oper'];

	if($oper=="processdata")
	{
            

		$file_tmp =$_FILES['file1']['tmp_name'];
		$filename1=$_FILES['file1']['name'];
		$extension = pathinfo($filename1, PATHINFO_EXTENSION);
		$file_type=$_FILES['file1']['type'];
	
  		  if($extension=='csv')
		{
         // echo $oper;
		    $cnt=0;
		     $fp1 = fopen($file_tmp, "r");
		      $queryd=mysql_query("delete from  db_customermaster");
		      $queryd=mysql_query("delete from  db_salestransaction");
		     while ($data = fgetcsv($fp1, NULL, ","))
	        {
	        	//echo $oper;
	        	 /*if($rowcnt>=1)
		          {*/
		        
		               //$id= $data[0];


                       $gid=$data[1];
		               $name= $data[2];
		               $invoicedate= $data[3];
		               $conname= $data[4];
		               //echo $invoicedate;
		               $invoicedate1 = date('Y-m-d',strtotime($invoicedate));
		              // echo $invoicedate1;
                       if($invoicedate1=='1970-01-01')
                       {
                       	$invoicedate1='';
                       }
		               $contactPerson= $data[4];  
		               $number= $data[5];
		              
                         
                        $checkque=mysql_query("Select * from db_customermaster where name='$name'");
                        $num=mysql_num_rows($checkque);
                        if($num==0)
                          {
                          $maxque=mysql_query("Select max(customerId) as id from db_customermaster");
                           $row=mysql_fetch_array($maxque);
                           $id=$row['id'];
                           $id++;

                          $saveQuery = mysql_query("INSERT INTO db_customermaster(customerId,name,address,phone,email,companyPhone,gstNo,state,contactPerson) VALUES('$id','$name','-','$number','-','$number','-','-','$contactPerson')");
                          }    
		                else
		                  {
		                 	$rowcust=mysql_fetch_array($checkque);
		                 	$id=$rowcust['customerId'];
		                  }

								//echo("INSERT INTO db_customermaster(customerId,name,address,phone,email,companyPhone,gstNo,state,contactPerson) VALUES('$id','$name','-','$number','-','$number','-','-','$number')");
                           $maxque=mysql_query("Select max(salesId) as id1 from  db_salestransaction");
                           $row=mysql_fetch_array($maxque);
                           $sid=$row['id1'];
                           //echo $sid."<$$$>";
                           $sid++;
							$saveQuery11 = mysql_query("INSERT INTO db_salestransaction(salesId,customerId,address,date,dialId,adapterId,invoiceNo,invoicedate,gauge_id) VALUES('$sid','$id','-','$invoicedate1','1','-','-','$invoicedate1','$gid')");
					//echo("INSERT INTO db_salestransaction(salesId,customerId,address,date,dialId,adapterId,invoiceNo,invoicedate,gauge_id) VALUES('$sid','$id','-','$invoicedate1','-','-','-','$invoicedate1','$gid')");


							
                  /* }

		                     $rowcnt++;*/

		                    

		                     
				}
			}
		}			
  if($saveQuery && $saveQuery11)
					//if($saveQuery && $saveQuery11)
					{
						echo"1<--->file Details Saved";
					}else
					{
						echo"0<--->Database fail to store Dial Details. Please Try Again [".mysql_error()."]";
					}


?>