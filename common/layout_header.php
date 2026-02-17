<?php 
if(!isset($_SESSION))
{
    session_start();
}
date_default_timezone_set('Asia/Kolkata'); 
include("dbconnection.php");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<title>CALIBRATION MODULE - Calibrationmodule</title>
<!-- Tell the browser to be responsive to screen width -->
<meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
<script src="bower_components/jquery/dist/jquery.min.js"></script>

<link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
<!-- Font Awesome -->
<link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
<!-- Ionicons -->
<link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">



<link rel="stylesheet" href="bower_components/select2/dist/css/select2.min.css">
<!-- Theme style -->
<link rel="stylesheet" href="dist/css/AdminLTE.min.css">

<link rel="stylesheet" href="dist/css/skins/skin-blue.min.css">


 <link rel="stylesheet" href="dist/jquery-ui.css">
  <link rel="stylesheet" href="/resources/demos/style.css">
  <script src="dist/jquery-1.12.4.js"></script>
  <script src="dist/jquery-ui.js"></script>
 <script>
  $( function() {
    $( "#datepicker" ).datepicker(
      {
         changeMonth: true,
         yearRange: '1930:2025',
         dateFormat : 'dd-mm-yy',
         changeYear: true,
         maxDate: "0D"
      }



      );
   
  } );
  </script>
</head>
<body class="hold-transition skin-blue sidebar-mini">
<!--<body class="hold-transition skin-blue sidebar-mini sidebar-collapse fixed sidebar-expanded-on-hover">-->
<div class="wrapper">
<!-- Main Header -->
<header class="main-header">
  <!-- Logo -->
  <a href="#" class="logo">
  <!-- mini logo for sidebar mini 50x50 pixels -->
  <span class="logo-mini">CALIBRATIONMODULE</span>
  <!-- logo for regular state and mobile devices -->
  <span class="logo-lg"><b>CALIBRATIONMODULE</b> Calibrationmodule</span> </a>
  <!-- Header Navbar -->
  <nav class="navbar navbar-static-top" role="navigation">
    <!-- Sidebar toggle button-->
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button"> <span class="sr-only">Toggle navigation</span> </a>
    <!-- Navbar Right Menu -->
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <li class="dropdown">
                <a class="dropdown-toggle" data-toggle="dropdown" href="#"><?php echo $_SESSION["fullusername"];?><span class="caret"></span></a>
                <ul class="dropdown-menu">
                <li><a href="change_password.php">Change Password</a></li>
                  <li><a href="index.php">Logout</a></li>
                </ul>
              </li>
      </ul>
    </div>
  </nav>
</header>
<!-- Left side column. contains the logo and sidebar -->
<?php require_once 'layout_menu.php'; ?>
