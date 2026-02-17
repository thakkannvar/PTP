<?php
include("dbconnection.php");
require_once 'common/layout_header.php';
?>


<head>
   <script src="js/salestransaction.js"></script>
    <script>
        var show = true;

       
  
        function showCheckboxes() {
             var checkboxes = 
                document.getElementById("checkBoxes");

            if (show) {
                checkboxes.style.display = "block";
                show = false;
            } else {
                checkboxes.style.display = "none";
                show = true;
            }
        }

        function closeCheckBoxes(){

            var checkboxes = 
                document.getElementById("checkBoxes");

            checkboxes.style.display = "none";
        
        }


    </script>

   <style type="text/css">
  
    .multipleSelection {
        width: 300px;
        background-color: #BCC2C1;
    }

    .selectBox {
        position: absolute;
    }

    .selectBox  {
        width: 100%;
        font-weight: bold;
    }

    .overSelect {
        position: absolute;
        left: 0;
        right: 0;
        top: 0;
        bottom: 0;
    }

    #checkBoxes {
        display: none;
        border: 1px #d2d6de solid;
    }

    #checkBoxes label {
        display: block;
        padding-left: 8px;
        position: relative;
    }

    #checkBoxes label:hover {
        background-color: #acc4d5;
    }

   </style>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>Sales Transaction</h1>
      <?php
// Step 1: Get max gauge_id
$query = mysql_query("SELECT MAX(gauge_id) as gauge_id FROM db_salestransaction");
$maxGaugeId = 0;
if ($query && $row = mysql_fetch_array($query)) {
    $maxGaugeId = intval($row['gauge_id']);
}

// Step 2: Calculate current fin year suffix (e.g., 2025–26 => 26)
$currMonth = date('n'); // 1-12
$currYear = date('Y');
$finYearSuffix = ($currMonth >= 4) ? substr($currYear + 1, 2, 2) : substr($currYear, 2, 2); // e.g., 26

// Step 3: Create prefix
$prefix = "3" . $finYearSuffix; // "326"

// Step 4: If existing gauge_id starts with this prefix, increment
if (strpos((string)$maxGaugeId, $prefix) === 0) {
    $newGaugeId = $maxGaugeId + 1;
} else {
    $newGaugeId = (int)($prefix . "001"); // e.g., 326001
}

?>

     <b>Last Sale Gauge No - <?php echo $newGaugeId  ?></b>

   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" action="salestransaction_ajax.php?oper=saveSalesDetails" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">
 <button type="button" style="text-align: left;" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;"  onclick="newClick()">New</button>
 <button type="button" class="btn btn-success"  id='search' name="search"  onclick="searchClick()">Search</button>
               <!-- <h3 class="box-title">Calibration <small></small></h3> -->

               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
                
                <div class="row margin-bottom">
                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Serial No</label><select  class="form-control"
                        id='salesId' name="salesId" autocomplete='off' onchange="getSalesDetails()" disabled>
                        <?php
                          $getIdsQuery = mysql_query("SELECT salesId,invoiceNo FROM db_salestransaction");

                          if($getIdsQuery){
      
                          $idsCount = mysql_num_rows($getIdsQuery);

                          if($idsCount>0){
        
                          $str = "<option value='-1'>Select</option>";
                          
                          $i = 1;
        
                          while($row = mysql_fetch_array($getIdsQuery)){

                          $str = $str."<option value='".$row['salesId']."'>".$row['salesId']." - ".$row['invoiceNo']."</option>";

                          $i = $i+1;
                        }
                        echo "1<--->".$str;

                        }else{

                        echo "0<--->No Record Found";
                        }


                        }else{
                          echo "0<--->database fail to fetch Sales Ids. please Try again [".mysql_error()."]";
                        }

                        ?>

                        </select>
                    </div>
                            
                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Select Customer</label><select  class="form-control"
                        id='selectCustomer' name="selectCustomer" autocomplete='off' onchange="getAddress()" disabled>
                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Date</label><input type="date" class="form-control"
                         id='date' name="date" autocomplete='off'disabled >
                    </div>
                </div>

                <div class="row margin-bottom">
                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Address</label><input type="text" class="form-control" placeholder="Enter Address" id='address' name="address" autocomplete='off' disabled>
                    </div>

                    
                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Dial Type</label><select  class="form-control"  id='selectDial' name="selectDial" autocomplete='off' disabled> 
                      </select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">

                    </div>

                </div>
                <div class="row margin-bottom">
                   <div class="col-lg-12 col-md-12 col-xs-12">
                     <?php 

                     $query1=mysql_query("select * from db_adaptermaster ");
                     $i=1;
                     if($query1)
                     {
                        while($row1=mysql_fetch_array($query1))
                        {
                            $adapterName=$row1['adapterName'];
                             echo $adapterName;
                            ?>
                              <input type="checkbox" name="<?php echo $i ?>" id="<?php echo $i ?>" value='<?php echo $adapterName ?>' >&nbsp;&nbsp;
                            <?
                            $i++;
                        }
                     }


                     ?>



                   </div>

                 </div>   
                <div class="row margin-bottom">
                    
                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Invoice No</label><input type="text" class="form-control" placeholder="Enter Invoice No" id='invoiceNo' name="invoiceNo" autocomplete='off' disabled>
                    </div>     

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Invoice date</label><input type="date" class="form-control"
                         id='invoiceDate' name="invoiceDate" autocomplete='off'disabled >
                    </div>

                </div>

                <div class="row margin-bottom">
                 <!--  <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;"  onclick="newClick()">New</button> -->
                  <button type="button" class="btn btn-success" style="margin-left: 15px;"  id='save' name="save" disabled onclick="saveClick()">Save</button>
                 <!--  <button type="button" class="btn btn-success"  id='search' name="search"  onclick="searchClick()">Search</button> -->

                  <!--<button type="button" class="btn btn-success"  id='update' name="update" disabled onclick="updateClick()">Update</button>
                  <button type="button" class="btn btn-success"  id='delete' name="delete" disabled onclick="deleteClick()">Delete</button>-->

                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="cancelClick()">Cancel</button>
                  <input type="text"  id='buttonStatus' name="buttonStatus" hidden>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>