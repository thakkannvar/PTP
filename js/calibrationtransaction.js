
function newClick(){
//Write code for save function.Given by:Sandip K.Programmer:Sonam.Date:13/10/2022.

	//button disable 
	document.getElementById("new").disabled=true;
	document.getElementById("calcu").disabled=false;	
	/*document.getElementById("search").disabled=true;*/

	/*document.getElementById("update").disabled=true;
	document.getElementById("delete").disabled=true; */




	document.getElementById("salesId").disabled = false;	 
	document.getElementById("customerName").disabled = false;	 
	document.getElementById("invoiceNo").disabled = false;	 
	
	document.getElementById("calibrationDate").disabled = false;
	document.getElementById("secondParty").disabled = false;
	document.getElementById("thirdParty").disabled = false;	
	document.getElementById("selectDial").disabled = false;	
	document.getElementById("selectAdapter").disabled = false;	
	document.getElementById("clcscr").disabled = false;	
	document.getElementById("bxtype").disabled = false;	
	document.getElementById("otpart").disabled = false;	


	
	document.getElementById("buttonStatus").value="newClicked";
}
	function searchClick(){

	//button disable 
	document.getElementById('searchdata').style.display="block";
	document.getElementById("new").disabled=true;
	document.getElementById("save").disabled=true;	
	document.getElementById("search").disabled=true;

	/*document.getElementById("update").disabled=false;
	document.getElementById("delete").disabled=false;

	document.getElementById("salesId").disabled = true;	 
	document.getElementById("inwardInspection").disabled = false;
	document.getElementById("calibrationDate").disabled = false;
	document.getElementById("secondParty").disabled = false;
	document.getElementById("thirdParty").disabled = false;	*/


	document.getElementById("buttonStatus").value="searchClicked";
	}

function getSalesDetails(){
	var salesId = document.getElementById("salesId").value;
  // alert(salesId);
	var url = "calibrationtransaction_ajax.php?oper=getSalesDetails&salesId="+salesId;
//alert(url);
	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {

              //alert(result);
       		result = result.split("<--->");
       		if(result[0]=="1"){
				document.getElementById("customerName").value = result[1];       			     			
				//document.getElementById("selectDial").value= result[2];       			
				//document.getElementById("checkBoxes").innerHTML= result[3];
				document.getElementById("invoiceNo").value= result[4];

				//getDialSuffix(result[5]);


       		}
       		/*else{
       			alert(result[1]);
       			window.location.href="calibrationtransaction.php";
       		}*/
       	}
    });
}
function getDialSuffix(){

	//dialSuffix = dialSuffix.substr(dialSuffix.length-3, dialSuffix.length);

    //alert(dialSuffix);
    var dialSuffix=document.getElementById('selectDial').value;
	var url = "calibrationtransaction_ajax.php?oper=getCalibrationSettings&dialSuffix="+dialSuffix;
//alert(url);
	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       		result = result.split("<--->");
       		if(result[0]=="1"){

				document.getElementById('twentyPercentText').innerHTML = result[1];	
				document.getElementById('fortyPercentText').innerHTML = result[2];
				document.getElementById('sixtyPercentText').innerHTML = result[3];
				document.getElementById('eightyPercentText').innerHTML = result[4];

				document.getElementById('twentyPercentText2').innerHTML = result[1];	
				document.getElementById('fortyPercentText2').innerHTML = result[2];
				document.getElementById('sixtyPercentText2').innerHTML = result[3];
				document.getElementById('eightyPercentText2').innerHTML = result[4];

				document.getElementById('twentyPercentText3').innerHTML = result[1];	
				document.getElementById('fortyPercentText3').innerHTML = result[2];
				document.getElementById('sixtyPercentText3').innerHTML = result[3];
				document.getElementById('eightyPercentText3').innerHTML = result[4];

				document.getElementById('twentyPercentText4').innerHTML = result[1];	
				document.getElementById('fortyPercentText4').innerHTML = result[2];
				document.getElementById('sixtyPercentText4').innerHTML = result[3];
				document.getElementById('eightyPercentText4').innerHTML = result[4];

				document.getElementById('twentyPercentText5').innerHTML = result[1];	
				document.getElementById('fortyPercentText5').innerHTML = result[2];
				document.getElementById('sixtyPercentText5').innerHTML = result[3];
				document.getElementById('eightyPercentText5').innerHTML = result[4];
       		}
       		else{
       			alert(result[1]);
       			window.location.href="calibrationtransaction.php";
       		}
       	}
    });
}


