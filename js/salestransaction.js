function newClick(){

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=false;	
	document.getElementById("search").disabled=true;

	/*document.getElementById("update").disabled=true;
	document.getElementById("delete").disabled=true; */



	document.getElementById("salesId").disabled = true;	
	document.getElementById("selectCustomer").disabled = false;
	document.getElementById("date").disabled = false;
	document.getElementById("address").disabled = false;
	document.getElementById("selectDial").disabled = false;	
	//document.getElementById("selectAdapter").disabled = false;
	document.getElementById("invoiceNo").disabled = false;
	document.getElementById("invoiceDate").disabled = false;

	
	document.getElementById("buttonStatus").value="newClicked";

	//fetching customer ids
	var url = "salestransaction_ajax.php?oper=getCustomerIds";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("selectCustomer").innerHTML = result[1];
       		}
       		/*else{
       			alert(result[1]);
       			window.location.href="salestransaction.php";
       		}*/
       	}
    });

	var url = "salestransaction_ajax.php?oper=getIds";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("selectDial").innerHTML = result[1];
       		}
       		/*else{
       			alert(result[1]);
       			window.location.href="salestransaction.php";
       		}*/
       	}
    });

  /*  var url = "salestransaction_ajax.php?oper=getadapter";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("checkBoxes").innerHTML = result[1];
       		}
       		
       	}
    });*/
}

function getAddress(){
	var customerId = document.getElementById("selectCustomer").value;

	var url = "salestransaction_ajax.php?oper=getAddress&customerId="+customerId;

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("address").value = result[1];
       		}
       		else{
       			alert(result[1]);
       		}
       	}
    });

}


function searchClick(){

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=true;	
	document.getElementById("search").disabled=true;
	
	/*document.getElementById("update").disabled=false;
	document.getElementById("delete").disabled=false;*/

	document.getElementById("salesId").disabled = false;	
	document.getElementById("selectCustomer").disabled = false;
	document.getElementById("date").disabled = false;
	document.getElementById("address").disabled = false;
	document.getElementById("selectDial").disabled = false;	
	document.getElementById("selectAdapter").disabled = false;
	document.getElementById("invoiceNo").disabled = false;
	document.getElementById("invoiceDate").disabled = false;


	document.getElementById("buttonStatus").value="searchClicked";
}

function getSalesDetails(){

	var salesId = document.getElementById("salesId").value;

	var url = "salestransaction_ajax.php?oper=getSalesDetails&salesId="+salesId;

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		//ALERT(result);
       		if(result[0]=="1"){
                 
				document.getElementById("selectCustomer").innerHTML = result[1];       			
				document.getElementById("address").value= result[2];       			
				document.getElementById("date").value= result[3];
				document.getElementById("selectDial").innerHTML= result[4];       			
				document.getElementById("checkBoxes").innerHTML= result[5];
				//alert(result[5]);
				document.getElementById("invoiceNo").value= result[6];
				document.getElementById("invoiceDate").value= result[7];
       		
       		}
       		else{
       			alert(result[1]);
       			//window.location.href="customermaster.php";
       		}
       	}
       });


}

function saveClick(){

	var customerId = document.getElementById("selectCustomer").value;
	if(customerId=="-1"){
		alert("Please Select Customer Name");
		return false;
	}

	var address = document.getElementById("address").value;
	if(address.trim()==""){
		alert("Please Enter Address Name");
		return false;
	}

	var date = document.getElementById("date").value;
	if(date.trim()==""){
		alert("Please Enter Date");
		return false;
	}

	var dialId = document.getElementById("selectDial").value;
	if(dialId.trim()==""){
		alert("Please Select Dial");
		return false;				
	}

	var invoiceDate = document.getElementById("invoiceDate").value;
	if(invoiceDate.trim()==""){
		alert("Please Enter Invoice Date");
		return false;				
	}

	var invoiceNo = document.getElementById("invoiceNo").value;
	if(invoiceNo.trim()==""){
		alert("Please Enter Invoice No");
		return false;				
	}

	

	//remove last comma or nothing is selected keep it blank.
	//adapterIds = adapterIds.substr(0, adapterIds.length-1);

	document.getElementById("buttonStatus").value="saveClicked";

	if (confirm('Do you want to save the data.?'))
	{
		//document.getElementById('fromid').target=''
		document.getElementById('formid').submit();
	}


	
}

function cancelClick(){

	window.location.href = "salestransaction.php";

}