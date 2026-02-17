<?php

    if(!isset($_SESSION))
    {
        session_start();
    }
    include ("dbconnection.php");
//Write code for save operation.Given by:Sandip K.Programmer:Sonam.Date:13/10/2022.
    
    $oper = $_REQUEST['oper'];

    if($oper=='getSalesDetails')
    {

        $salesId1 = $_REQUEST['salesId'];
        
        $salesId2=explode('<$$>', $salesId1);
        $salesId=$salesId2[0];

        $getDetailsQuery = mysql_query("SELECT * FROM db_salestransaction WHERE salesId='$salesId'");
     

        if($getDetailsQuery){

            $rowDetails = mysql_fetch_array($getDetailsQuery);

            $customerId= $rowDetails['customerId'];
            $dialId= $rowDetails['dialId'];
            $invoiceNo= $rowDetails['invoiceNo'];
            $adapterIds= $rowDetails['adapterId'];


            // customer detail
            $getCustomerQuery = mysql_query("SELECT customerId, name FROM db_customermaster WHERE customerId ='$customerId'");

            $rowCustomer = mysql_fetch_array($getCustomerQuery);

            $customerId = $rowCustomer['name'];

            //dial detail
            $getDialQuery = mysql_query("SELECT dialId, dialName FROM db_dialmaster WHERE dialId ='$dialId'");

            $rowDial = mysql_fetch_array($getDialQuery);

            $dialId = $rowDial['dialName'];

            $dialName = $rowDial['dialName'];

            $adapterCheckBoxes=0;


            echo "1"."<--->".$customerId."<--->".$dialName."<--->".$adapterCheckBoxes."<--->".$invoiceNo."<--->".$dialName;
        }else{
            echo "0<--->".mysql_error();
        }

    }
else if($oper=='getCalibrationSettings')
    {

        $dialSuffix = $_REQUEST['dialSuffix'];

        $query =  mysql_query("SELECT * FROM db_calibrationsettings WHERE dia ='$dialSuffix'");

        if($query){

            if(mysql_num_rows($query)>0){

                $row = mysql_fetch_array($query);

                $twentyPercent = $row['20%'];
                $fortyPercent = $row['40%'];
                $sixtyPercent = $row['60%'];
                $eightyPercent = $row['80%'];

                echo "1<--->".$twentyPercent."<--->".$fortyPercent."<--->".$sixtyPercent."<--->".$eightyPercent;


            }else{
                echo "0<--->No Record Found";
            }

        }else{
            echo "0<--->Database Fail to Access Clamprite Gauge [".mysql_error()."]";
        }

    }
