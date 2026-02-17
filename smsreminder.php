<?php
include("dbconnection.php");
require_once 'common/layout_header.php';
?>

<head>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <!-- Include jQuery UI to fix the datepicker() error -->
   <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
   <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>

<div class="content-wrapper" style="height: auto">
   <section class="content-header">
      <h1></h1>
   </section>

   <section class="content">
   <html>
   <head>
       <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
       <title>Calibration SMS Reminder</title>
       <style>
           body, table, td {
               font-family: "Liberation Sans";
               border-collapse: collapse;
           }
           table {
               border-collapse: collapse;
               width: 70%;
           }
           td {
               border: 1px solid #bababa;
               padding: 6px;
               text-align: center;
           }
           .logbtn {
               background-color: #007bff;
               color: white;
               border: none;
               border-radius: 5px;
               padding: 8px 15px;
               cursor: pointer;
           }
           .logbtn:hover {
               background-color: #0056b3;
           }
       </style>
   </head>

   <body>
       <div align="center">
           <table border="0" cellspacing="0" style="border-bottom: 1px solid black;border-right: 1px solid black;">
               <tr>
                   <td colspan="10" style="font-size:20px; border-bottom: 1px solid #000000;"><b>PTP CNC Toolings Pvt. Ltd.</b></td>
               </tr>
               <tr>
                   <td colspan="10" style="font-size:15px;"><b>CALIBRATION SMS REMINDER REPORT</b></td>
               </tr>

               <tr>
                   <td colspan="5" style="text-align:left;">
                       <label><b>Select All</b></label>
                       <input type="checkbox" id="select_all_checkbox" onclick="toggleSelectAll(this)">
                   </td>
                   <td colspan="5" style="text-align:right;">
                       <button id="sendSelected" class="logbtn">Send Selected SMS</button>
                   </td>
               </tr>

               <tr style="font-weight:bold;">
                   <td>Select</td>
                   <td>No.</td>
                   <td>Gauge No.</td>
                   <td>Customer Name</td>
                   <td>Date</td>
                   <td>Dial Type</td>
                   <td>Phone No.</td>
                   <td>Contact Person</td>
               </tr>

               <?php
               $currdate = date('Y-m-d');
               $dataquery = mysql_query("SELECT * FROM db_calibration ORDER BY cal_date ASC");
               $datanum = mysql_num_rows($dataquery);

               if ($datanum) {
                   $j = 1;
                   while ($datarow = mysql_fetch_array($dataquery)) {
                       $gauge_id = $datarow['gauge_id'];
                       $dataquery1 = mysql_query("SELECT MAX(cal_date) AS cal_date FROM db_calibration WHERE gauge_id='$gauge_id'");
                       $datarow1 = mysql_fetch_array($dataquery1);
                       $cal_date = $datarow1['cal_date']; 
                       $reminderdateplus = date('Y-m-d', strtotime($cal_date . ' + 11 months'));

                       $dial_type = $datarow['dial_type'];
                       $dataquery2 = mysql_query("SELECT * FROM db_salestransaction WHERE gauge_id='$gauge_id'");
                       $customerId = '';
                       if (mysql_num_rows($dataquery2)) {
                           $datarow2 = mysql_fetch_array($dataquery2);
                           $customerId = $datarow2['customerId'];
                       }

                       $Phone = '';
                       $contactPerson = '';
                       $name = '';
                       if ($customerId) {
                           $dataquery3 = mysql_query("SELECT * FROM db_customermaster WHERE customerId='$customerId'");
                           if (mysql_num_rows($dataquery3)) {
                               $datarow3 = mysql_fetch_array($dataquery3);
                               $Phone = $datarow3['phone'];
                               $contactPerson = $datarow3['contactPerson'];
                               $name = $datarow3['name'];
                           }
                       }

                       if ($reminderdateplus <= $currdate) {
                           echo "<tr>
                               <td><input type='checkbox' class='select_item' data-phone='$Phone' data-gauge='$gauge_id' data-caldate='".date('d-M-Y', strtotime($cal_date))."'></td>
                               <td>$j</td>
                               <td>$gauge_id</td>
                               <td>$name</td>
                               <td>".date('d-M-Y', strtotime($cal_date))."</td>
                               <td>$dial_type</td>
                               <td>$Phone</td>
                               <td>$contactPerson</td>
                           </tr>";
                           $j++;
                       }
                   }
               } else {
                   echo "<tr><td colspan='8'>No records found</td></tr>";
               }
               ?>
           </table>
       </div>

       <?php
include("dbconnection.php");
require_once 'common/layout_header.php';
?>

<head>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   <!-- Include jQuery UI to fix the datepicker() error -->
   <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
   <link rel="stylesheet" href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">
</head>

