function newClick(){

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=false;	
	document.getElementById("search").disabled=true;
	document.getElementById("update").disabled=true;
	document.getElementById("delete").disabled=true;

	//input box enable/disable
	document.getElementById("searchCustomer").disabled=true;
	document.getElementById("customerName").disabled=false;
	document.getElementById("address").disabled=false;
	document.getElementById("contactPerson").disabled=false;
	document.getElementById("contactNo").disabled=false;
	document.getElementById("email").disabled=false;
	document.getElementById("gstNo").disabled=false;
	document.getElementById("companyPhone").disabled=false;
	document.getElementById("state").disabled=false;

	//storing button status
	document.getElementById("buttonStatus").value="newClicked";


	//fetching new customer id

	var url ="customermaster_ajax.php?oper=newCustomerId";

	$.ajax({

		type:'POST',

		url:url,

		success:function(result)
		{
			result = result.split("<--->");
			if(result[0]==1){      
				document.getElementById("searchCustomer").innerHTML = "<option value="+result[1]+">"+result[2]+"</option>";
			}else{
				alert(result[1]);
				window.location.href="customermaster.php";
			}
		}	

		});
}




function saveClick(){

	var customerName = document.getElementById("customerName").value;
	if(customerName.trim()==""){
		alert("Please Enter Customer Name");
		return false;
	}
	var address = document.getElementById("address").value;
	if(address.trim()==""){
		alert("Please Enter Address Name");
		return false;
	}
	var contactPerson = document.getElementById("contactPerson").value;
	if(contactPerson.trim()==""){
		alert("Please Enter Contact Person Name");
		return false;
	}
	var contactNo = document.getElementById("contactNo").value;
	if(contactNo.trim()==""){
		alert("Please Enter Contact Person Number");
		return false;
	}
	var companyPhone = document.getElementById("companyPhone").value;
	if(companyPhone==""){
		alert("Please Enter Company Phone Number");
		return false;		
	}
	var state = document.getElementById("state").value;
	if(state.trim()==""){
		alert("Please Enter State");
		return false;				
	}

	//optional
	var email = document.getElementById("email").value;
	var gstNo = document.getElementById("gstNo").value;

	//storing button status
	document.getElementById("buttonStatus").value="saveClicked";

	//saving customer details
	var url ="customermaster_ajax.php?oper=saveCustomerDetails&customerName="+customerName+"&address="+address+"&contactPerson="+contactPerson+"&contactNo="+contactNo+"&companyPhone="+companyPhone+"&state="+state+"&email="+email+"&gstNo="+gstNo;
	
	if (confirm('Do you want to save the data...?'))
	{
		$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}
			}	

		});
	}


}


function searchClick(){


	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=true;	
	document.getElementById("search").disabled=true;
	document.getElementById("update").disabled=false;
	document.getElementById("delete").disabled=false;

	//input box enable/disable
	document.getElementById("searchCustomer").disabled=false;
	document.getElementById("customerName").disabled=false;
	document.getElementById("address").disabled=false;
	document.getElementById("contactPerson").disabled=false;
	document.getElementById("contactNo").disabled=false;
	document.getElementById("email").disabled=false;
	document.getElementById("gstNo").disabled=false;
	document.getElementById("companyPhone").disabled=false;
	document.getElementById("state").disabled=false;

	//storing button status
	document.getElementById("buttonStatus").value="searchClicked";


	var url = "customermaster_ajax.php?oper=getCustomerIds";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("searchCustomer").innerHTML = result[1];
       		}
       		else{
       			alert(result[1]);
       			window.location.href="customermaster.php";
       		}
       	}
    });


}

function getCustomerDetails(){


	var customerId = document.getElementById("searchCustomer").value;

	var url = "customermaster_ajax.php?oper=getCustomerDetails&customerId="+customerId;

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
				document.getElementById("customerName").value= result[1];       			
				document.getElementById("address").value= result[2];       			
				document.getElementById("contactPerson").value= result[3];
				document.getElementById("contactNo").value= result[4];       			
				document.getElementById("email").value= result[5];
				document.getElementById("companyPhone").value= result[6];
				document.getElementById("gstNo").value= result[7];
				document.getElementById("state").value= result[8];
       		}
       		else{
       			alert(result[1]);
       			window.location.href="customermaster.php";
       		}
       	}
       });


}

function updateClick(){

	var customerId = document.getElementById("searchCustomer").value;
	if(customerId=="-1"){
		alert("Please Select Customer");
		return false;
	}
	var customerName = document.getElementById("customerName").value;
	if(customerName.trim()==""){
		alert("Please Enter Customer Name");
		return false;
	}
	var address = document.getElementById("address").value;
	if(address.trim()==""){
		alert("Please Enter Address Name");
		return false;
	}
	var contactPerson = document.getElementById("contactPerson").value;
	if(contactPerson.trim()==""){
		alert("Please Enter Contact Person Name");
		return false;
	}
	var contactNo = document.getElementById("contactNo").value;
	if(contactNo.trim()==""){
		alert("Please Enter Contact Person Number");
		return false;
	}
	var companyPhone = document.getElementById("companyPhone").value;
	if(companyPhone==""){
		alert("Please Enter Company Phone Number");
		return false;		
	}
	var state = document.getElementById("state").value;
	if(state.trim()==""){
		alert("Please Enter State");
		return false;				
	}

	//optional
	var email = document.getElementById("email").value;
	var gstNo = document.getElementById("gstNo").value;



	//storing button status
	document.getElementById("buttonStatus").value="updateClicked";

	//update customer details
	var url ="customermaster_ajax.php?oper=updateCustomerDetails&customerId="+customerId+"&customerName="+customerName+"&address="+address+"&contactPerson="+contactPerson+"&contactNo="+contactNo+"&companyPhone="+companyPhone+"&state="+state+"&email="+email+"&gstNo="+gstNo;

	if (confirm('Do you want to update the data...?'))
	{

		$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}
			}	

		});
	}
}

function deleteClick(){
	
	document.getElementById("buttonStatus").value="deleteClicked";

	var customerId = document.getElementById("searchCustomer").value;
	if(customerId=="-1"){
		alert("Please Select Customer");
		return false;
	}


	if(confirm('Do you want to delete the data...?'))
	{

		//delete customer id details
		var url ="customermaster_ajax.php?oper=deleteCustomer&customerId="+customerId;

		$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "customermaster.php"; 
				}
			}	

		});


	}
}

function cancelClick(){
	window.location.href ="customermaster.php";
}
