<?php
include("dbconnection.php");
require_once 'common/layout_header.php';

?>


<head>
   <script>
    function processdata()
  {
    document.getElementById('formid').action="patch1_ajax.php?oper=processdata";
    document.getElementById('formid').target="_self";
    document.getElementById('formid').submit();
  }
   </script>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>File Master</h1>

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
                    	<label class="control-label">Select Files Type</label><input type="File" class='textspan_3layout' id='file1' name="file1"  />
                    </div>

                   
                </div>
            
            	
            	<div class="row margin-bottom">
                  <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="processdata()">Process</button>
                  
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="window.location.href='patch1.php'">Cancel</button>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close" onclick="closeClick()">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>