function differenceCalculate(value,input,difference,differenceInPercent){

    
	var value1 = parseFloat(document.getElementById(value).innerHTML);

	if(value1=="")
	{
		value1=0;
	}

	var input = parseFloat(document.getElementById(input).value);

	if(input=="")
	{
		input=0;
	}

    
    //alert(value1);
	var differenceValue = parseFloat(value1 -input).toFixed(2);


	var diffInPercentValue = ((differenceValue/value1)*100).toFixed(2);

	//alert(diffInPercentValue);
	//diffInPercentValue=Math.abs(diffInPercentValue);

	//var diffInPercentValue = Math.round((diffInPercentValue + Number.EPSILON) * 100) / 100
  //alert(difference);
	document.getElementById(difference).value = differenceValue;

	document.getElementById(differenceInPercent).value = diffInPercentValue;


}
function saveClick()
{
	var adb=document.getElementById('twentyPercentInPercent5').value;
	//alert(adb);
  

	if (confirm('Do you want to save the data.?'))
	{
		document.getElementById('formid').action="calibrationtransaction_ajax.php?oper=saveClick";
		document.getElementById('formid').target="_self";
		document.getElementById('formid').submit();
	}

}
function calavg()
{
     var two=parseFloat(document.getElementById('twentyPercentInPercent1').value);
     var four=parseFloat(document.getElementById('twentyPercentInPercent2').value);
     var six=parseFloat(document.getElementById('twentyPercentInPercent3').value);
     var eight=parseFloat(document.getElementById('twentyPercentInPercent4').value);
	 var ten=parseFloat(document.getElementById('twentyPercentInPercent5').value);
	 var avg1=parseFloat(two+ four + six + eight + ten);
	 var avg20=avg1/5;
	 //alert(avg20);
	 document.getElementById('twentyAvgInPercent5').value=avg20.toFixed(2);


	 var two=parseFloat(document.getElementById('fortyPercentInPercent1').value);
     var four=parseFloat(document.getElementById('fortyPercentInPercent2').value);
     var six=parseFloat(document.getElementById('fortyPercentInPercent3').value);
     var eight=parseFloat(document.getElementById('fortyPercentInPercent4').value);
	 var ten=parseFloat(document.getElementById('fortyPercentInPercent5').value);
	 var avg1=parseFloat(two+ four + six + eight + ten);
	 var avg40=avg1/5;
	 //alert(avg40);
	 document.getElementById('fortyAvgInPercent5').value=avg40.toFixed(2);

	 var two=parseFloat(document.getElementById('sixtyPercentInPercent1').value);
     var four=parseFloat(document.getElementById('sixtyPercentInPercent2').value);
     var six=parseFloat(document.getElementById('sixtyPercentInPercent3').value);
     var eight=parseFloat(document.getElementById('sixtyPercentInPercent4').value);
	 var ten=parseFloat(document.getElementById('sixtyPercentInPercent5').value);
	 var avg1=parseFloat(two+ four + six + eight + ten);
	 var avg60=avg1/5;
	 //alert(avg60);
	 document.getElementById('sixtyAvgInPercent5').value=avg60.toFixed(2);

	  var two=parseFloat(document.getElementById('eightyPercentInPercent1').value);
     var four=parseFloat(document.getElementById('eightyPercentInPercent2').value);
     var six=parseFloat(document.getElementById('eightyPercentInPercent3').value);
     var eight=parseFloat(document.getElementById('eightyPercentInPercent4').value);
	 var ten=parseFloat(document.getElementById('eightyPercentInPercent5').value);
	 var avg1=parseFloat(two+ four + six + eight + ten);
	 var avg80=avg1/5;
	// alert(avg80);
	 document.getElementById('eightyAvgInPercent5').value=avg80.toFixed(2);


	 avgInPer=parseFloat(avg20+ avg40 +avg60 +avg80);
	 total_avgInPer=avgInPer/4;
    // alert(total_avgInPer);
	  document.getElementById('twentyTotalAvgInPercent5').value=total_avgInPer.toFixed(2);
      document.getElementById("save").disabled=false;	
	


}
function getAllDetails()
{
	 var cal_id=document.getElementById('calId').value;
     var url = "calibrationtransaction_ajax.php?oper=getAllDetails&cal_id="+cal_id;
//alert(url);
	$.ajax({

       type:'POST',

       url:url,

       success:function(result)
       {
       	//alert(result);
       		result1 = result.split("<--->");
       		  //alert(result1[0]);
       		  str=result1[0].split("<$$>");
             //alert(str);
				stra=str[0].split(',');
				 var ch_leng=stra.length;
				for(var j=0;j<=ch_leng-1;j++)
				{
						for(var i=0; i<=7;i++)
						{
								if(document.getElementById(i+'_in').value==stra[j])
								{
								//alert(stra[j]);
								document.getElementById(i+'_in').checked=true;
								break;
								}
						}
				}
          
       		    document.getElementById('secondParty').value=str[1];
       		    document.getElementById('thirdParty').value=str[2];
       		    document.getElementById('calibrationDate').value=str[3];
       		    document.getElementById('selectDial').value=str[4];
       		    document.getElementById('selectAdapter').value=str[5];
       		    document.getElementById('clcscr').value=str[6];
       		    document.getElementById('bxtype').value=str[7];
       		    document.getElementById('otpart').value=str[8];
       		    if(str[9]=='1')
       		    {
       		    	document.getElementById('cghead').checked=true;
       		    }
       		   //alert(str[11]);
       		    document.getElementById('customerName').value=str[11];
       		    document.getElementById('invoiceNo').value=str[10];
       		   
 

             str1=result1[1].split("<@@>");
           
				document.getElementById('twentyPercentInput1').value=str1[0];	
				document.getElementById('twentyPercentDifference1').value = str1[1];
				document.getElementById('twentyPercentInPercent1').value = str1[2];
				document.getElementById('fortyPercentInput1').value = str1[3];
				document.getElementById('fortyPercentDifference1').value = str1[4];	
				document.getElementById('fortyPercentInPercent1').value = str1[5];
				document.getElementById('sixtyPercentInput1').value = str1[6];
				document.getElementById('sixtyPercentDifference1').value = str1[7];
                document.getElementById('sixtyPercentInPercent1').value = str1[8];	
				document.getElementById('eightyPercentInput1').value = str1[9];
				document.getElementById('eightyPercentDifference1').value = str1[10];
                document.getElementById('eightyPercentInPercent1').value = str1[11];
                document.getElementById('vmciReading1').value = str1[12];

				document.getElementById('twentyPercentInput2').value = str1[13];	
				document.getElementById('twentyPercentDifference2').value = str1[14];
				document.getElementById('twentyPercentInPercent2').value = str1[15];
				document.getElementById('fortyPercentInput2').value = str1[16];
				document.getElementById('fortyPercentDifference2').value = str1[17];	
				document.getElementById('fortyPercentInPercent2').value = str1[18];
				document.getElementById('sixtyPercentInput2').value = str1[19];
				document.getElementById('sixtyPercentDifference2').value = str1[20];
                document.getElementById('sixtyPercentInPercent2').value = str1[21];	
				document.getElementById('eightyPercentInput2').value = str1[22];
				document.getElementById('eightyPercentDifference2').value = str1[23];
				document.getElementById('eightyPercentInPercent2').value = str1[24];
                document.getElementById('vmciReading2').value = str1[25];

                document.getElementById('twentyPercentInput3').value = str1[26];	
				document.getElementById('twentyPercentDifference3').value = str1[27];
				document.getElementById('twentyPercentInPercent3').value = str1[28];
				document.getElementById('fortyPercentInput3').value = str1[29];
				document.getElementById('fortyPercentDifference3').value = str1[30];	
				document.getElementById('fortyPercentInPercent3').value = str1[31];
				document.getElementById('sixtyPercentInput3').value = str1[32];
				document.getElementById('sixtyPercentDifference3').value = str1[33];
                document.getElementById('sixtyPercentInPercent3').value = str1[34];	
				document.getElementById('eightyPercentInput3').value = str1[35];
				document.getElementById('eightyPercentDifference3').value = str1[36];
				document.getElementById('eightyPercentInPercent3').value = str1[37];
                document.getElementById('vmciReading3').value = str1[38];
       		
       		    document.getElementById('twentyPercentInput4').value = str1[39];	
				document.getElementById('twentyPercentDifference4').value = str1[40];
				document.getElementById('twentyPercentInPercent4').value = str1[41];
				document.getElementById('fortyPercentInput4').value = str1[42];
				document.getElementById('fortyPercentDifference4').value = str1[43];	
				document.getElementById('fortyPercentInPercent4').value = str1[44];
				document.getElementById('sixtyPercentInput4').value = str1[45];
				document.getElementById('sixtyPercentDifference4').value = str1[46];
                document.getElementById('sixtyPercentInPercent4').value = str1[47];	
				document.getElementById('eightyPercentInput4').value = str1[48];
				document.getElementById('eightyPercentDifference4').value = str1[49];
				document.getElementById('eightyPercentInPercent4').value = str1[50];
                document.getElementById('vmciReading4').value = str1[51];

                document.getElementById('twentyPercentInput5').value = str1[52];	
				document.getElementById('twentyPercentDifference5').value = str1[53];
				document.getElementById('twentyPercentInPercent5').value = str1[54];
				document.getElementById('fortyPercentInput5').value = str1[55];
				document.getElementById('fortyPercentDifference5').value = str1[56];	
				document.getElementById('fortyPercentInPercent5').value = str1[57];
				document.getElementById('sixtyPercentInput5').value = str1[58];
				document.getElementById('sixtyPercentDifference5').value = str1[59];
                document.getElementById('sixtyPercentInPercent5').value = str1[60];	
				document.getElementById('eightyPercentInput5').value = str1[61];
				document.getElementById('eightyPercentDifference5').value = str1[62];
				document.getElementById('eightyPercentInPercent5').value = str1[63];
                document.getElementById('vmciReading5').value = str1[64];

                document.getElementById('twentyAvgInPercent5').value = str1[65];	
				document.getElementById('fortyAvgInPercent5').value = str1[66];
				document.getElementById('sixtyAvgInPercent5').value = str1[67];
				document.getElementById('eightyAvgInPercent5').value = str1[68];
				document.getElementById('twentyTotalAvgInPercent5').value = str1[69];
                 
                document.getElementById('fileupload').style.display="block"; 
                /* alert(str[12]);
       		    if(str[12]!="")
       		    {
       		    	document.getElementById('uploadfile2').value=str[12];
       		    }*/
                document.getElementById('view').disabled=false; 

 
       	}
    });
}
function saveupfile()
{
	//alert("hii");
	var cal_id=document.getElementById('calId').value;
	if (confirm('Do you want to upload the file?'))
	{
		document.getElementById('formid').action="calibrationtransaction_ajax.php?oper=saveupfile&calId="+cal_id;
		document.getElementById('formid').target="_self";
		document.getElementById('formid').submit();
	}
}
function viewClick()
{
	var cal_id=document.getElementById('calId').value;
	window.open("calibrationreport.php?&calId="+cal_id);
}