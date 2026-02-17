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
<table align='center' width='100%' class='tblview' border=0 cellspacing=0 style="border-bottom: solid 1px black;border-right: 1px solid black;" >
     
        <tr>            
          <td style="font-size:20px;  border-bottom: 1px solid #000000; border-left: 2px solid #000000; border-right: 1px solid #000000" colspan=9  align="center" valign=middle><b>PTP CNC Toolings Pvt. Ltd.</b></td>
          
        </tr>
        <tr>
          <td style="font-size:15px; border-top: 1px solid #000000; border-left: 2px solid #000000;border-bottom: none; border-right: 1px solid #000000" colspan=9 align="center" valign=middle><b>CUSTOMER MASTER REPORT</b></td>
        </tr>
        <tr class='header'>
          <td  class='txtleft' width='70px' style='font-size:11pt;font-weight:bold; border-left: solid 2px;text-align: center;'>Customer Id</td>
          <td  class='txtleft' width='170px' style='font-size:11pt;font-weight:bold; text-align: center;'>Customer Name</td>
          <td  class='txtleft' width='170px' style='font-size:11pt;font-weight:bold;text-align: center;'>Customer Address</td>
          <td  class='txtleft' width='90px' style='font-size:11pt;font-weight:bold;text-align: center;'>Contact Person Name</td>
          <td  class='txtleft' width='90px' style='font-size:11pt;font-weight:bold;text-align: center;'>Contact Person Number</td>
          <td  class='txtleft' width='70px' style='font-size:11pt;font-weight:bold;text-align: center;'>Company Phone Number</td>
          <td  class='txtleft' width='170px' style='font-size:11pt;font-weight:bold;text-align: center;'> GSTNO</td>
          <td  class='txtleft' width='170px' style='font-size:11pt;font-weight:bold;text-align: center;'> State</td>
        </tr>
        <?
        include("dbconnection.php");
        $srno=1;
       
          //$type=$_REQUEST['type'];
          /*if($type!="all")
          {
*/               // $sql1=mysql_query("select * from db_customermaster order by customerId");
           /* }
            else{
                $sql1=mysql_query("select * from db_customermaster ");

            }*/





                $query=mysql_query("select * from db_customermaster order by customerId");
              
                 $num1=mysql_num_rows($query);
           
               // echo $num1;
                if($num1)
                {
                    // echo "hii";
                    while($row1=mysql_fetch_array($query))
                    {
                        $customerId=$row1['customerId'];
                        $name=$row1['name'];
                        $address=$row1['address'];
                        $phone=$row1['phone'];
                        $email=$row1['email'];
                        $companyPhone=$row1['companyPhone'];
                        $gstNo=$row1['gstNo'];
                        $state=$row1['state'];
                        $contactPerson=$row1['contactPerson'];
                       

                        ?>
                                <tr>
                              
                         <td class='txtleft' width='10px' style='font-size:10pt; border-left: solid 2px black;text-align: center;'><?php echo $customerId ;?></td>
                          <td class='txtleft' width='30px' style='font-size:10pt;'><a href="custwisesalesreport.php?&cid=<?php echo $customerId?>"><?php echo $name; ?></a></td>
                          <td class='txtleft' width='10px' style='font-size:10pt;'><?php echo $address; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: left;'><?php echo $contactPerson; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: left;'><?php echo $phone; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $companyPhone; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $email; ?></td>
                          <td class='txtleft' width='20px' style='font-size:10pt; text-align: center;'><?php echo $gstNo; ?></td>
                          
                 
                        </tr>
                        <?php
                                
                    }
                }
                    
            
        else
        {
          ?>

          <tr style='background-color:;'>

            <td class='txtleft' colspan='7' width='120px' style='font-size:15pt;text-align:center;border-left: 1px solid black;'>Record not found </td>

          </tr>

          <?php
        }

        ?>
                  </table>
          </td>
        </tr>
      </table>
        </div>
    </body>



