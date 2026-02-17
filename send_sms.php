<?php

$phone   = $_POST['phone'];
$gauge   = $_POST['gauge'];
$caldate = $_POST['caldate'];

$message = "Dear Sir, Your Clamprite Gage No. $gauge is due for calibration on $caldate, Kindly calibrate it before expiry date. Call on 9538456478 for more details. Clamprite by PTPCNC.";

$encodedMsg = urlencode($message);

$url = "https://bizsms.myconnectlounge.in/fe/api/v1/multiSend?username=ptpcnc.trans&apiKey=kfs7jo76b8HlU2RvCu5cTnmhPTwt3O32&unicode=false&from=PTPCNC&to=$phone&text=$encodedMsg&dltContentId=1107173139988964549";

$response = file_get_contents($url);

if($response){
    echo "Message sent successfully";
} else {
    echo "Message sending failed";
}

?>
