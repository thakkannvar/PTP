<?php

    if(!isset($_SESSION))
    {
        session_start();
    }
    include ("dbconnection.php");


    //first parameter
    $oper = $_REQUEST['oper'];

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

                    echo "0<--->Dial No Record Found";
                }


        }else{
            echo "0<--->database fail to fetch Dial Ids. please Try again [".mysql_error()."]";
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

    if($oper=='getadapter')
    {
        $getIdsQuery = mysql_query("SELECT adapterId, adapterName FROM db_adaptermaster");
        
        if($getIdsQuery){
            
            $idsCount = mysql_num_rows($getIdsQuery);

            if($idsCount>0){
                
                $i = 1;
                
                while($row = mysql_fetch_array($getIdsQuery)){

                    $str = $str."<label for='adapter'>
                            <input type='checkbox' id='".$i."' value='".$row['adapterId']."'/>
                            ".$row['adapterName']."
                        </label>";

                    $i = $i+1;
                }
                echo "1<--->".$str;

            }else{

                echo "0<--->No Record Found";
            }


        }else{
            echo "0<--->database fail to fetch Customer Ids. please Try again [".mysql_error()."]";
        }
    }
    if($oper=='getAddress')
    {
        $customerId = $_REQUEST['customerId'];

        $getAddressQuery = mysql_query("SELECT address FROM db_customermaster WHERE customerId='$customerId'");
        
        if($getAddressQuery){
            
            $idsCount = mysql_num_rows($getAddressQuery);

            if($idsCount>0){
                
                
                $row = mysql_fetch_array($getAddressQuery);
                
                echo "1<--->".$row['address'];

            }else{

                echo "1<--->No Address Found";
            }


        }else{
            echo "0<--->database fail to fetch Customer Address. please Try again [".mysql_error()."]";
        }


    }

    if($oper=='saveSalesDetails')
    {
        $customerId= $_REQUEST['selectCustomer'];
        $address= $_REQUEST['address'];
        $date= $_REQUEST['date'];
        $dialId= $_REQUEST['selectDial'];
        $invoiceDate= $_REQUEST['invoiceDate'];
        $invoiceNo= $_REQUEST['invoiceNo'];
       // $adapterIds= $_REQUEST['adapterIds'];

       
        for ($i=0; $i<=9 ; $i++)
        {           
              if(isset($_POST[$i]))
             {
                 $adapterIds.=$_POST[$i].',--';       
    
             }
 
        }  
        $month=date("m",strtotime($date));
        if($month >="04")
        {
            $y=date('y',strtotime($date));
            $y1=$y+1;
            $gauge_suf="3".$y1."001";
            
            //echo $gauge_id;
            $checkquery=mysql_query("Select * from db_salestransaction where gauge_id='$gauge_suf'");
           // echo("Select * from db_salestransaction where gauge_id='$gauge_suf'");
       
            $numrow=mysql_num_rows($checkquery);
                if($numrow)
                {
                        $query=mysql_query("select max(salesId) as salesId,max(gauge_id) as gauge_id from db_salestransaction  ");
                        if($query)
                        {
                        $row=mysql_fetch_array($query);
                        $salesId=$row['salesId'];
                        $gauge_id=$row['gauge_id'];
                        $salesId=$salesId+1;
                        $gauge_id=$gauge_id+1;
                        }
                }
                else
                {
                       $gauge_id="3".$y1."001";
                }
                }
        else
        {
                $query=mysql_query("select max(salesId) as salesId,max(gauge_id) as gauge_id from db_salestransaction");
                        if($query)
                        {
                        $row=mysql_fetch_array($query);
                        $salesId=$row['salesId'];
                        $gauge_id=$row['gauge_id'];
                        $salesId=$salesId+1;
                        $gauge_id=$gauge_id+1;
                        }
        }

        
        //324001

        

       $saveQuery = mysql_query("INSERT INTO db_salestransaction (salesId,customerId,address,date,dialId,adapterId,invoiceNo,invoiceDate,gauge_id) VALUES('$salesId','$customerId','$address','$date','$dialId','$adapterIds','$invoiceNo','$invoiceDate','$gauge_id')");
//echo("INSERT INTO db_salestransaction (salesId,customerId,address,date,dialId,adapterId,invoiceNo,invoiceDate,gauge_id) VALUES('$salesId','$customerId','$address','$date','$dialId','$adapterIds','$invoiceNo','$invoiceDate','$gauge_id')");

      

       // echo "INSERT INTO db_salestransaction (salesId,customerId,address,date,dialId,adapterId,invoiceNo,invoiceDate) VALUES('$customerId','$customerId','$address','$date','$dialId','$adapterIds','$invoiceNo','$invoiceDate')";

        if($saveQuery){
           ?>
            <script type="text/javascript">
                 
                 alert("Data Save");
                 window.location.href="salestransaction.php";

            </script>
           <?php
        }else{

             ?>
            <script type="text/javascript">
                 
                 alert("Database fail to store Sales Details. Please Try Again");
                window.location.href="salestransaction.php";

            </script>
           <?php
           
        }

    }

    if($oper=='getSalesDetails'){

        $salesId = $_REQUEST['salesId'];

        $getDetailsQuery = mysql_query("SELECT * FROM db_salestransaction WHERE salesId='$salesId'");

        $rowDetails = mysql_fetch_array($getDetailsQuery);

        $customerId= $rowDetails['customerId'];
        $address= $rowDetails['address'];
        $date= $rowDetails['date'];
        $dialId= $rowDetails['dialId'];
        $invoiceDate= $rowDetails['invoiceDate'];
        $invoiceNo= $rowDetails['invoiceNo'];
        $adapterIds= $rowDetails['adapterId'];



        // customer detail
        $getCustomerQuery = mysql_query("SELECT customerId, name FROM db_customermaster WHERE customerId ='$customerId'");

        $rowCustomer = mysql_fetch_array($getCustomerQuery);

        $customerId = "<option value='".$rowCustomer['customerId']."'>".$rowCustomer['name']."</option>";

        //dial detail
        $getDialQuery = mysql_query("SELECT dialId, dialName FROM db_dialmaster WHERE dialId ='$dialId'");

        $rowDial = mysql_fetch_array($getDialQuery);

        $dialId = "<option value='".$rowDial['dialId']."'>".$rowDial['dialName']."</option>";

        //adapter detail
        $adapterArray = explode(",--", $adapterIds);

        $adapterIdLenght = count($adapterArray);


        for($i=0; $i<$adapterIdLenght; $i++)
        {
            
            $currentAdapter = $adapterArray[$i];

            $getAdapterQuery = mysql_query("SELECT adapterId, adapterName FROM db_adaptermaster WHERE adapterId ='$currentAdapter'");
            
            if($getAdapterQuery){

                if(mysql_num_rows($getAdapterQuery)>0){

                    $rowAdapter = mysql_fetch_array($getAdapterQuery);

                    $id = $i+1;

                    $adapterCheckBoxes = $adapterCheckBoxes."<label for='adapter'><input type='checkbox' id='".$id."' value='".$rowAdapter['adapterId']."' checked='checked'/>".$rowAdapter['adapterName']."</label>";
                }
            }
        }


        echo "1"."<--->".$customerId."<--->".$address."<--->".$date."<--->".$dialId."<--->".$adapterCheckBoxes."<--->".$invoiceNo."<--->".$invoiceDate;

    }



                                    
?>