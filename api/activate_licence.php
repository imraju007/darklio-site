<?php
/* Required Files */
require_once( '../Config.php' );
require_once( '../Mailer/sendmail.php' );
require_once( '../includes/Database.inc.php' );
require_once( '../includes/Users.inc.php' );
require_once( '../includes/Licences.inc.php' );
require_once( '../includes/SubscriptionActivation.php' );

$config     = new Config();
$connection = new Database();
$mailer     = new SendEmail();
$users      = new Users( $connection );
$licences   = new Licences( $connection );
$subscription_activation   = new SubscriptionActivation( $connection );


$result = array();
$raw_post_data = file_get_contents('php://input');
$post_data = json_decode($raw_post_data, true);
if(isset($post_data["data"]) && isset($post_data["data"]["id"])){
    $transaction_id = mysqli_real_escape_string($connection->getConn(), $post_data["data"]["id"]);
    $price_id = mysqli_real_escape_string($connection->getConn(), $post_data["data"]["items"][0]['price']['id']);
    $product_info = $config->getPriceItem($price_id);
    $product_slug = $product_info['type'];
    $obj = $subscription_activation->paddleGetTransactionInfo($transaction_id);

    if(isset($obj["data"]) && isset($obj["data"]["id"])){
        $should_process_delivery = true;
        $email = $obj['data']['custom_data']['email'] ?? "";
        $name = $obj['data']['custom_data']['name'] ?? "";
        $ip = $obj['data']['custom_data']['ip'] ?? "";
        $secure = uniqid();
        $password = uniqid();


        if($subscription_activation->paddleShouldProcessOrder($transaction_id)){
            $user_exist = true;
            $user_info = $users->getUserByEmail($email);
            if($user_info == Null){
                $user_exist = false;
                $users->saveUser($email, $name, $password, $ip, $secure);
                $user_info = $users->getUserByEmail($email);
            }
            $licence_key = $licences->generateLicenseKey();


            $licences->saveLicence($user_info['id'], $transaction_id, $licence_key, $product_slug, $product_info['maxSites']);




            /* Send mail to notify Admin */
            $subject = "";
            if($user_exist){
                $template = "
                    Hello {{username}},
                    <br>
                    Thank you for choosing <b>{{company_name}}</b>.
                    <br><br>
                    Your <b>{{product_slug}}</b> plan license key has been successfully generated. You can find the details below:
                    <br>
                    <b>License Key:</b> {{licence_key}}<br>
                    <b>Plugin Download:</b> {{download_url}}
                    <br><br>
                    
                    You can manage your license, downloads, and account details from your dashboard:
                    <br>
                    {{dashboard_link}}
                    <br><br>
                    If you have any questions or need assistance, our support team will be happy to help.
                    <br><br>
                    Best regards,<br>
                    <b>The {{company_name}} Team</b>
                ";

                $emailBody = str_replace(
                    ['{{username}}','{{company_name}}', '{{dashboard_link}}', '{{licence_key}}','{{product_slug}}','{{download_url}}'],
                    [$name, 'Darklio', "{$config->host}dashboard", $licence_key, $product_slug, $config->download_plugin_link],
                    $template
                );
                $subject = "Your {$product_slug} License Key & Download Access";
            }else{
                $template = "
                    Hello {{username}},
                    <br>
                    Welcome to <b>{{company_name}}</b>, and thank you for getting started with us.
                    <br><br>
                    Your account has been successfully created, and your <b>{{product_slug}} plan license key</b> is ready. Below are your details:
                    
                    <br>
                    
                    <b>License Key:</b> {{licence_key}} <br>
                    <b>Plugin Download:</b> <a href='{{download_url}}'>{{download_url}}</a>
                    
                    <br><br>
                    
                    <b>Your Login Credentials</b><br>
                    Email: {{email}}<br>
                    Password: {{password}}
                    
                    <br><br>
                    
                    You can access your dashboard here to manage your account and licenses:
                    <br>
                    <a href='{{dashboard_link}}'>{{dashboard_link}}</a>
                    
                    <br><br>
                    
                    For security reasons, we recommend changing your password after your first login.
                    <br>
                    If you need any assistance, feel free to reach out to our support team at any time.
                    
                    <br><br>
                    
                    Best regards,<br> 
                    <b>The {{company_name}} Team</b>
                ";

                $emailBody = str_replace(
                    ['{{username}}','{{company_name}}', '{{dashboard_link}}', '{{email}}', '{{password}}','{{licence_key}}','{{product_slug}}', '{{download_url}}'],
                    [$name, 'Darklio', "{$config->host}dashboard", $email, $user_info['password'], $licence_key, $product_slug, $config->download_plugin_link],
                    $template
                );
                $subject = "Welcome to Darklio - Your License & Account Details";
            }

            $mailer->send($email, $name, $subject, $emailBody);


            // Add the transaction record
            $subscription_activation->completeProcessingOrder($transaction_id);
        }

        $result = array("status" => 'true');

    }else{
        $result = array("status" => 'false', "msg" => "Paddle returned nothing");
    }
}else{
    $result = array("status" => 'false');
}


echo json_encode($result,  JSON_UNESCAPED_UNICODE);