else if($oper=='saveClick')
    {
     $salesId=$_POST['salesId'];
   
     $salesId1=explode('<$$>', $salesId);
     $srno=$salesId1[1];
    // $inward=$_POST['inwardInspection'];
     $secbuy=$_POST['secondParty'];
     $thibuy=$_POST['thirdParty'];
     $dial=$_POST['selectDial'];
     
     for($i=0;$i<=7;$i++)
     {
        if(isset($_POST[$i.'_in']))
             {
                 $inward.=$_POST[$i.'_in'].',';       
    
             }
     }
    $adapter=$_POST['selectAdapter'];
    $clc_screen=$_POST['clcscr'];
    $box_type=$_POST['bxtype'];
    $other_parts=$_POST['otpart'];
    $invoice_no=$_POST['invoiceNo'];
    $cust_name=$_POST['customerName'];
    if(isset($_POST['cghead']))
    {
        $cghead='1';
    }
    else
    {
         $cghead='0';
    }
//inward col is alerted in table.

     $caldate1=$_POST['calibrationDate'];
     $caldate=date('Y-m-d',strtotime($caldate1));
//level1
     $obs1_20=$_POST['twentyPercentInput1'];
     $obs1_diff20=$_POST['twentyPercentDifference1'];
     $obs1_diff_per20=$_POST['twentyPercentInPercent1'];

     $obs1_40=$_POST['fortyPercentInput1'];
     $obs1_diff40=$_POST['fortyPercentDifference1'];
     $obs1_diff_per40=$_POST['fortyPercentInPercent1'];

     $obs1_60=$_POST['sixtyPercentInput1'];
     $obs1_diff60=$_POST['sixtyPercentDifference1'];
     $obs1_diff_per60=$_POST['sixtyPercentInPercent1'];
    
     $obs1_80=$_POST['eightyPercentInput1'];
     $obs1_diff80=$_POST['eightyPercentDifference1'];
     $obs1_diff_per80=$_POST['eightyPercentInPercent1'];

     $obs1_remark=$_POST['vmciReading1'];

//level2
    
     $obs2_20=$_POST['twentyPercentInput2'];
     $obs2_diff20=$_POST['twentyPercentDifference2'];
     $obs2_diff_per20=$_POST['twentyPercentInPercent2'];

     $obs2_40=$_POST['fortyPercentInput2'];
     $obs2_diff40=$_POST['fortyPercentDifference2'];
     $obs2_diff_per40=$_POST['fortyPercentInPercent2'];

     $obs2_60=$_POST['sixtyPercentInput2'];
     $obs2_diff60=$_POST['sixtyPercentDifference2'];
     $obs2_diff_per60=$_POST['sixtyPercentInPercent2'];
    
     $obs2_80=$_POST['eightyPercentInput2'];
     $obs2_diff80=$_POST['eightyPercentDifference2'];
     $obs2_diff_per80=$_POST['eightyPercentInPercent2'];

     $obs2_remark=$_POST['vmciReading2'];

//level3

     $obs3_20=$_POST['twentyPercentInput3'];
     $obs3_diff20=$_POST['twentyPercentDifference3'];
     $obs3_diff_per20=$_POST['twentyPercentInPercent3'];

     $obs3_40=$_POST['fortyPercentInput3'];
     $obs3_diff40=$_POST['fortyPercentDifference3'];
     $obs3_diff_per40=$_POST['fortyPercentInPercent3'];

     $obs3_60=$_POST['sixtyPercentInput3'];
     $obs3_diff60=$_POST['sixtyPercentDifference3'];
     $obs3_diff_per60=$_POST['sixtyPercentInPercent3'];
    
     $obs3_80=$_POST['eightyPercentInput3'];
     $obs3_diff80=$_POST['eightyPercentDifference3'];
     $obs3_diff_per80=$_POST['eightyPercentInPercent3'];

     $obs3_remark=$_POST['vmciReading3'];

//level4

     $obs4_20=$_POST['twentyPercentInput4'];
     $obs4_diff20=$_POST['twentyPercentDifference4'];
     $obs4_diff_per20=$_POST['twentyPercentInPercent4'];

     $obs4_40=$_POST['fortyPercentInput4'];
     $obs4_diff40=$_POST['fortyPercentDifference4'];
     $obs4_diff_per40=$_POST['fortyPercentInPercent4'];

     $obs4_60=$_POST['sixtyPercentInput4'];
     $obs4_diff60=$_POST['sixtyPercentDifference4'];
     $obs4_diff_per60=$_POST['sixtyPercentInPercent4'];
    
     $obs4_80=$_POST['eightyPercentInput4'];
     $obs4_diff80=$_POST['eightyPercentDifference4'];
     $obs4_diff_per80=$_POST['eightyPercentInPercent4'];

     $obs4_remark=$_POST['vmciReading4'];

//level5

     $obs5_20=$_POST['twentyPercentInput5'];
     $obs5_diff20=$_POST['twentyPercentDifference5'];
     $obs5_diff_per20=$_POST['twentyPercentInPercent5'];

     $obs5_40=$_POST['fortyPercentInput5'];
     $obs5_diff40=$_POST['fortyPercentDifference5'];
     $obs5_diff_per40=$_POST['fortyPercentInPercent5'];

     $obs5_60=$_POST['sixtyPercentInput5'];
     $obs5_diff60=$_POST['sixtyPercentDifference5'];
     $obs5_diff_per60=$_POST['sixtyPercentInPercent5'];
    
     $obs5_80=$_POST['eightyPercentInput5'];
     $obs5_diff80=$_POST['eightyPercentDifference5'];
     $obs5_diff_per80=$_POST['eightyPercentInPercent5'];

     $obs5_remark=$_POST['vmciReading5'];


     $obs20_avg=$_POST['twentyAvgInPercent5'];
     $obs40_avg=$_POST['fortyAvgInPercent5'];
     $obs60_avg=$_POST['sixtyAvgInPercent5'];
     $obs80_avg=$_POST['eightyAvgInPercent5'];
     $total_avg=$_POST['twentyTotalAvgInPercent5'];

      $maxque=mysql_query("Select max(id) as id from db_calibration");
      $maxrow=mysql_fetch_array($maxque);
      $id=$maxrow['id'];
      $id++;
     
     $incali=mysql_query("insert into db_calibration(id,gauge_id,inward_ins,sec_buyer,thi_buyer,cal_date,dial_type,adapter_type,clc_screen,box_type,others_parts,cg_head,invoice_no,cust_name) values('$id','$srno','$inward','$secbuy','$thibuy','$caldate','$dial','$adapter','$clc_screen','$box_type','$other_parts','$cghead','$invoice_no','$cust_name')");
   //echo("insert into db_calibration(id,gauge_id,inward_ins,sec_buyer,thi_buyer,cal_date,dial_type,adapter_type,clc_screen,box_type,others_parts,cg_head,invoice_no,cust_name) values('$id','$srno','$inward','$secbuy','$thibuy','$caldate','$dial','$adapter','$clc_screen','$box_type','$other_parts','$cghead','$invoice_no','$cust_name')");
     
    
  // echo("insert into db_calibration(id,gauge_id,inward_ins,sec_buyer,thi_buyer,cal_date,dial_type) values('$id','$srno','$inward','$secbuy','$thibuy','$caldate','$dial')");

    if($incali)
     {
      $maxque1=mysql_query("Select max(id) as id from db_calibration_sub");
      $maxrow=mysql_fetch_array($maxque1);
      $mid=$maxrow['id'];
      $mid++;
      $incalisub=mysql_query("insert into db_calibration_sub(id,cal_id,cal_date,obs1_20,obs1_diff20,obs1_diff_per20,obs1_40,obs1_diff40,obs1_diff_per40,obs1_60,obs1_diff60,obs1_diff_per60,obs1_80,obs1_diff80,obs1_diff_per80,obs1_remark,obs2_20,obs2_diff20,obs2_diff_per20,obs2_40,obs2_diff40,obs2_diff_per40,obs2_60,obs2_diff60,obs2_diff_per60,obs2_80,obs2_diff80,obs2_diff_per80,obs2_remark,obs3_20,obs3_diff20,obs3_diff_per20,obs3_40,obs3_diff40,obs3_diff_per40,obs3_60,obs3_diff60,obs3_diff_per60,obs3_80,obs3_diff80,obs3_diff_per80,obs3_remark,obs4_20,obs4_diff20,obs4_diff_per20,obs4_40,obs4_diff40,obs4_diff_per40,obs4_60,obs4_diff60,obs4_diff_per60,obs4_80,obs4_diff80,obs4_diff_per80,obs4_remark,obs5_20,obs5_diff20,obs5_diff_per20,obs5_40,obs5_diff40,obs5_diff_per40,obs5_60,obs5_diff60,obs5_diff_per60,obs5_80,obs5_diff80,obs5_diff_per80,obs5_remark,obs20_avg,obs40_avg,obs60_avg,obs80_avg,total_avg) values('$mid','$id','$caldate','$obs1_20','$obs1_diff20','$obs1_diff_per20','$obs1_40','$obs1_diff40','$obs1_diff_per40','$obs1_60','$obs1_diff60','$obs1_diff_per60','$obs1_80','$obs1_diff80','$obs1_diff_per80','$obs1_remark','$obs2_20','$obs2_diff20','$obs2_diff_per20','$ob2_40','$obs2_diff40','$obs2_diff_per40','$obs2_60','$obs2_diff60','$obs2_diff_per60','$obs2_80','$obs2_diff80','$obs2_diff_per80','$obs2_remark'  ,'$obs3_20','$obs3_diff20','$obs3_diff_per20','$obs3_40','$obs3_diff40','$obs3_diff_per40','$obs3_60','$obs3_diff60','$obs3_diff_per60','$obs3_80','$obs3_diff80','$obs3_diff_per80','$obs3_remark','$obs4_20','$obs4_diff20','$obs4_diff_per20','$obs4_40','$obs4_diff40','$obs4_diff_per40','$obs4_60','$obs4_diff60','$obs4_diff_per60','$obs4_80','$obs4_diff80','$obs4_diff_per80','$obs4_remark','$obs5_20','$obs5_diff20','$obs5_diff_per20','$obs5_40','$obs5_diff40','$obs5_diff_per40','$obs5_60','$obs5_diff60','$obs5_diff_per60','$obs5_80','$obs5_diff80','$obs5_diff_per80','$obs5_remark','$obs20_avg','$obs40_avg','$obs60_avg','$obs80_avg','$total_avg')");
     // echo("insert into db_calibration_sub(id,cal_id,cal_date,obs1_20,obs1_diff20,obs1_diff_per20,obs1_40,obs1_diff40,obs1_diff_per40,obs1_60,obs1_diff60,obs1_diff_per60,obs1_80,obs1_diff80,obs1_diff_per80,obs1_remark,obs2_20,obs2_diff20,obs2_diff_per20,obs2_40,obs2_diff40,obs2_diff_per40,obs2_60,obs2_diff60,obs2_diff_per60,obs2_80,obs2_diff80,obs2_diff_per80,obs2_remark,obs3_20,obs3_diff20,obs3_diff_per20,obs3_40,obs3_diff40,obs3_diff_per40,obs3_60,obs3_diff60,obs3_diff_per60,obs3_80,obs3_diff80,obs3_diff_per80,obs3_remark,obs4_20,obs4_diff20,obs4_diff_per20,obs4_40,obs4_diff40,obs4_diff_per40,obs4_60,obs4_diff60,obs4_diff_per60,obs4_80,obs4_diff80,obs4_diff_per80,obs4_remark,obs5_20,obs5_diff20,obs5_diff_per20,obs5_40,obs5_diff40,obs5_diff_per40,obs5_60,obs5_diff60,obs5_diff_per60,obs5_80,obs5_diff80,obs5_diff_per80,obs5_remark,obs20_avg,obs40_avg,obs60_avg,obs80_avg,total_avg) values('$mid','$id','$caldate','$obs1_20','$obs1_diff20','$obs1_diff_per20','$obs1_40','$obs1_diff40','$obs1_diff_per40','$obs1_60','$obs1_diff60','$obs1_diff_per60','$obs1_80','$obs1_diff80','$obs1_diff_per80','$obs1_remark','$obs2_20','$obs2_diff20','$obs2_diff_per20','$ob2_40','$obs2_diff40','$obs2_diff_per40','$obs2_60','$obs2_diff60','$obs2_diff_per60','$obs2_80','$obs2_diff80','$obs2_diff_per80','$obs2_remark'  ,'$obs3_20','$obs3_diff20','$obs3_diff_per20','$obs3_40','$obs3_diff40','$obs3_diff_per40','$obs3_60','$obs3_diff60','$obs3_diff_per60','$obs3_80','$obs3_diff80','$obs3_diff_per80','$obs3_remark','$obs4_20','$obs4_diff20','$obs4_diff_per20','$obs4_40','$obs4_diff40','$obs4_diff_per40','$obs4_60','$obs4_diff60','$obs4_diff_per60','$obs4_80','$obs4_diff80','$obs4_diff_per80','$obs4_remark','$obs5_20','$obs5_diff20','$obs5_diff_per20','$obs5_40','$obs5_diff40','$obs5_diff_per40','$obs5_60','$obs5_diff60','$obs5_diff_per60','$obs5_80','$obs5_diff80','$obs5_diff_per80','$obs5_remark','$obs20_avg','$obs40_avg','$obs60_avg','$obs80_avg','$total_avg')");

   

     }




     if($incalisub)
     {
       ?>
       <script type="text/javascript">
           alert("Record saved");
           window.location.href='calibrationtransaction.php';
       </script>
       <? 
     }
     else
     {
      ?>
       <script type="text/javascript">
           alert("Record not saved");
           window.location.href='calibrationtransaction.php';
       </script>
       <?
     }

    }
