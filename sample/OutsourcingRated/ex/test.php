<?php
//Import PHPMailer classes into the global namespace
//These must be at the top of your script, not inside a function
require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

if(isset($_POST['submit_bookcall'])){
    if(isset($_POST['first_name1']) && isset($_POST['last_name1'])  && isset($_POST['email1'])  && isset($_POST['phone1'])){
        $fullname=$_POST['first_name1']." ".$_POST['last_name1'];
        $message="<b>Appointment :</b> Book a Call<br><b>Requestor Name :</b> ".$fullname."<br><b>Email :</b> ".$_POST['email1']."<br><b>Phone :</b> ".$_POST['phone1']."<br><b>Date Submitted :</b> ".date("m/d/Y")."<br><br><b>Message :</b> Your request will take atleast 2-7 working days to be processed. Just open your lines for your schedule.";

        try {
            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
            //$mail->isSMTP();
            $mail->Host = 'smtpout.secureserver.net';
            $mail->SMTPAuth = false;
            $mail->SMTPAutoTLS = false;
            $mail->Port = 465;
        
            //Recipients
            $mail->setFrom('info@outsourcingrated.com', 'Oursourcing Rated');
            $mail->addAddress($_POST['email1'], $fullname);    
            $mail->addCC('info@outsourcingrated.com');   
        
            //Attachments
            //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
        
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Outsourcing Rated Notification';
            $mail->Body    = $message;
            $mail->AltBody = 'This is a message from outsourcingrated.com to mail clients';
        
            $mail->send();
        } catch (Exception $e) {
    
        }
    }
   
}

if(isset($_POST['submit_qoutes'])){
    if(isset($_POST['staff1']) && isset($_POST['staff2'])  && isset($_POST['bus_in'])  && isset($_POST['out1']) && isset($_POST['out2']) && isset($_POST['out3']) && isset($_POST['first_name']) && isset($_POST['last_name']) && isset($_POST['email']) && isset($_POST['phone'])){
        $fullname=$_POST['first_name']." ".$_POST['last_name'];

        $message="<b>Appointment :</b> Free Qoutes<br>
        <b>How many staff needed to outsource? :</b> ".$_POST['staff1']."<br>
        <b>How big is your company? :</b> ".$_POST['staff2']."<br>
        <b>What sector is your business in? :</b> ".$_POST['bus_in']."<br>
        <b>What roles are you looking to outsource? :</b> ".$_POST['out1']."<br>
        <b>What`s one question you want to be answered? :</b> ".$_POST['out2']."<br>
        <b>Anything else you`d like to discuss? :</b> ".$_POST['out3']."<br><br>
        <b>Requestor Name :</b> ".$fullname."<br>
        <b>Email :</b> ".$_POST['email']."<br>
        <b>Phone :</b> ".$_POST['phone']."<br>
        <b>Date Submitted :</b> ".date("m/d/Y")."<br><br>
        <b>Message :</b> Your request will take atleast 2-7 working days to be processed. Just open your lines for your schedule.";

        try {
            //Server settings
            //$mail->SMTPDebug = SMTP::DEBUG_SERVER;
            //$mail->isSMTP();
            $mail->Host = 'smtpout.secureserver.net';
            $mail->SMTPAuth = false;
            $mail->SMTPAutoTLS = false;
            $mail->Port = 465;
        
            //Recipients
            $mail->setFrom('info@outsourcingrated.com', 'Oursourcing Rated');
            $mail->addAddress($_POST['email'], $fullname);    
            $mail->addCC('info@outsourcingrated.com');   
        
            //Attachments
            //$mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
            //$mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name
        
            //Content
            $mail->isHTML(true);                                  //Set email format to HTML
            $mail->Subject = 'Outsourcing Rated Notification';
            $mail->Body    = $message;
            $mail->AltBody = 'This is a message from outsourcingrated.com to mail clients';
        
            $mail->send();
        } catch (Exception $e) {
    
        }
    }
   
}

?>
<script>
    window.location.replace("https://jamddev.works/OR/index.php?notification");
    //window.location.replace("http://192.168.100.9/adver1/web/");
</script>
