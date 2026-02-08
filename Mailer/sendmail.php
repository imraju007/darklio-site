<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require('Exception.php');
require('PHPMailer.php');
require('SMTP.php');


class SendEmail{
	var $toemail = "";
	var $toname = "";
	var $subject = "";
	var $body = "";
	var $image = "";
	
	function __construct() {
	}

	function setAttachment($image)
	{	
		$this->image = $image;
	}
	

	function send($toemail, $toname, $subject, $body)
	{
        $this->toemail = $toemail;
        $this->toname = $toname;
        $this->subject = $subject;
        $this->body = $body;

        $mail = new PHPMailer();
        $mail->IsSMTP(); // telling the class to use SMTP
        $mail->SMTPAuth = true; // enable SMTP authentication
        $mail->SMTPSecure = "ssl"; // sets the prefix to the servier
        $mail->Host = "smtpdm-ap-southeast-1.aliyun.com"; // sets GMAIL as the SMTP server
        $mail->Port = 465; // set the SMTP port for the GMAIL server
        $mail->Username = "no-reply@mailer.darklio.com"; // GMAIL username
        $mail->Password = "qjhJKHghjdsnf54sdf"; // GMAIL password


        // Typical mail data
        $mail->AddAddress($this->toemail, $this->toname);
        $mail->SetFrom("no-reply@mailer.darklio.com", "Darklio");
        $mail->Subject = $this->subject;
        $mail->IsHTML(true);
        $mail->Body = $this->body;
        $mail->ClearReplyTos();
        $mail->addReplyTo("support@darklio.com", "Darklio");
		
		if(strlen($this->image)>2)
		{
			$mail->addAttachment($this->image);
		}

		try{
			$mail->Send();
			return true;
		} catch(Exception $e){
			return false;
		}
	}
}

?>