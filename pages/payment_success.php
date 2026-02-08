<?php
/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once( '../Mailer/sendmail.php' );
require_once( '../includes/Token.inc.php' );
require_once('../includes/Database.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$mailer = new SendEmail();
$token = new Token($connection);


$token_var = bin2hex(random_bytes(32));
$expiry = date("Y-m-d H:i:s", strtotime("+60 minutes"));

$data['host'] = $config->host;
$data['default_email'] = $config->default_email;

$template = "
    Hi Dear,
    <br>
    Welcome to <i><strong>{{company_name}}</strong></i>.
    <br><br>
    You can create your account using the link below:
    <br>
    {{create_link}}
    <br><br>
    If you did not create this account, please ignore this email.
    <br><br><br>
    Thanks,<br>
    The <i><strong>{{company_name}}</strong></i> Team.
    ";

$emailBody = str_replace(
    ['{{company_name}}', '{{create_link}}'],
    ['Darklio', "{$config->host}registration?token={$token_var}"],
    $template
);
if($mailer->send('dsrmahmud@gmail.com', "Israfil Mahmud", "Create Your Account on Darklio", $emailBody)){
    $token->insertToken(" ", $token_var, $expiry);

    echo "success";
}else{
    echo "failed";
}

