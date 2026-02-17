<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>PTP CNC</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <!-- Ionicons -->
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">
  <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
  <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
  <!-- Google Font -->
 
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
  <div class="login-box-body" style="width:400px; border-radius: 10px" >
  <img src="/vishal/PTP/img/logo.jpg" style="width: 350px; margin-bottom: 40px" > 

    <form action="index_ajax.php" method="post">
    <div class="form-group has-feedback">
        <select id="username" name="username" class="form-control"  >
        <option value="-1">Select User</option>
        <?php 
         include ("dbconnection.php");
         ?>
         	<option value="-1">Select</option>
                  <?php
                    //require_once("dbconnPostgres.php");
                    //header("Content-Type: text/html; charset=utf-8");
                    $q1 =  mysql_query("SELECT * FROM db_user ORDER BY username ASC");
                    if($q1)
                    {
                      $c1 = mysql_num_rows($q1);
                      if($c1>0)
                      {
                        while($r1 = mysql_fetch_array($q1))
                        {
                          $username = strtoupper($r1["username"]);?>
                          <option value="<?php echo($username);?>"><?php echo($username);?></option>
                          <?php
                        }
                      }
                      else
                      {
                        ?><option value="-1">No users found</option><?php
                      }
                    }
                    else
                    {
                      ?><option value="-1">Query Error</option><?php
                    }
                  ?>
                </select>
        
      </div>
   
      <div class="form-group has-feedback">
        <input type="password" id="userpassw" name="userpassw" class="form-control" placeholder="Password">
       
      </div>
      <div class="row">        
        <!-- /.col -->
        <div class="col-xs-4">
          
        </div>
        <div class="col-xs-4">
           <center><button type="submit" value="Login" name="submitLogin" id="submitLogin"  class="btn btn-primary btn-block btn-flat">Login</button> </center>

        </div> 
        <div class="col-xs-4">
        
        </div>
        <!-- /.col -->
      </div>
    </form>
  </div>
  <!-- /.login-box-body -->
</div>
<!-- /.login-box -->
<!-- jQuery 3 -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<!-- Bootstrap 3.3.7 -->
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<!-- iCheck -->
<script src="plugins/iCheck/icheck.min.js"></script>
<!-- <script src="js/index.js"></script>
 -->
<script>
/*  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    //});
  //}); */
function postRequest(strURL, fromFunction) 
{
	//alert("fromFunction: "+fromFunction);
	var xmlHttp;
	//stopCount();
	if (window.XMLHttpRequest) {
		// Mozilla, Safari, ...
		var xmlHttp = new XMLHttpRequest();
	} else if (window.ActiveXObject) {// IE
		var xmlHttp = new ActiveXObject("Microsoft.XMLHTTP");
	}
	xmlHttp.open('POST', strURL, true);
	xmlHttp.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
	xmlHttp.onreadystatechange = function() {
		if (xmlHttp.readyState == 4) {
			updatepage(xmlHttp.responseText, fromFunction);
		}
	}
	xmlHttp.send(strURL);
}

function updatepage(str,fromfunction)
{
 //alert(str);
  if(fromfunction=='getUser')
  {
     document.getElementById('username').innerHTML=str;
  }

}

function getUser()
{
	//alert("popup");
	var dept=document.getElementById('dept').value;

	var url="process_ajax.php?oper=getUser&dept="+dept;
	
	postRequest(url,'getUser');
}
</script>
</body>
</html>