else if($oper=='getAllDetails')
{
    $cal=$_REQUEST['cal_id'];
    $explo=explode('<$$>',$cal);
    $cal_id=$explo[0];
    $gauge_id=$explo[1];

    $findquery=mysql_query("Select * from db_calibration where id='$cal_id' and gauge_id='$gauge_id'");
    //echo("Select * from db_calibration where id='$cal_id' and gauge_id='$gauge_id'");
    $findnum=mysql_num_rows($findquery);
    $findrow=mysql_fetch_array($findquery);
      $inward_ins=$findrow['inward_ins'];
      $sec_buyer=$findrow['sec_buyer'];
      $thi_buyer=$findrow['thi_buyer'];
      $cal_date=$findrow['cal_date'];
      $dial_type=$findrow['dial_type'];
      $adapter_type=$findrow['adapter_type'];
      $clc_screen=$findrow['clc_screen'];
      $box_type=$findrow['box_type'];
      $others_parts=$findrow['others_parts'];
      $cg_head=$findrow['cg_head'];
      $invoiceNo=$findrow['invoice_no'];
      $cust_name=$findrow['cust_name'];
      $upfilename=$findrow['upfilename'];

  echo $inward_ins."<$$>".$sec_buyer."<$$>".$thi_buyer."<$$>".$cal_date."<$$>".$dial_type."<$$>".$adapter_type."<$$>".$clc_screen."<$$>".$box_type."<$$>".$others_parts."<$$>".$cg_head."<$$>".$invoiceNo."<$$>".$cust_name."<$$>".$upfilename."<--->";

     $findquery1=mysql_query("Select * from db_calibration_sub where cal_id='$cal_id'");
     //echo("Select * from db_calibration_sub where cal_id='$cal_id'");
     $findnum1=mysql_num_rows($findquery1);
     $findrow1=mysql_fetch_array($findquery1);

     $obs1_20=$findrow1['obs1_20'];
     $obs1_diff20=$findrow1['obs1_diff20'];
     $obs1_diff_per20=$findrow1['obs1_diff_per20'];
     $obs1_40=$findrow1['obs1_40'];
     $obs1_diff40=$findrow1['obs1_diff40'];
     $obs1_diff_per40=$findrow1['obs1_diff_per40'];
     $obs1_60=$findrow1['obs1_60'];
     $obs1_diff60=$findrow1['obs1_diff60'];
     $obs1_diff_per60=$findrow1['obs1_diff_per60'];
     $obs1_80=$findrow1['obs1_80'];
     $obs1_diff80=$findrow1['obs1_diff80'];
     $obs1_diff_per80=$findrow1['obs1_diff_per80'];
     $obs1_remark=$findrow1['obs1_remark'];


     $obs2_20=$findrow1['obs2_20'];
     $obs2_diff20=$findrow1['obs2_diff20'];
     $obs2_diff_per20=$findrow1['obs2_diff_per20'];
     $obs2_40=$findrow1['obs2_40'];
     $obs2_diff40=$findrow1['obs2_diff40'];
     $obs2_diff_per40=$findrow1['obs2_diff_per40'];
     $obs2_60=$findrow1['obs2_60'];
     $obs2_diff60=$findrow1['obs2_diff60'];
     $obs2_diff_per60=$findrow1['obs2_diff_per60'];
     $obs2_80=$findrow1['obs2_80'];
     $obs2_diff80=$findrow1['obs2_diff80'];
     $obs2_diff_per80=$findrow1['obs2_diff_per80'];
     $obs2_remark=$findrow1['obs2_remark'];


     $obs3_20=$findrow1['obs3_20'];
     $obs3_diff20=$findrow1['obs3_diff20'];
     $obs3_diff_per20=$findrow1['obs3_diff_per20'];
     $obs3_40=$findrow1['obs3_40'];
     $obs3_diff40=$findrow1['obs3_diff40'];
     $obs3_diff_per40=$findrow1['obs3_diff_per40'];
     $obs3_60=$findrow1['obs3_60'];
     $obs3_diff60=$findrow1['obs3_diff60'];
     $obs3_diff_per60=$findrow1['obs3_diff_per60'];
     $obs3_80=$findrow1['obs3_80'];
     $obs3_diff80=$findrow1['obs3_diff80'];
     $obs3_diff_per80=$findrow1['obs3_diff_per80'];
     $obs3_remark=$findrow1['obs3_remark'];

     $obs4_20=$findrow1['obs4_20'];
     $obs4_diff20=$findrow1['obs4_diff20'];
     $obs4_diff_per20=$findrow1['obs4_diff_per20'];
     $obs4_40=$findrow1['obs4_40'];
     $obs4_diff40=$findrow1['obs4_diff40'];
     $obs4_diff_per40=$findrow1['obs4_diff_per40'];
     $obs4_60=$findrow1['obs4_60'];
     $obs4_diff60=$findrow1['obs4_diff60'];
     $obs4_diff_per60=$findrow1['obs4_diff_per60'];
     $obs4_80=$findrow1['obs4_80'];
     $obs4_diff80=$findrow1['obs4_diff80'];
     $obs4_diff_per80=$findrow1['obs4_diff_per80'];
     $obs4_remark=$findrow1['obs4_remark'];

     $obs5_20=$findrow1['obs5_20'];
     $obs5_diff20=$findrow1['obs5_diff20'];
     $obs5_diff_per20=$findrow1['obs5_diff_per20'];
     $obs5_40=$findrow1['obs5_40'];
     $obs5_diff40=$findrow1['obs5_diff40'];
     $obs5_diff_per40=$findrow1['obs5_diff_per40'];
     $obs5_60=$findrow1['obs5_60'];
     $obs5_diff60=$findrow1['obs5_diff60'];
     $obs5_diff_per60=$findrow1['obs5_diff_per60'];
     $obs5_80=$findrow1['obs5_80'];
     $obs5_diff80=$findrow1['obs5_diff80'];
     $obs5_diff_per80=$findrow1['obs5_diff_per80'];
     $obs5_remark=$findrow1['obs5_remark'];


     $obs20_avg=$findrow1['obs20_avg'];
     $obs40_avg=$findrow1['obs40_avg'];
     $obs60_avg=$findrow1['obs60_avg'];
     $obs80_avg=$findrow1['obs80_avg'];
     $total_avg=$findrow1['total_avg'];

     echo $obs1_20."<@@>".$obs1_diff20."<@@>".$obs1_diff_per20."<@@>".$obs1_40."<@@>".$obs1_diff40."<@@>".$obs1_diff_per40."<@@>".$obs1_60."<@@>".$obs1_diff60."<@@>".$obs1_diff_per60."<@@>".$obs1_80."<@@>".$obs1_diff80."<@@>".$obs1_diff_per80."<@@>".$obs1_remark."<@@>".$obs2_20."<@@>".$obs2_diff20."<@@>".$obs2_diff_per20."<@@>".$obs2_40."<@@>".$obs2_diff40."<@@>".$obs2_diff_per40."<@@>".$obs2_60."<@@>".$obs2_diff60."<@@>".$obs2_diff_per60."<@@>".$obs2_80."<@@>".$obs2_diff80."<@@>".$obs2_diff_per80."<@@>".$obs2_remark."<@@>".$obs3_20."<@@>".$obs3_diff20."<@@>".$obs3_diff_per20."<@@>".$obs3_40."<@@>".$obs3_diff40."<@@>".$obs3_diff_per40."<@@>".$obs3_60."<@@>".$obs3_diff60."<@@>".$obs3_diff_per60."<@@>".$obs3_80."<@@>".$obs3_diff80."<@@>".$obs3_diff_per80."<@@>".$obs3_remark."<@@>".$obs4_20."<@@>".$obs4_diff20."<@@>".$obs4_diff_per20."<@@>".$obs4_40."<@@>".$obs4_diff40."<@@>".$obs4_diff_per40."<@@>".$obs4_60."<@@>".$obs4_diff60."<@@>".$obs4_diff_per60."<@@>".$obs4_80."<@@>".$obs4_diff80."<@@>".$obs4_diff_per80."<@@>".$obs4_remark."<@@>".$obs5_20."<@@>".$obs5_diff20."<@@>".$obs5_diff_per20."<@@>".$obs5_40."<@@>".$obs5_diff40."<@@>".$obs5_diff_per40."<@@>".$obs5_60."<@@>".$obs5_diff60."<@@>".$obs5_diff_per60."<@@>".$obs5_80."<@@>".$obs5_diff80."<@@>".$obs5_diff_per80."<@@>".$obs5_remark."<@@>".$obs20_avg."<@@>".$obs40_avg."<@@>".$obs60_avg."<@@>".$obs80_avg."<@@>".$total_avg;


}
else if($oper=='saveupfile')
{
    $cal=$_REQUEST['calId'];
    $explo=explode('<$$>',$cal);
    $cal_id=$explo[0];
    $gauge_id=$explo[1];

    $serverpath="../upload/";

     $filename1=$_FILES['uploadfile2']['name'];
     //echo $filename1;
     $ext1=pathinfo($filename1,PATHINFO_EXTENSION);
      $target_path1=$serverpath.$filename1;
      move_uploaded_file($_FILES['uploadfile2']['tmp_name'],$target_path1);

      $upquery=mysql_query("Update db_calibration set upfilename=' $filename1' where id='$cal_id' and gauge_id='$gauge_id'");
     //echo("Update db_calibration set upfilename=' $filename1' where id='$cal_id' and gauge_id='$gauge_id'");
      if($upquery)
      {
        ?>
        <script type="text/javascript">
            alert("File Uploaded Successfully...!");
             window.location.href='calibrationtransaction.php';
        </script>
        <?
      }
      else
      {
        ?>
        <script type="text/javascript">
            alert("File Not Uploaded...!");
             window.location.href='calibrationtransaction.php';
        </script>
        <?
      }
}
?>