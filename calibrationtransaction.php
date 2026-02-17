<?php
include("dbconnection.php");
require_once 'common/layout_header.php';
?>


<head>
   <script src="js/calibrationtransaction.js"></script>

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

      <h1>Calibration Transaction</h1>

      <?php 
         $query=mysql_query("select max(gauge_id) as gauge_id from db_salestransaction");

        if($query)
        {
          $row=mysql_fetch_array($query);
         
          $gauge_id=$row['gauge_id'];
        

        }
      ?>
     <b>Last Sale Gauge No - <?php echo $gauge_id  ?></b>
   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">

               <!-- <h3 class="box-title">Calibration <small></small></h3> -->
 <button style="text-align: left;" type="button" class="btn btn-success"  id='new' name="new" onclick="newClick()">New</button>
 <button type="button" class="btn btn-success"  id='search' name="search" onclick="searchClick()">Search</button>
               <div class="box-tools pull-right">

                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>

                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
               <div class="row margin-bottom">

                    <div class="col-lg-4 col-md-6 col-xs-12" id="searchdata" style="display: none;">
                        <label class="control-label">Calibration Id</label>
                        <select  class="form-control"
                        id='calId' name="calId" autocomplete='off' onchange="getAllDetails()">
                        <?php
                          $getIdsQuery = mysql_query("SELECT * FROM db_calibration");

                          if($getIdsQuery){
      
                          $idsCount = mysql_num_rows($getIdsQuery);

                          if($idsCount>0){
        
                          $str = "<option value='-1'>Select</option>";
                          
                          $i = 1;
        
                          while($row = mysql_fetch_array($getIdsQuery)){

                          $str = $str."<option value='".$row['id']."<$$>".$row['gauge_id']."'>".$row['gauge_id']."--".date('d-M-Y',strtotime($row['cal_date']))."</option>";

                          $i = $i+1;
                        }
                        echo "1<--->".$str;

                        }


                        }

                        ?>

                        </select>
                        </div>
                        </div>
               <div class="row margin-bottom">

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Gauge Id</label><select  class="form-control"
                        id='salesId' name="salesId" autocomplete='off' onchange="getSalesDetails()"  disabled>
                        <?php
                          $getIdsQuery = mysql_query("SELECT salesId,invoiceNo,gauge_id FROM db_salestransaction");

                          if($getIdsQuery){
      
                          $idsCount = mysql_num_rows($getIdsQuery);

                          if($idsCount>0){
        
                          $str = "<option value='-1'>Select</option>";
                          
                          $i = 1;
        
                          while($row = mysql_fetch_array($getIdsQuery)){

                          $str = $str."<option value='".$row['salesId']."<$$>".$row['gauge_id']."'>".$row['gauge_id']."</option>";

                          $i = $i+1;
                        }
                        echo "1<--->".$str;

                        }


                        }

                        ?>

                        </select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    <!--  <label class="control-label">Inward Inspection</label><select  class="form-control" id='inwardInspection' name="inwardInspection" autocomplete='off' disabled>

                     <option value="-1">Select</option>
                     <option value="Dial Damage">Dial Damage</option>
                     <option value="Dial Dis-Assembly">Dial Dis-Assembly</option>
                     <option value="Oil Leakage">Oil Leakage</option>
                     <option value="Dial Bend">Dial Bend</option>
                     <option value="Frame Bend">Frame Bend</option>
                     <option value="Reading Change">Reading Change</option>
                     <option value="Box Damaged">Box Damaged</option>
                     </select> -->
                     <label class="control-label">Customer Name</label>

                    <input type="text" class="form-control" name="customerName" id="customerName" readonly disabled>
                    </div>
                
                     <div class="col-lg-4 col-md-6 col-xs-12">
                     
                      <label class="control-label">Invoice No</label><input type="text" class="form-control" placeholder="Enter Invoice No" id='invoiceNo' name="invoiceNo" autocomplete='off' readonly disabled>
                    </div>
                
                </div>


 <div class="row margin-bottom">
  <div class="col-lg-12 col-md-12 col-xs-12">
    <label class="control-label">Inward Inspection:&nbsp; </label>
        Dial Damage&nbsp;<input type="checkbox" name="0_in" id="0_in" value="Dial Damage" >&nbsp;&nbsp;
        Dial Dis-Assembly&nbsp;<input type="checkbox" name="1_in" id="1_in" value="Dial Dis-Assembly" >&nbsp;&nbsp;
        Oil Leakage&nbsp;<input type="checkbox" name="2_in" id="2_in" value="Oil Leakage" >&nbsp;&nbsp;
        Dial Bend&nbsp;<input type="checkbox" name="3_in" id="3_in" value="Dial Bend" >&nbsp;&nbsp;
        Frame Bend&nbsp;<input type="checkbox" name="4_in" id="4_in" value="Frame Bend" >&nbsp;&nbsp;
        Reading Change&nbsp;<input type="checkbox" name="5_in" id="5_in" value="Reading Change" >&nbsp;&nbsp;
        Box Damaged&nbsp;<input type="checkbox" name="6_in" id="6_in" value="Box Damaged" >&nbsp;&nbsp;
        No Defect&nbsp;<input type="checkbox" name="7_in" id="7_in" value="No Defect" >&nbsp;&nbsp;
  </div>
