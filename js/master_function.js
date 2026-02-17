 function isInputNumber(evt)
 {
   var keyCode = (evt.which) ? evt.which : evt.keyCode;
  
    if ((keyCode < 65 || keyCode > 90) && (keyCode > 31 && (keyCode < 48 || keyCode > 57)) && keyCode != 32 && keyCode!=8 && keyCode!=6 && keyCode!=9)
    {
        evt.preventDefault();
    }
    
                
 }

 function isInputNumberWithDecimal(evt)
 {
    var keyCode = (evt.which) ? evt.which : evt.keyCode;
    
    if ((keyCode < 65 || keyCode > 90) && (keyCode > 31 && (keyCode < 48 || keyCode > 57)) && keyCode != 32 && keyCode!=8 && keyCode!=6 && keyCode!=9 && keyCode!=46 && keyCode!=13)
    {
        evt.preventDefault();
    }
              
 }

 
function ValidateEmail(mail) 
{
 if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(mail))
  {
    return (true)
  }
    alert("You have entered an invalid email address!")
    return (false)
}

function ValidateAlpha(evt)
{
	var keyCode1 = (evt.which) ? evt.which : evt.keyCode;
	if(keyCode1 != 32 && keyCode1!=8 && keyCode1!=6 && keyCode1!=9 && keyCode1!=46 && keyCode1!=13)
	{
      var letters = /^[A-Za-z]+$/;
      var keyChar = String.fromCharCode(evt.which || evt.keyCode);
      if(keyChar.match(letters))
      {
      
      }
      else
      {
        evt.preventDefault();
      }
    }
    
}

/*function validateNumber(event){
  console.log(event.keyCode);
  if(event.keyCode<48 || event.keyCode>57)
    if(event.keyCode!=46) return false; 
}*/


function ToUpperCase(idname)
{
  str=document.getElementById(idname).value;
  strupper=str.toUpperCase();
  document.getElementById(idname).value=strupper;
}

// The below two function convert the string to Title Case. Pass the id name to the function. of the onkeyup
function display(idvalue) {
  var id = document.getElementById(idvalue);
  var strvalue = toTitleCase(id.value);
  document.getElementById(idvalue).value=strvalue;

}
function toTitleCase(str) {
  return str.replace(/\w\S*/g, function (txt) {
    return txt.charAt(0).toUpperCase() + txt.substr(1);
  });
}