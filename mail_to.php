<?php
//set timezone 
date_default_timezone_set('Asia/Kolkata');
include('mail/mail.php');
$mail = new Mail();
$mail->IsSMTP(); // enable SMTP
$mail->SMTPDebug = 0;
$mail->SMTPAuth = true; // authentication enabled
$mail->SMTPSecure = 'ssl';          // secure transfer enabled REQUIRED for Gmail ssl; (or) tls; (!)
$mail->Host = "smtp.zoho.in";     //"smtp.zoho.in";  (or) "smtp.gmail.com"; (!)
$mail->Port = 465;                  //465; (or) 587;  (!)
$mail->IsHTML(true);
$mail->Username = "admin@futuremaxengg.com"; // login / from mail id zoho (or) gmail (!)
$mail->Password = "Test@123###";       // Password (or) App password    (!)//codina@123//codinametaltestmail@gmail.com

if (isset($_POST["submit"])) {
	
	$date = date('d/M/Y'); // required
    $time = date("h:i A", time()); // required	
 	$name = $_POST['name']; // required
    $email = $_POST['email']; // required
    $phone = $_POST['phone']; 
    $message = $_POST['message']; // required
		// required
   $htmlContent = "
<html>
<head>
<title>ENQUIRY FORM</title>
</head>
<body>
<p>ENQUIRY FORM</p>
<table>
    <tr>
        <td>Name</td>
        <td>:</td>
        <td>$name</td>
    </tr>
	<tr>
        <td>Phone</td>
        <td>:</td>
        <td>$phone</td>
    </tr>
    <tr>
        <td>Email</td>
        <td>:</td>
        <td>$email</td>
    </tr>
	
	 <tr>
        <td>Message</td>
        <td>:</td>
        <td>$message</td>
    </tr>

  
</table>
</body>
</html>
";

/*$mail->AddAddress("yogeshselva6964@gmail.com");*/
$mail->AddAddress("admin@futuremaxengg.com"); // To address (!)


$mail->From="admin@futuremaxengg.com";   //From Mail address (!)
$mail->Subject = "ENQUIRY FORM";
$mail->WordWrap = 50;
$mail->Body = "$htmlContent";

	if(!$mail->Send())
{
    echo "Mailer Error: " . $mail->ErrorInfo;
}
	else
	{
   echo '<script> alert("mail sent successfully");window.location.href="https://futuremaxengg.com/";</script>';
	}
}

	       ?>
