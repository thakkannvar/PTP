<?php
include("dbconnection.php");
require_once 'common/layout_header.php';

?>


<head>
   <script src="js/dialmaster.js"></script>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>Dial Master</h1>

   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">
<button type="button" style="text-align: left;" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="newClick();">New</button>
<button type="button" class="btn btn-success"  id='search' name="search" onclick="searchClick();">Search</button>
               <!-- <h3 class="box-title">Calibration <small></small></h3> -->

               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
            	
            	<div class="row margin-bottom">
                
                  	<div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Select Dial Type</label><select type="text" class="form-control" placeholder="Select Dial Type" id='selectDial' name="selectDial" autocomplete='off' onchange="getDialDetails()" disabled></select>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Dial Name</label><input type="text" class="form-control" placeholder="Enter Dial Name" id='dialName' name="dialName" autocomplete='off' disabled >
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Description</label><input type="text" class="form-control" placeholder="Enter Description" id='description' name="description" autocomplete='off' disabled >
                    </div>
                </div>
            
            	
            	<div class="row margin-bottom">
                  <!-- <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="newClick()">New</button> -->
                  <button type="button" class="btn btn-success" style="margin-left: 15px;" id='save' name="save" disabled onclick="saveClick()">Save</button>
                  <!-- <button type="button" class="btn btn-success"  id='search' name="search" onclick="searchClick()">Search</button> -->
                  <button type="button" class="btn btn-success"  id='update' name="update" disabled onclick="updateClick()">Update</button>
                  <button type="button" class="btn btn-success"  id='delete' name="delete" disabled onclick="deleteClick()">Delete</button>
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="cancelClick()">Cancel</button>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close" onclick="closeClick()">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>