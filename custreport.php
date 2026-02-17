<?php
include("dbconnection.php");
require_once 'common/layout_header.php';

?>


<head>
   <script>
    function viewdata()
  {
  
    var fromdate=document.getElementById('frmdate').value;
    var todate=document.getElementById('todate').value;
    var all=document.getElementById('all').checked==true;
    var type="";
    if(all)
    {
        alert('ghfg');
      window.open("customersreport.php?&fromdate="+fromdate+"&todate="+todate+"&type="+type);
    }
    else
    {
        window.open("customersreport.php?&fromdate="+fromdate+"&todate="+todate);
    }
    
  }
      function change()
      {
        
          if(document.getElementById('all').checked==true)
            {
                document.getElementById('frmdate').disabled=true;
                document.getElementById('todate').disabled=true;
            }
            else
            {
                document.getElementById('todate').disabled=false;
                document.getElementById('frmdate').disabled=false;
            }

      }
   </script>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>Customer Report</h1>

   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">

               <!-- <h3 class="box-title">Calibration <small></small></h3> -->

               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
            	
            	<div class="row margin-bottom">
                
                   <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">From date</label><input type="date" class="form-control"
                         id='frmdate' name="frmdate" autocomplete='off'>
                    </div>
                      <div class="col-lg-4 col-md-6 col-xs-12">
                        <label class="control-label">TO date</label><input type="date" class="form-control"
                         id='todate' name="todate" autocomplete='off'>
                    </div>  
                </div>
                <div class="row margin-bottom">
                 <div class="col-lg-4 col-md-6 col-xs-12">
                  <label class="control-label">All</label><input type="checkbox" name="all" id="all" onchange="change();">
                 </div>
                 </div>
            
            	
            	<div class="row margin-bottom">
                  <button type="button" class="btn btn-success"  id='view' name="view" style="margin-left: 15px;" onclick="viewdata()">View</button>
                  
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="window.location.href='custreport.php'">Cancel</button>

                  <!-- <button type="button" class="btn btn-success"  id='close' name="close" onclick="closeClick()">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>