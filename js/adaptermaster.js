function newClick(){

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=false;	
	document.getElementById("search").disabled=true;
	document.getElementById("update").disabled=true;
	document.getElementById("delete").disabled=true;

	document.getElementById("selectAdapter").disabled=true;
	document.getElementById("adapterName").disabled=false;
	document.getElementById("description").disabled=false;

/*	var url ="adaptermaster_ajax.php?oper=newadapterId";

	$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					document.getElementById("selectAdapter").innerHTML = "<option value='"+result[1]+"'>"+result[2]+"</option>";

				}else{
					alert(result[1]);
					window.location.href = "adaptermaster.php"; 
				}
			}	

	});*/

}
function saveClick(){

	var adapterName = document.getElementById("adapterName").value;
	if(adapterName.trim()==""){
		alert("Please Enter adapter Name");
		return false;
	}

	var description = document.getElementById("description").value;
	if(description.trim()==""){
		alert("Please Enter description");
		return false;
	}

	var selectAdapter = document.getElementById("selectAdapter").value;
	//update customer details
	var url ="adaptermaster_ajax.php?oper=saveadapterDetails&selectAdapter="+selectAdapter+"&adapterName="+adapterName+"&description="+description;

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
					window.location.href = "adaptermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "adaptermaster.php"; 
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

	document.getElementById("selectAdapter").disabled=false;
	document.getElementById("adapterName").disabled=false;
	document.getElementById("description").disabled=false;


	var url = "adaptermaster_ajax.php?oper=getIds";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("selectAdapter").innerHTML = result[1];
       		}
       		else{
       			alert(result[1]);
       			window.location.href="adaptermaster.php";
       		}
       	}
       });

}
function getadapterDetails(){

	var adapterId = document.getElementById("selectAdapter").value;
	if(adapterId=="-1"){
		alert("Please Select adapter type");
		return false;
	}

	var url = "adaptermaster_ajax.php?oper=getadapterDetails&adapterId="+adapterId;

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
				document.getElementById("adapterName").value= result[1];       			
				document.getElementById("description").value= result[2];       			

       		}
       		else{
       			alert(result[1]);
       			window.location.href="adaptermaster.php";
       		}
       	}
       });


}

function updateClick(){

	var adapterId = document.getElementById("selectAdapter").value;
	if(adapterId=="-1"){
		alert("Please Select adapter type");
		return false;
	}


	var adapterName = document.getElementById("adapterName").value;
	if(adapterName.trim()==""){
		alert("Please Enter adapter Name");
		return false;
	}

	var description = document.getElementById("description").value;
	if(description.trim()==""){
		alert("Please Enter description");
		return false;
	}


	//update customer details
	var url ="adaptermaster_ajax.php?oper=updateadapterDetails&adapterId="+adapterId+"&adapterName="+adapterName+"&description="+description;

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
					window.location.href = "adaptermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "adaptermaster.php"; 
				}
			}	

		});
	}

}

function deleteClick(){

	var adapterId = document.getElementById("selectAdapter").value;
	if(adapterId=="-1"){
		alert("Please Select adapter type");
		return false;
	}

	var url ="adaptermaster_ajax.php?oper=deleteadapterDetails&adapterId="+adapterId;

	if (confirm('Do you want to delete the data...?'))
	{

		$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					alert(result[1]);
					window.location.href = "adaptermaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "adaptermaster.php"; 
				}
			}	

		});
	}

}





function cancelClick(){
	window.location.href ="adaptermaster.php";
}