<div class="content-wrapper" style="height: auto">
   <section class="content-header">
      <h1></h1>
   </section>

   <section class="content">
   <html>
   <head>
       <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
       <title>Calibration SMS Reminder</title>
       <style>
           body, table, td {
               font-family: "Liberation Sans";
               border-collapse: collapse;
           }
           table {
               border-collapse: collapse;
               width: 70%;
           }
           td {
               border: 1px solid #bababa;
               padding: 6px;
               text-align: center;
           }
           .logbtn {
               background-color: #007bff;
               color: white;
               border: none;
               border-radius: 5px;
               padding: 8px 15px;
               cursor: pointer;
           }
           .logbtn:hover {
               background-color: #0056b3;
           }
       </style>
   </head>

   <body>
       <div align="center">
           <table border="0" cellspacing="0" style="border-bottom: 1px solid black;border-right: 1px solid black;">
               <tr>
                   <td colspan="10" style="font-size:20px; border-bottom: 1px solid #000000;"><b>PTP CNC Toolings Pvt. Ltd.</b></td>
               </tr>
               <tr>
                   <td colspan="10" style="font-size:15px;"><b>CALIBRATION SMS REMINDER REPORT</b></td>
               </tr>

               <tr>
                   <td colspan="5" style="text-align:left;">
                       <label><b>Select All</b></label>
                       <input type="checkbox" id="select_all_checkbox" onclick="toggleSelectAll(this)">
                   </td>
                   <td colspan="5" style="text-align:right;">
                       <button id="sendSelected" class="logbtn">Send Selected SMS</button>
                   </td>
               </tr>

               <tr style="font-weight:bold;">
                   <td>Select</td>
                   <td>No.</td>
                   <td>Gauge No.</td>
                   <td>Customer Name</td>
                   <td>Date</td>
                   <td>Dial Type</td>
                   <td>Phone No.</td>
                   <td>Contact Person</td>
               </tr>

               <?php
               $currdate = date('Y-m-d');
               $dataquery = mysql_query("SELECT * FROM db_calibration ORDER BY cal_date ASC");
               $datanum = mysql_num_rows($dataquery);

               if ($datanum) {
                   $j = 1;
                   while ($datarow = mysql_fetch_array($dataquery)) {
                       $gauge_id = $datarow['gauge_id'];
                       $dataquery1 = mysql_query("SELECT MAX(cal_date) AS cal_date FROM db_calibration WHERE gauge_id='$gauge_id'");
                       $datarow1 = mysql_fetch_array($dataquery1);
                       $cal_date = $datarow1['cal_date'];
                       $reminderdateplus = date('Y-m-d', strtotime($cal_date . ' + 11 months'));

                       $dial_type = $datarow['dial_type'];
                       $dataquery2 = mysql_query("SELECT * FROM db_salestransaction WHERE gauge_id='$gauge_id'");
                       $customerId = '';
                       if (mysql_num_rows($dataquery2)) {
                           $datarow2 = mysql_fetch_array($dataquery2);
                           $customerId = $datarow2['customerId'];
                       }

                       $Phone = '';
                       $contactPerson = '';
                       $name = '';
                       if ($customerId) {
                           $dataquery3 = mysql_query("SELECT * FROM db_customermaster WHERE customerId='$customerId'");
                           if (mysql_num_rows($dataquery3)) {
                               $datarow3 = mysql_fetch_array($dataquery3);
                               $Phone = $datarow3['phone'];
                               $contactPerson = $datarow3['contactPerson'];
                               $name = $datarow3['name'];
                           }
                       }

                       if ($reminderdateplus <= $currdate) {
                           echo "<tr>
                               <td><input type='checkbox' class='select_item' data-phone='$Phone' data-gauge='$gauge_id' data-caldate='".date('d-M-Y', strtotime($cal_date))."'></td>
                               <td>$j</td>
                               <td>$gauge_id</td>
                               <td>$name</td>
                               <td>".date('d-M-Y', strtotime($cal_date))."</td>
                               <td>$dial_type</td>
                               <td>$Phone</td>
                               <td>$contactPerson</td>
                           </tr>";
                           $j++;
                       }
                   }
               } else {
                   echo "<tr><td colspan='8'>No records found</td></tr>";
               }
               ?>
           </table>
       </div>

       <script>
       // ✅ Function to select/unselect all checkboxes
       function toggleSelectAll(source) {
           document.querySelectorAll('.select_item').forEach(cb => cb.checked= source.checked);
       }

       // ✅ Define getSelectedPhones() — since your button calls it
       function getSelectedPhones() {
           const selected = document.querySelectorAll('.select_item:checked');
           if (selected.length === 0) {
               alert('Please select at least one record.');
               return;
           }

           selected.forEach(cb => {
               const phone = cb.getAttribute('data-phone');
               const gauge = cb.getAttribute('data-gauge');
               const caldate = cb.getAttribute('data-caldate');
               const message = `Dear Sir, Your Clamprite Gage No. ${gauge} is due for calibration on ${caldate}, Kindly calibrate it before expiry date. Call on 9538456478 for more details. Clamprite by PTPCNC.`;
               const encodedMsg = encodeURIComponent(message);
               const url = `https://bizsms.myconnectlounge.in/fe/api/v1/multiSend?username=ptpcnc.trans&apiKey=kfs7jo76b8HlU2RvCu5cTnmhPTwt3O32&unicode=false&from=PTPCNC&to=${phone}&text=${encodedMsg}&dltContentId=1107173139988964549`;

               // const url=`https://bizsms.myconnectlounge.in/fe/api/v1/multiSend?username=ptpcnc.trans&apiKey=kfs7jo76b8HlU2RvCu5cTnmhPTwt3O32&unicode=false&from=PTPCNC&to=${phone}&text=${encodedMsg}`;
            $.ajax({
    url: "send_sms.php",   // <-- change here
    method: "POST",
    data: {
        phone: phone,
        gauge: gauge,
        caldate: caldate
    },
    success: function(response) {
        alert(response);
        window.location.href = 'smsreminder.php';
    },
    error: function() {
        alert('Message sending failed');
    }
});

           });           
       }

       // ✅ Send button handler
       document.getElementById('sendSelected').addEventListener('click', getSelectedPhones);
       </script>
   </body>
   </html>
   </section>
</div>

<?php require_once 'common/layout_footer.php'; ?>

  

   </body>
   </html>
   </section>
</div>

<?php require_once 'common/layout_footer.php'; ?>

  
