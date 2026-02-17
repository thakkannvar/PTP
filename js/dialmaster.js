function newClick(){

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=false;	
	document.getElementById("search").disabled=true;
	document.getElementById("update").disabled=true;
	document.getElementById("delete").disabled=true;

	document.getElementById("selectDial").disabled=true;
	document.getElementById("dialName").disabled=false;
	document.getElementById("description").disabled=false;

/*	var url ="dialmaster_ajax.php?oper=newDialId";

	$.ajax({

			type:'POST',

			url:url,

			success:function(result)
			{
				result = result.split("<--->");
				if(result[0]==1){      
					document.getElementById("selectDial").innerHTML = "<option value='"+result[1]+"'>"+result[2]+"</option>";

				}else{
					alert(result[1]);
					window.location.href = "dialmaster.php"; 
				}
			}	

	});*/

}
function saveClick(){

	var dialName = document.getElementById("dialName").value;
	if(dialName.trim()==""){
		alert("Please Enter dial Name");
		return false;
	}

	var description = document.getElementById("description").value;
	if(description.trim()==""){
		alert("Please Enter description");
		return false;
	}

	var selectDial = document.getElementById("selectDial").value;
	//update customer details
	var url ="dialmaster_ajax.php?oper=saveDialDetails&selectDial="+selectDial+"&dialName="+dialName+"&description="+description;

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
					window.location.href = "dialmaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "dialmaster.php"; 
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

	document.getElementById("selectDial").disabled=false;
	document.getElementById("dialName").disabled=false;
	document.getElementById("description").disabled=false;


	var url = "dialmaster_ajax.php?oper=getIds";

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
       			document.getElementById("selectDial").innerHTML = result[1];
       		}
       		else{
       			alert(result[1]);
       			window.location.href="dialmaster.php";
       		}
       	}
       });

}
function getDialDetails(){

	var dialId = document.getElementById("selectDial").value;
	if(dialId=="-1"){
		alert("Please Select dial type");
		return false;
	}

	var url = "dialmaster_ajax.php?oper=getDialDetails&dialId="+dialId;

	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){
				document.getElementById("dialName").value= result[1];       			
				document.getElementById("description").value= result[2];       			

       		}
       		else{
       			alert(result[1]);
       			window.location.href="dialmaster.php";
       		}
       	}
       });


}

function updateClick(){

	var dialId = document.getElementById("selectDial").value;
	if(dialId=="-1"){
		alert("Please Select dial type");
		return false;
	}


	var dialName = document.getElementById("dialName").value;
	if(dialName.trim()==""){
		alert("Please Enter dial Name");
		return false;
	}

	var description = document.getElementById("description").value;
	if(description.trim()==""){
		alert("Please Enter description");
		return false;
	}


	//update customer details
	var url ="dialmaster_ajax.php?oper=updateDialDetails&dialId="+dialId+"&dialName="+dialName+"&description="+description;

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
					window.location.href = "dialmaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "dialmaster.php"; 
				}
			}	

		});
	}

}

function deleteClick(){

	var dialId = document.getElementById("selectDial").value;
	if(dialId=="-1"){
		alert("Please Select dial type");
		return false;
	}

	var url ="dialmaster_ajax.php?oper=deleteDialDetails&dialId="+dialId;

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
					window.location.href = "dialmaster.php"; 
				}else{
					alert(result[1]);
					window.location.href = "dialmaster.php"; 
				}
			}	

		});
	}

}





function cancelClick(){
	window.location.href ="dialmaster.php";
}