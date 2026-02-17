<?php
include("dbconnection.php");
require_once 'common/layout_header.php';
?>


<head>
   <script src="js/customermaster.js"></script>
   <script src="js/master_function.js"></script>
   <style type="text/css">
    .notbold{
      font-weight:normal
    }​
   </style>

</head>
<div class="content-wrapper" style="height: auto">
   <!-- Header main name     -->
   <section class="content-header">

      <h1>Customer Master</h1>

   </section>
   <!-- main content started -->
   <section class="content">
      <form name='formid' id='formid' method="POST" enctype="multipart/form-data">
         <!-- tab header -->
         <div class="box box-info">
            <div class="box-header with-border">

               <!-- <h3 class="box-title">Calibration <small></small></h3> -->
<button type="button" style="text-align: left;" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="newClick();">New</button>
<button type="button" class="btn btn-success"  id='search' name="search" onclick="searchClick();">Search</button>
               <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse" data-toggle="tooltip" title="Collapse"> <i class="fa fa-minus"></i></button>
                  <!--<button type="button" class="btn btn-box-tool" data-widget="remove" data-toggle="tooltip" title="Remove"> <i class="fa fa-times"></i></button>-->
               </div>
            </div>
            <div class="box-body">
            	
            	<div class="row margin-bottom">
                
                  	<div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Search Customer</label><select type="text" class="form-control" placeholder="Enter Search Customer" id='searchCustomer' name="searchCustomer" autocomplete='off' onchange='getCustomerDetails()' disabled> </select> 
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Customer Name</label><input type="text" class="form-control" placeholder="Enter Customer Name" id='customerName' name="customerName" autocomplete='off' onblur="display('customerName')" disabled>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Address</label><input type="text" class="form-control" placeholder="Enter Address" id='address' name="address" autocomplete='off'  disabled>
                    </div>
                
                </div>

                <div class="row margin-bottom">

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Contact Person</label><input type="text" class="form-control" placeholder="Enter Contact Person" id='contactPerson' name="contactPerson" autocomplete='off' disabled>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                      <label class="control-label">Contact No</label><input type="text" class="form-control" placeholder="Enter Contact Number" id='contactNo' name="contactNo" autocomplete='off' onkeypress="return isInputNumber(event)"  disabled>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                    	<label class="control-label">Email<span class='notbold'>(Optional)</span> </label><input type="email" class="form-control" placeholder="Enter Email" id="email" name="email" autocomplete='off'  disabled>
                    </div>

                    
            	
            	</div>
              <div class="row margin-bottom">

                    <div class="col-lg-4 col-md-6 col-xs-12">
                      <label class="control-label">Company Phone</label><input type="text" class="form-control" placeholder="Enter Company Phone" id='companyPhone' name="companyPhone" autocomplete='off' onkeypress="return isInputNumber(event)"  disabled>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                      <label class="control-label">GST No<span class='notbold'>(Optional)</span></label><input type="text" class="form-control" placeholder="Enter GST No" id='gstNo' name="gstNo" autocomplete='off'  disabled>
                    </div>

                    <div class="col-lg-4 col-md-6 col-xs-12">
                      <label class="control-label">State</label><input type="text" class="form-control" placeholder="Enter State" id='state' name="state" autocomplete='off'  disabled>
                    </div>
              
              </div>


            	<div class="row margin-bottom">
                  <input type="text" class="buttonStatus" id="buttonStatus" name="buttonStatus" hidden>

                  <!-- <button type="button" class="btn btn-success"  id='new' name="new" style="margin-left: 15px;" onclick="newClick();">New</button> -->
                  <button type="button" class="btn btn-success" style="margin-left: 15px;" id='save' name="save" disabled onclick="saveClick();">Save</button>
                  <!-- <button type="button" class="btn btn-success"  id='search' name="search" onclick="searchClick();">Search</button> -->
                  <button type="button" class="btn btn-success"  id='update' name="update" disabled onclick="updateClick();">Update</button>
                  <button type="button" class="btn btn-success"  id='delete' name="delete" disabled onclick="deleteClick();">Delete</button>
                  <button type="button" class="btn btn-success"  id='cancel' name="cancel" onclick="cancelClick();">Cancel</button>
                  <!-- <button type="button" class="btn btn-success"  id='close' name="close">Close</button> -->
               </div>

        </div>
    </form>
   </section>

</div>








<?php require_once 'common/layout_footer.php'; ?>