</div> 
                 <div class="row margin-bottom">
                    <div class="col-lg-4 col-md-6 col-xs-12">
                       <label class="control-label">Dial Type</label>

                         <select  class="form-control"
                        id='selectDial' name="selectDial" autocomplete='off' onchange="getDialSuffix();" disabled>
                        <?php
                          $getQuery = mysql_query("SELECT * FROM db_dialmaster");
                          $id= mysql_num_rows($getQuery);

                          if($id>0){
        
                          $str = "<option value='-1'>Select</option>";
                          
                          $i = 1;
        
                          while($row = mysql_fetch_array($getQuery)){

                          $str = $str."<option value='".$row['dialName']."'>".$row['dialName']."</option>";

                          $i = $i+1;
                        }
                        echo "1<--->".$str;

                        } ?>

                        </select>  
                       
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Adapter Type</label>

                         <input type="text" class="form-control"  name="selectAdapter" id="selectAdapter" disabled>   
                        
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">CLC Screw</label> <input type="text" class="form-control"  name="clcscr" id="clcscr" disabled >
                    
                        </div>
                    </div>
                    <div class="row margin-bottom">
                    <div class="col-lg-4 col-md-6 col-xs-12">
                       <label class="control-label">Box Type</label>

                         <input type="text" class="form-control"  name="bxtype" id="bxtype"  disabled>   
                       
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">Other Parts</label>

                         <input type="text" class="form-control"  name="otpart" id="otpart" disabled>   
                        
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">CG Head</label> <br><input type="checkbox" name="cghead" id="cghead">
                    
                        </div>
                    </div>

   
                <div class="row margin-bottom">

                    <div class="col-lg-4 col-md-6 col-xs-12">
                     <label class="control-label">Calibration Date</label><input type="date" class="form-control"  id='calibrationDate' name="calibrationDate" autocomplete='off' disabled> <!-- <input class="form-control datepicker"  type='text'  value='<?php echo date("d-M-Y")?>' id='calibrationDate' name="calibrationDate"  disabled > -->

                    </div>

                  <div class="col-lg-4 col-md-6 col-xs-12">
                     <label class="control-label">Second Party Buyer</label><input type="text" class="form-control" placeholder="Enter Second Party Buyer" id='secondParty' name="secondParty" autocomplete='off' disabled>
                  </div>
                  <div class="col-lg-4 col-md-6 col-xs-12">
                     <label class="control-label">Third Party Buyer</label><input type="text" class="form-control" placeholder="Enter Third Party Buyer" id='thirdParty' name="thirdParty" autocomplete='off' disabled>
                  </div>
                </div>
                </div>
