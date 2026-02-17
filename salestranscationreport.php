<?php
include("dbconnection.php");
require_once 'common/layout_header.php';

?>


<head>
  <script type="text/javascript">
    function viewClick1()
    {
      var fdate=document.getElementById("fromDate").value;
      var tdate=document.getElementById("toDate").value; 
      var cid=document.getElementById("selectCust").value; 
      window.open('custwisesalesreport.php?&fdate='+fdate+'&tdate='+tdate+'&cid='+cid);
    }
  </script>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>Sales Transcation Report</h1>

   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">


               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
            	
            	<div class="row margin-bottom">
                
                  	<div class="col-lg-6 col-md-6 col-xs-12">
                    	<label class="control-label">From Date</label><input type="date" class="form-control"  id='fromDate' name="fromDate" autocomplete='off'>
                    </div>

                    <div class="col-lg-6 col-md-6 col-xs-12">
                    	<label class="control-label">To Date</label><input type="date" class="form-control"  id='toDate' name="toDate" autocomplete='off'>
                    </div>

                   
                    </div>

              <div class="row margin-bottom">
                      <div class="col-lg-6 col-md-6 col-xs-12">
                       <select  class="form-control"
                        id='selectCust' name="selectCust" autocomplete='off' >
                        <?php
                          $getQuery = mysql_query("SELECT * FROM db_customermaster");
                          $id= mysql_num_rows($getQuery);

                          if($id>0){
        
                          $str = "<option value='-1'>Select</option>";
                          
                          $i = 1;
        
                          while($row = mysql_fetch_array($getQuery)){

                          $str = $str."<option value='".$row['customerId']."'>".$row['name']."</option>";

                          $i = $i+1;
                        }
                        echo "1<--->".$str;

                        } ?>

                        </select>
                      </div>
              </div>
                
                </div>
            
            	
            	<div class="row margin-bottom">
                 <!--  <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;"  onclick="newClick()">New</button> -->
                  <button type="button" class="btn btn-success" style="margin-left: 15px;" id='view' name="view" onclick="viewClick1()">View</button>
                  <!-- <button type="button" class="btn btn-success"  id='search' name="search"  onclick="searchClick()">Search</button> -->
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="window.location.href='salestranscationreport.php'">Cancel</button>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>