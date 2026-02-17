<?php
   include("dbconnection.php");
    $cal=$_REQUEST['calId'];
    $explo=explode('<$$>',$cal);
    $cal_id=$explo[0];
    $gauge_id=$explo[1];

  $dataquery=mysql_query("Select * from db_calibration where id='$cal_id' and gauge_id='$gauge_id'");
     $datarow=mysql_fetch_array($dataquery);
        $cname=$datarow['cust_name'];
        $cdate1=$datarow['cal_date'];
        $dial_type=$datarow['dial_type'];
        $cdate=date('d-M-Y',strtotime($cdate1));

        $dialquery=mysql_query("select * from db_calibrationsettings where dia='$dial_type'");
        $dialrow=mysql_fetch_array($dialquery);
         $two=$dialrow['20%'];
         $four=$dialrow['40%'];
         $six=$dialrow['60%'];
         $eight=$dialrow['80%'];

 $dataquery1=mysql_query("Select * from db_calibration_sub where cal_id='$cal_id'");
     $datarow1=mysql_fetch_array($dataquery1);

     $obs1_20=$datarow1['obs1_20'];
     $obs1_diff20=$datarow1['obs1_diff20'];
     $obs1_diff_per20=$datarow1['obs1_diff_per20'];
     $obs1_40=$datarow1['obs1_40'];
     $obs1_diff40=$datarow1['obs1_diff40'];
     $obs1_diff_per40=$datarow1['obs1_diff_per40'];
     $obs1_60=$datarow1['obs1_60'];
     $obs1_diff60=$datarow1['obs1_diff60'];
     $obs1_diff_per60=$datarow1['obs1_diff_per60'];
     $obs1_80=$datarow1['obs1_80'];
     $obs1_diff80=$datarow1['obs1_diff80'];
     $obs1_diff_per80=$datarow1['obs1_diff_per80'];
     $obs1_remark=$datarow1['obs1_remark'];


     $obs2_20=$datarow1['obs2_20'];
     $obs2_diff20=$datarow1['obs2_diff20'];
     $obs2_diff_per20=$datarow1['obs2_diff_per20'];
     $obs2_40=$datarow1['obs2_40'];
     $obs2_diff40=$datarow1['obs2_diff40'];
     $obs2_diff_per40=$datarow1['obs2_diff_per40'];
     $obs2_60=$datarow1['obs2_60'];
     $obs2_diff60=$datarow1['obs2_diff60'];
     $obs2_diff_per60=$datarow1['obs2_diff_per60'];
     $obs2_80=$datarow1['obs2_80'];
     $obs2_diff80=$datarow1['obs2_diff80'];
     $obs2_diff_per80=$datarow1['obs2_diff_per80'];
     $obs2_remark=$datarow1['obs2_remark'];


     $obs3_20=$datarow1['obs3_20'];
     $obs3_diff20=$datarow1['obs3_diff20'];
     $obs3_diff_per20=$datarow1['obs3_diff_per20'];
     $obs3_40=$datarow1['obs3_40'];
     $obs3_diff40=$datarow1['obs3_diff40'];
     $obs3_diff_per40=$datarow1['obs3_diff_per40'];
     $obs3_60=$datarow1['obs3_60'];
     $obs3_diff60=$datarow1['obs3_diff60'];
     $obs3_diff_per60=$datarow1['obs3_diff_per60'];
     $obs3_80=$datarow1['obs3_80'];
     $obs3_diff80=$datarow1['obs3_diff80'];
     $obs3_diff_per80=$datarow1['obs3_diff_per80'];
     $obs3_remark=$datarow1['obs3_remark'];

     $obs4_20=$datarow1['obs4_20'];
     $obs4_diff20=$datarow1['obs4_diff20'];
     $obs4_diff_per20=$datarow1['obs4_diff_per20'];
     $obs4_40=$datarow1['obs4_40'];
     $obs4_diff40=$datarow1['obs4_diff40'];
     $obs4_diff_per40=$datarow1['obs4_diff_per40'];
     $obs4_60=$datarow1['obs4_60'];
     $obs4_diff60=$datarow1['obs4_diff60'];
     $obs4_diff_per60=$datarow1['obs4_diff_per60'];
     $obs4_80=$datarow1['obs4_80'];
     $obs4_diff80=$datarow1['obs4_diff80'];
     $obs4_diff_per80=$datarow1['obs4_diff_per80'];
     $obs4_remark=$datarow1['obs4_remark'];

     $obs5_20=$datarow1['obs5_20'];
     $obs5_diff20=$datarow1['obs5_diff20'];
     $obs5_diff_per20=$datarow1['obs5_diff_per20'];
     $obs5_40=$datarow1['obs5_40'];
     $obs5_diff40=$datarow1['obs5_diff40'];
     $obs5_diff_per40=$datarow1['obs5_diff_per40'];
     $obs5_60=$datarow1['obs5_60'];
     $obs5_diff60=$datarow1['obs5_diff60'];
     $obs5_diff_per60=$datarow1['obs5_diff_per60'];
     $obs5_80=$datarow1['obs5_80'];
     $obs5_diff80=$datarow1['obs5_diff80'];
     $obs5_diff_per80=$datarow1['obs5_diff_per80'];
     $obs5_remark=$datarow1['obs5_remark'];


     $obs20_avg=$datarow1['obs20_avg'];
     $obs40_avg=$datarow1['obs40_avg'];
     $obs60_avg=$datarow1['obs60_avg'];
     $obs80_avg=$datarow1['obs80_avg'];
     $total_avg=$datarow1['total_avg'];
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
        <table  width="85%" height="85%" >
            <thead>
                <tr>
                    <th colspan="6"></th>
                    <th align="right"  style="font-size: 11pt;">Gauge Model</th>
                    <th align="right" style="font-size: 11pt;"><? echo $dial_type;?></th>
                </tr>
                <tr>          
                    <th rowspan="2" colspan="2" valign="center" style="font-size: 15pt; "><u>PTP CNC Toolings Pvt. Ltd.</u></th>
                    <th rowspan="2" colspan="3" valign="center" style="font-size: 13pt; ">CLAMPRITE GAUGE TEST REPORT</th>
                    <th align="right"  colspan="2" style="font-size: 11pt;" >Gauge No.</th>
                    <th align="right"  style="font-size: 11pt;" ><?php echo $gauge_id;?></th>
                </tr>
                <tr>
                    <th colspan="1" ></th>
                    <th  align="right"  style="font-size: 11pt;">Date</th>
                    <th align="right" style="font-size: 11pt;"><?php echo $cdate;?></th>
                </tr>
                <tr>         
                    <th style="font-size: 11pt;">CUSTOMER</th>
                    <th align="left" style="font-size: 11pt;"><?php echo $cname;?></th>
                </tr>
            </thead>

            <tbody>

                <tr style="border: 2px solid black">
                    <th style="font-size: 12pt; width:10%" align="center">RDG. NO.</th>
                    <th style="font-size: 12pt; width:20%" align="left">OBSERVATIONS</th>
                    <th style="font-size: 12pt; width:10%">20%</th>
                    <th style="font-size: 12pt; width:10%">40%</th>
                    <th style="font-size: 12pt; width:10%">60%</th>
                    <th style="font-size: 12pt; width:10%">80%</th>
                    <th style="font-size: 12pt; width:10%">VMC Reading</th>
                    <th style="font-size: 12pt; width:20%">REMARKS</th>
                </tr>

                <!-- calibration testing 1 -->
                <tr class="regular_border">
                    <td style="font-size: 11pt;" align="center" rowspan="4">1</td>
                    <td style="font-size: 11pt;text-align: left;">Clamprite Gauge</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $two;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $four;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $six;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $eight;?></td>
                    <td style="font-size: 11pt;text-align: center;" rowspan="4"><?php echo $obs1_remark;?></td>
                    <td rowspan="4"></td>
                </tr>
                <tr class="regular_border">  
                    <td style="font-size: 11pt;text-align: left;">Transducer</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_80;?></td>

                </tr>              
                <tr class="regular_border">
                    <td style="font-size: 11pt;text-align: left;">Difference value</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff80;?></td>

                </tr>
                <tr class="tr_bottom">            
                    <td style="font-size: 11pt;text-align: left;">Difference percent</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff_per20."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff_per40."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff_per60."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs1_diff_per80."%";?></td>

                </tr>
                <!-- calibration testing 2 -->
                <tr class="regular_border">
                    <td style="font-size: 11pt;" align="center" rowspan="4">2</td>
                    <td style="font-size: 11pt;text-align: left;">Clamprite Gauge</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $two;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $four;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $six;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $eight;?></td>
                    <td style="font-size: 11pt;text-align: center;" rowspan="4"><?php echo $obs2_remark;?></td>
                    <td rowspan="4"></td>
                </tr>
                <tr class="regular_border">  
                    <td style="font-size: 11pt;text-align: left;">Transducer</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_80;?></td>

                </tr>              
                <tr class="regular_border">
                    <td style="font-size: 11pt;text-align: left;">Difference value</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff80;?></td>

                </tr>
                <tr class="tr_bottom">            
                    <td style="font-size: 11pt;text-align: left;">Difference percent</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff_per20."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff_per40."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff_per60."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs2_diff_per80."%";?></td>

                </tr>
                <!-- calibration testing 3 -->
                 <tr class="regular_border">
                    <td style="font-size: 11pt;" align="center" rowspan="4">3</td>
                    <td style="font-size: 11pt;text-align: left;">Clamprite Gauge</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $two;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $four;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $six;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $eight;?></td>
                    <td style="font-size: 11pt;text-align: center;" rowspan="4"><?php echo $obs3_remark;?></td>
                    <td rowspan="4"></td>
                </tr>
                <tr class="regular_border">  
                    <td style="font-size: 11pt;text-align: left;">Transducer</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_80;?></td>

                </tr>              
                <tr class="regular_border">
                    <td style="font-size: 11pt;text-align: left;">Difference value</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff80;?></td>

                </tr>
                <tr class="tr_bottom">            
                    <td style="font-size: 11pt;text-align: left;">Difference percent</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff_per20."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff_per40."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff_per60."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs3_diff_per80."%";?></td>

                </tr>
                <!-- calibration testing 4 -->
                 <tr class="regular_border">
                    <td style="font-size: 11pt;" align="center" rowspan="4">4</td>
                    <td style="font-size: 11pt;text-align: left;">Clamprite Gauge</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $two;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $four;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $six;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $eight;?></td>
                    <td style="font-size: 11pt;text-align: center;" rowspan="4"><?php echo $obs4_remark;?></td>
                    <td rowspan="4"></td>
                </tr>
                <tr class="regular_border">  
                    <td style="font-size: 11pt;text-align: left;">Transducer</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_80;?></td>

                </tr>              
                <tr class="regular_border">
                    <td style="font-size: 11pt;text-align: left;">Difference value</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff80;?></td>

                </tr>
                <tr class="tr_bottom">            
                    <td style="font-size: 11pt;text-align: left;">Difference percent</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff_per20."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff_per40."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff_per60."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs4_diff_per80."%";?></td>

                </tr>
                <!-- calibration testing 5 -->
                 <tr class="regular_border">
                    <td style="font-size: 11pt;" align="center" rowspan="4">5</td>
                    <td style="font-size: 11pt;text-align: left;">Clamprite Gauge</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $two;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $four;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $six;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $eight;?></td>
                    <td style="font-size: 11pt;text-align: center;" rowspan="4"><?php echo $obs5_remark;?></td>
                    <td rowspan="4"></td>
                </tr>
                <tr class="regular_border">  
                    <td style="font-size: 11pt;text-align: left;">Transducer</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_80;?></td>

                </tr>              
                <tr class="regular_border">
                    <td style="font-size: 11pt;text-align: left;">Difference value</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff20;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff40;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff60;?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff80;?></td>

                </tr>
                <tr class="tr_bottom">            
                    <td style="font-size: 11pt;text-align: left;">Difference percent</td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff_per20."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff_per40."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff_per60."%";?></td>
                    <td style="font-size: 11pt;text-align: center;"><?php echo $obs5_diff_per80."%";?></td>

                </tr>
                <tr>
                    <th></th>        
                    <th align="left">AVERAGE</th>
                    <th class="regular_border"><?php echo $obs20_avg."%";?></th>
                    <th class="regular_border"><?php echo $obs40_avg."%";?></th>
                    <th class="regular_border"><?php echo $obs60_avg."%";?></th>
                    <th class="regular_border"><?php echo $obs80_avg."%";?></th>
                </tr>
                <tr class="tr_bottom">       
                    <th></th>
                    <th align="left">AVERAGE TOTAL - 3% MAX</th>
                    <th align="center" colspan="4"><?php echo $total_avg."%";?></th>
                </tr>
                <tr style="padding-top: 10px">
                    <td colspan="3" align="left">Checked BY</td>
                    <td colspan="3" align="left">Approved By</td>
                    <td colspan="1" align="left">Authorised Signatory</td>
                </tr>

            </tbody>
        </table>
        </div>
    </body>