<!--            <div class="row margin-bottom">
                  <div class="col-lg-4 col-md-6 col-xs-12">
                     <label class="control-label">Select RDG No</label><select class="form-control" id='selectRDG' name="selectRDG" autocomplete='off' onchange="getDetails()">
                     <option value="-1">Select</option>
                     <option value="1">1</option>
                     <option value="2">2</option>
                     <option value="3">3</option>
                     <option value="4">4</option>
                     <option value="5">5</option>
                     </select>
                  </div>
                </div> -->


                <div class="box-body" style="margin-top: 30px;margin-bottom: 30px">
                  <table class="table table-hover">
                    <thead>
                    <tr>
                      <th style='text-align:left'>OBSERVATIONS</th>
                      <th style='text-align:center'>20%</th>
                      <th style='text-align:center'>40%</th>
                      <th style='text-align:center'>60%</th>
                      <th style='text-align:center'>80%</th>
                      <th style='text-align:center'>VMC Reading</th>
                      <!-- <th style='text-align:center'>REMARKS</th> -->
                    </tr>
                    </thead>

                    <tbody id="tbl_grid_">
                    <tr>
                      <td style='text-align:left' >Clamprite Gauge</td>
                      <td style='text-align:center' id="twentyPercentText"></td>
                      <td style='text-align:center' id="fortyPercentText"></td>
                      <td style='text-align:center' id="sixtyPercentText"></td>
                      <td style='text-align:center' id="eightyPercentText"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->

                      <input type="hidden" name="l1" id="l1" >
                      <input type="hidden" name="l2" id="l2" >
                      <input type="hidden" name="l3" id="l3" >
                      <input type="hidden" name="l4" id="l4" >
                    </tr>
                <!--- Leave 1 -->
                    <tr>
                      <td style='text-align:left'>Transducer</td>
                      <td style='text-align:center'><input id="twentyPercentInput1" name="twentyPercentInput1" type='text' style="width:50%;" onchange='differenceCalculate("twentyPercentText","twentyPercentInput1","twentyPercentDifference1","twentyPercentInPercent1")'></td>
                      <td style='text-align:center'><input id="fortyPercentInput1" type='text' name="fortyPercentInput1" style="width:50%;"  onchange='differenceCalculate("fortyPercentText","fortyPercentInput1","fortyPercentDifference1","fortyPercentInPercent1")'></td>
                      <td style='text-align:center'><input id="sixtyPercentInput1" name="sixtyPercentInput1" type='text' style="width:50%;"  onchange='differenceCalculate("sixtyPercentText","sixtyPercentInput1","sixtyPercentDifference1","sixtyPercentInPercent1")'></td>
                      <td style='text-align:center'><input id="eightyPercentInput1" name="eightyPercentInput1" type='text' style="width:50%;"  onchange='differenceCalculate("eightyPercentText","eightyPercentInput1","eightyPercentDifference1","eightyPercentInPercent1")'></td>
                      <td style='text-align:center'><input id="vmciReading1" name="vmciReading1" type='text' style="width:85%;" value="ok"></td>
                      <!-- <td rowspan="4"style='text-align:center'><input id="1" type='text' style = "width:85%;" ></td> -->
                    </tr>
                    <tr>    
                      <td style='text-align:left'>Difference</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentDifference1" id="twentyPercentDifference1" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="fortyPercentDifference1" id="fortyPercentDifference1" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="sixtyPercentDifference1" id="sixtyPercentDifference1" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentDifference1" id="eightyPercentDifference1" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>     
                      <td style='text-align:left'>Difference %</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentInPercent1" id="twentyPercentInPercent1" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="fortyPercentInPercent1" id="fortyPercentInPercent1" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentInPercent1" id="sixtyPercentInPercent1" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentInPercent1" id="eightyPercentInPercent1" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>

                   <!-- level 1 end --> 


                    <!--- Leave 2 -->
                    <tr>
                      <td style='text-align:left' >Clamprite Gauge</td>
                      <td style='text-align:center' id="twentyPercentText2"></td>
                      <td style='text-align:center' id="fortyPercentText2"></td>
                      <td style='text-align:center' id="sixtyPercentText2"></td>
                      <td style='text-align:center' id="eightyPercentText2"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>
                      <td style='text-align:left'>Transducer</td>
                      <td style='text-align:center'><input id="twentyPercentInput2" name="twentyPercentInput2" type='text' style="width:50%;" onchange='differenceCalculate("twentyPercentText2","twentyPercentInput2","twentyPercentDifference2","twentyPercentInPercent2")'></td>
                      <td style='text-align:center'><input id="fortyPercentInput2" name="fortyPercentInput2" type='text' style="width:50%;"  onchange='differenceCalculate("fortyPercentText2","fortyPercentInput2","fortyPercentDifference2","fortyPercentInPercent2")'></td>
                      <td style='text-align:center'><input id="sixtyPercentInput2" name="sixtyPercentInput2" type='text' style="width:50%;"  onchange='differenceCalculate("sixtyPercentText2","sixtyPercentInput2","sixtyPercentDifference2","sixtyPercentInPercent2")'></td>
                      <td style='text-align:center'><input id="eightyPercentInput2" name="eightyPercentInput2" type='text' style="width:50%;"  onchange='differenceCalculate("eightyPercentText2","eightyPercentInput2","eightyPercentDifference2","eightyPercentInPercent2")'></td>
                      <td style='text-align:center'><input id="vmciReading2"  name="vmciReading2" type='text' style="width:85%;" value="ok"></td>
                      <!-- <td rowspan="4"style='text-align:center'><input id="1" type='text' style = "width:85%;" ></td> -->
                    </tr>
                    <tr>    
                      <td style='text-align:left'>Difference</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentDifference2" id="twentyPercentDifference2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyPercentDifference2" id="fortyPercentDifference2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="sixtyPercentDifference2" id="sixtyPercentDifference2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentDifference2" id="eightyPercentDifference2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>     
                      <td style='text-align:left'>Difference %</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentInPercent2" id="twentyPercentInPercent2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyPercentInPercent2" id="fortyPercentInPercent2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="sixtyPercentInPercent2" id="sixtyPercentInPercent2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentInPercent2" id="eightyPercentInPercent2" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>

                   <!-- level 2 end --> 


                    <!--- Leave 3 -->
                    <tr>
                      <td style='text-align:left' >Clamprite Gauge</td>
                      <td style='text-align:center' id="twentyPercentText3"></td>
                      <td style='text-align:center' id="fortyPercentText3"></td>
                      <td style='text-align:center' id="sixtyPercentText3"></td>
                      <td style='text-align:center' id="eightyPercentText3"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>
                      <td style='text-align:left'>Transducer</td>
                      <td style='text-align:center'><input id="twentyPercentInput3" name="twentyPercentInput3" type='text' style="width:50%;" onchange='differenceCalculate("twentyPercentText3","twentyPercentInput3","twentyPercentDifference3","twentyPercentInPercent3")'></td>
                      <td style='text-align:center'><input id="fortyPercentInput3" name="fortyPercentInput3" type='text' style="width:50%;"  onchange='differenceCalculate("fortyPercentText3","fortyPercentInput3","fortyPercentDifference3","fortyPercentInPercent3")'></td>
                      <td style='text-align:center'><input id="sixtyPercentInput3" name="sixtyPercentInput3" type='text' style="width:50%;"  onchange='differenceCalculate("sixtyPercentText3","sixtyPercentInput3","sixtyPercentDifference3","sixtyPercentInPercent3")'></td>
                      <td style='text-align:center'><input id="eightyPercentInput3" name="eightyPercentInput3" type='text' style="width:50%;"  onchange='differenceCalculate("eightyPercentText3","eightyPercentInput3","eightyPercentDifference3","eightyPercentInPercent3")'></td>
                      <td style='text-align:center'><input id="vmciReading3" name="vmciReading3" type='text' style="width:85%;" value="ok"></td>
                      <!-- <td rowspan="4"style='text-align:center'><input id="1" type='text' style = "width:85%;" ></td> -->
                    </tr>
                    <tr>    
                      <td style='text-align:left'>Difference</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentDifference3" id="twentyPercentDifference3" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyPercentDifference3" id="fortyPercentDifference3" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentDifference3" id="sixtyPercentDifference3" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentDifference3" id="eightyPercentDifference3" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>     
                      <td style='text-align:left'>Difference %</td>
                      <td style='text-align:center' ><input type="text" name="twentyPercentInPercent3" id="twentyPercentInPercent3" style="width:50%;" value="0"></td>
                      <td style='text-align:center'  ><input type="text" name="fortyPercentInPercent3" id="fortyPercentInPercent3" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentInPercent3" id="sixtyPercentInPercent3" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="eightyPercentInPercent3" id="eightyPercentInPercent3" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>

                   <!-- level 3 end --> 


                    <!--- Leave 4 -->
                    <tr>
                      <td style='text-align:left' >Clamprite Gauge</td>
                      <td style='text-align:center' id="twentyPercentText4"></td>
                      <td style='text-align:center' id="fortyPercentText4"></td>
                      <td style='text-align:center' id="sixtyPercentText4"></td>
                      <td style='text-align:center' id="eightyPercentText4"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>
                      <td style='text-align:left'>Transducer</td>
                      <td style='text-align:center'><input id="twentyPercentInput4"   name="twentyPercentInput4" type='text' style="width:50%;" onchange='differenceCalculate("twentyPercentText4","twentyPercentInput4","twentyPercentDifference4","twentyPercentInPercent4")'></td>
                      <td style='text-align:center'><input id="fortyPercentInput4"  name="fortyPercentInput4" type='text' style="width:50%;"  onchange='differenceCalculate("fortyPercentText4","fortyPercentInput4","fortyPercentDifference4","fortyPercentInPercent4")'></td>
                      <td style='text-align:center'><input id="sixtyPercentInput4"  name="sixtyPercentInput4" type='text' style="width:50%;"  onchange='differenceCalculate("sixtyPercentText4","sixtyPercentInput4","sixtyPercentDifference4","sixtyPercentInPercent4")'></td>
                      <td style='text-align:center'><input id="eightyPercentInput4"  name="eightyPercentInput4" type='text' style="width:50%;"  onchange='differenceCalculate("eightyPercentText4","eightyPercentInput4","eightyPercentDifference4","eightyPercentInPercent4")'></td>
                      <td style='text-align:center'><input id="vmciReading4" name="vmciReading4" type='text' style="width:85%;" value="ok"></td>
                      <!-- <td rowspan="4"style='text-align:center'><input id="1" type='text' style = "width:85%;" ></td> -->
                    </tr>
                    <tr>    
                      <td style='text-align:left'>Difference</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentDifference4" id="twentyPercentDifference4" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="fortyPercentDifference4" id="fortyPercentDifference4" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentDifference4" id="sixtyPercentDifference4" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentDifference4" id="eightyPercentDifference4" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>     
                      <td style='text-align:left'>Difference %</td>
                      <td style='text-align:center' ><input type="text" name="twentyPercentInPercent4" id="twentyPercentInPercent4" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="fortyPercentInPercent4" id="fortyPercentInPercent4" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentInPercent4" id="sixtyPercentInPercent4" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="eightyPercentInPercent4" id="eightyPercentInPercent4" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>

                   <!-- level 4 end --> 


                    <!--- Leave 5 -->
                    <tr>
                      <td style='text-align:left' >Clamprite Gauge</td>
                      <td style='text-align:center' id="twentyPercentText5"></td>
                      <td style='text-align:center' id="fortyPercentText5"></td>
                      <td style='text-align:center' id="sixtyPercentText5"></td>
                      <td style='text-align:center' id="eightyPercentText5"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>
                      <td style='text-align:left'>Transducer</td>
                      <td style='text-align:center'><input id="twentyPercentInput5" name="twentyPercentInput5" type='text' style="width:50%;" onchange='differenceCalculate("twentyPercentText5","twentyPercentInput5","twentyPercentDifference5","twentyPercentInPercent5")'></td>
                      <td style='text-align:center'><input id="fortyPercentInput5" name="fortyPercentInput5" type='text' style="width:50%;"  onchange='differenceCalculate("fortyPercentText5","fortyPercentInput5","fortyPercentDifference5","fortyPercentInPercent5")'></td>
                      <td style='text-align:center'><input id="sixtyPercentInput5" name="sixtyPercentInput5" type='text' style="width:50%;"  onchange='differenceCalculate("sixtyPercentText5","sixtyPercentInput5","sixtyPercentDifference5","sixtyPercentInPercent5")'></td>
                      <td style='text-align:center'><input id="eightyPercentInput5" name="eightyPercentInput5" type='text' style="width:50%;"  onchange='differenceCalculate("eightyPercentText5","eightyPercentInput5","eightyPercentDifference5","eightyPercentInPercent5")'></td>
                      <td style='text-align:center'><input id="vmciReading5" name="vmciReading5" type='text' style="width:85%;" value="ok"></td>
                      <!-- <td rowspan="4"style='text-align:center'><input id="1" type='text' style = "width:85%;" ></td> -->
                    </tr>
                    <tr>    
                      <td style='text-align:left'>Difference</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentDifference5" id="twentyPercentDifference5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyPercentDifference5" id="fortyPercentDifference5" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentDifference5" id="sixtyPercentDifference5" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="eightyPercentDifference5" id="eightyPercentDifference5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>
                    <tr>     
                      <td style='text-align:left'>Difference %</td>
                      <td style='text-align:center'><input type="text" name="twentyPercentInPercent5" id="twentyPercentInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyPercentInPercent5" id="fortyPercentInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center' ><input type="text" name="sixtyPercentInPercent5" id="sixtyPercentInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyPercentInPercent5" id="eightyPercentInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>


                    <tr>     
                      <td style='text-align:left'>AVERAGE %</td>
                      <td style='text-align:center'><input type="text" name="twentyAvgInPercent5" id="twentyAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="fortyAvgInPercent5" id="fortyAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="sixtyAvgInPercent5" id="sixtyAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyAvgInPercent5" id="eightyAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>


                      <tr>     
                      <td style='text-align:left'> TOTAL AVERAGE %</td>
                      <td style='text-align:center'><input type="text" name="twentyTotalAvgInPercent5" id="twentyTotalAvgInPercent5" style="width:50%;" value="0"></td>
                      <!-- <td style='text-align:center' ><input type="text" name="fortyTotalAvgInPercent5" id="fortyTotalAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="sixtyTotalAvgInPercent5" id="sixtyTotalAvgInPercent5" style="width:50%;" value="0"></td>
                      <td style='text-align:center'><input type="text" name="eightyTotalAvgInPercent5" id="eightyTotalAvgInPercent5" style="width:50%;" value="0"></td> -->
                      <td style='text-align:center'></td>
                      <!-- <td style='text-align:center'></td> -->
                    </tr>

                   <!-- level 5 end --> 
                    </tbody>
                  </table>
                  </div>

               <div class="row margin-bottom">
                 <!--  <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="newClick()">New</button> -->
                  <button type="button" class="btn btn-success" style="margin-left: 25px;"  id='save' name="save" onclick="saveClick()" disabled>Save</button>
                  <button type="button" class="btn btn-success"  id='view' name="view" onclick="viewClick();" disabled="">View</button>
                  <!-- <button type="button" class="btn btn-success"  id='update' name="update" disabled="">Update</button>
                  <button type="button" class="btn btn-success"  id='delete' name="delete" disabled="">Delete</button> -->
                  <input type="text" id="buttonStatus" hidden>
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="window.location.href='calibrationtransaction.php'">Cancel</button>
                  <button type="button" class="btn btn-success"  id='calcu' name="calcu" onclick="calavg();" disabled>Calculate</button>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close">Close</button> -->
               </div>
                <div class="row margin-bottom" id="fileupload" style="display: none;">
                 <div class="col-lg-4 col-md-6 col-xs-12" align="right">
                 <label class="control-label"  style="margin-top: 10px;">File Upload</label>
                </div>
                <div class="col-lg-4 col-md-6 col-xs-12" align="center" style="margin-bottom: 20px;">
               
                <input type="file" class="btn btn-primary" name='uploadfile2' id='uploadfile2' autocomplete="off"/>

                </div>
                <div class="col-lg-4 col-md-6 col-xs-12" align="left">
                <button type="button" class="btn btn-success" id='save' value="" name="save" onclick="saveupfile();">Submit</button>
               <!--  <button type="button" class="btn btn-success"   id='save' name="save" onclick="saveClick()" >Submit</button> -->
                </div>
                </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>