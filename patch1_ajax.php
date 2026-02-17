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
       
		    $cnt=0;
		     $fp1 = fopen($file_tmp, "r");
       
		     while ($data = fgetcsv($fp1, NULL, ","))
	        {
	        	
                   $customerId=$data[0];
		               $gauge_no= $data[1];
		               $name= $data[2];
		               $last_calib_date= $data[3];			           

		                   $last_calib_date = date('Y-m-d',strtotime($last_calib_date));


		               $contactPerson= $data[4];	    
		               $contactPerson_no= $data[5];	    


		               /////////////////////////////////////////1st/////////////////////////////////////////////// 



		 $dataquery=mysql_query("Select * from db_salestransaction ");
            $datanum=mysql_num_rows($dataquery);
            while($datarow=mysql_fetch_array($dataquery))
            {
              $gauge_id_new=$datarow['gauge_id'];    

        
		            	             
		           
              if($gauge_no==$gauge_id_new)
              {       
            
        
                  $maxque=mysql_query("Select max(id) as id1 from  db_calibration");
                  $row=mysql_fetch_array($maxque);
                   $sid=$row['id1'];
                   $sid++;

							$saveQuery11 = mysql_query("insert into db_calibration(id,gauge_id,inward_ins,sec_buyer,thi_buyer,cal_date,dial_type,adapter_type,clc_screen,box_type,others_parts,cg_head,invoice_no,cust_name) values('$sid','$gauge_no','-','-','-','$last_calib_date','-','-','-','-','-','-','-','$name')");

							



                          $maxque3=mysql_query("Select max(id) as id1 from  db_calibration_sub");
                           $row=mysql_fetch_array($maxque3);
                           $sid1=$row['id1'];
                           $sid1++;

         $incalisub=mysql_query("insert into db_calibration_sub(id,cal_id,cal_date,obs1_20,obs1_diff20,obs1_diff_per20,obs1_40,obs1_diff40,obs1_diff_per40,obs1_60,obs1_diff60,obs1_diff_per60,obs1_80,obs1_diff80,obs1_diff_per80,obs1_remark,obs2_20,obs2_diff20,obs2_diff_per20,obs2_40,obs2_diff40,obs2_diff_per40,obs2_60,obs2_diff60,obs2_diff_per60,obs2_80,obs2_diff80,obs2_diff_per80,obs2_remark,obs3_20,obs3_diff20,obs3_diff_per20,obs3_40,obs3_diff40,obs3_diff_per40,obs3_60,obs3_diff60,obs3_diff_per60,obs3_80,obs3_diff80,obs3_diff_per80,obs3_remark,obs4_20,obs4_diff20,obs4_diff_per20,obs4_40,obs4_diff40,obs4_diff_per40,obs4_60,obs4_diff60,obs4_diff_per60,obs4_80,obs4_diff80,obs4_diff_per80,obs4_remark,obs5_20,obs5_diff20,obs5_diff_per20,obs5_40,obs5_diff40,obs5_diff_per40,obs5_60,obs5_diff60,obs5_diff_per60,obs5_80,obs5_diff80,obs5_diff_per80,obs5_remark,obs20_avg,obs40_avg,obs60_avg,obs80_avg,total_avg) values('$sid1','$sid1','$last_calib_date','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0'  ,'0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0','0')");

	
}
    }
		                     
				}
			}
		}			
  if( $saveQuery11 && $incalisub)
			
					{
						echo"1<--->file Details Saved";
					}else
					{
						echo"0<--->Database fail to store Dial Details. Please Try Again [".mysql_error()."]";
					}


?>