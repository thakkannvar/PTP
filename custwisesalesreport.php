<?php
include("dbconnection.php");
        $cid=$_REQUEST['cid'];
        $fromdate1=$_REQUEST['fdate'];
        $fromdate=date('Y-m-d',strtotime($fromdate1));
        //echo $fromdate."<$$>";
        $todate1=$_REQUEST['tdate'];
        $todate=date('Y-m-d',strtotime($todate1));

        if($fromdate!='1970-01-01' && $todate!='1970-01-01')
         {
          $str="and date>='$fromdate' and date<='$todate'";
         }
         else
         {
          $str="";
         }
         ?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<html>
    <head>
        <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
        <title></title>
        <meta name="generator" content="LibreOffice 4.3.7.2 (Linux)"/>
        <meta name="author" content="root "/>
        <meta name="created" content="2021-04-14T13:42:07.493690920"/>
        <meta name="changedby" content="root "/>
        <meta name="changed" content="2021-04-14T14:37:53.544904216"/>
        <style type="text/css">
            body,div,table,thead,tbody,tfoot,tr,th,td,p { 
                border-collapse: collapse;
                font-family:"Liberation Sans";
            }
            @page {
                size: A4;
            }
            table {
                border-collapse: collapse;
            }
            thead{
               border-collapse: collapse; 
            }
            tbody{
                border: 2px solid black;
                border-collapse: collapse;
            }
            .tr_bottom{
                margin-top: 2px;
                border-bottom: 2px solid black;
            }
            .regular_border{
                border: 1px solid #bababa;
            }
            td{
                border: 1px solid #bababa;
            }
            
        </style>
    </head>
    <body>
        <div id="challan_page" class="challan_page" align="center">
<table align='center' width='70%' class='tblview' border=0 cellspacing=0 style="border-bottom: solid 1px black;border-right: 1px solid black;" >
     
        <tr>            
          <td style="font-size:20px;  border-bottom: 1px solid #000000; border-left: 2px solid #000000; border-right: 1px solid #000000" colspan=7  align="center" valign=middle><b>PTP CNC Toolings Pvt. Ltd.</b></td>
          
        </tr>
        <?
         if($fromdate!='1970-01-01' && $todate!='1970-01-01')
         {
          ?>
          <tr>
          <td style="font-size:15px; border-top: 1px solid #000000; border-left: 2px solid #000000;border-bottom: none; border-right: 1px solid #000000" colspan=7 align="center" valign=middle><b>CUSTOMER WISE SALES REPORT&nbsp; FROM:&nbsp;<?php echo date('d-M-Y',strtotime($fromdate1))?> &nbsp;TO &nbsp;<?php echo date('d-M-Y',strtotime($todate1));?></b></td>
        </tr>
          <?
        }
        else
        {
        ?>
        <tr>
          <td style="font-size:15px; border-top: 1px solid #000000; border-left: 2px solid #000000;border-bottom: none; border-right: 1px solid #000000" colspan=7 align="center" valign=middle><b>CUSTOMER WISE SALES REPORT</b></td>
        </tr>
        <?
        }
        ?>
        <tr class='header'>
          <td  class='txtleft' width='70px' style='font-size:11pt;font-weight:bold; border-left: solid 2px;text-align: center;'>Sr No.</td>
          <td  class='txtleft' width='170px' style='font-size:11pt;font-weight:bold; text-align: center;'>Customer Name</td>
          <td  class='txtleft' width='90px' style='font-size:11pt;font-weight:bold;text-align: center;'>Date</td>
          <td  class='txtleft' width='120px' style='font-size:11pt;font-weight:bold;text-align: center;'>Invoice No.</td>
          <td  class='txtleft' width='90px' style='font-size:11pt;font-weight:bold;text-align: center;'>Invoice Date</td>
          <td  class='txtleft' width='120px' style='font-size:11pt;font-weight:bold;text-align: center;'>Gauge No.</td>
          <td  class='txtleft' width='90px' style='font-size:11pt;font-weight:bold;text-align: center;'> Dial Type</td>
         
        </tr>
        <?
        

         $cuquery=mysql_query("Select * from db_customermaster where customerId='$cid'");
         $curow=mysql_fetch_array($cuquery);
         $cname=$curow['name'];

        $dataquery=mysql_query("Select * from db_salestransaction where customerId='$cid' $str");
        //echo("Select * from db_salestransaction where customerId='$cid' $str");
        
          $datanum=mysql_num_rows($dataquery);
          if($datanum)
          {
           $i=1;
            while($datarow=mysql_fetch_array($dataquery))
            {
              $date=$datarow['date'];
              $dialId=$datarow['dialId'];
              $invoiceNo=$datarow['invoiceNo'];
              $invoiceDate=$datarow['invoiceDate'];
              $gauge_id=$datarow['gauge_id'];

              $dialquery=mysql_query("Select * from db_dialmaster where dialId='$dialId'");
               $dirow=mysql_fetch_array($dialquery);
               $dialName=$dirow['dialName'];
           ?>
      <tr>
                              
                         <td class='txtleft' width='10px' style='font-size:10pt; border-left: solid 2px black;text-align: center;'><?php echo $i;?></td>
                          <td class='txtleft' width='30px' style='font-size:10pt;'><?php echo $cname; ?></td>
                          <td class='txtleft' width='10px' style='font-size:10pt;text-align: center;'><?php echo date('d-M-Y',strtotime($date)); ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $invoiceNo; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo date('d-M-Y',strtotime($invoiceDate)); ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $gauge_id; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $dialName; ?></td>
     </tr>

<?
$i++;

          }
        }
      else
      {
     ?>
          <tr style='background-color:;'>

            <td class='txtleft' colspan='6' width='120px' style='font-size:15pt;text-align:center;border-left: 1px solid black;'>Record not found </td>

          </tr>
          <?
        }
          ?>
        </table>
          </td>
        </tr>
      </table>
        </div>
    </body>










        
                       



