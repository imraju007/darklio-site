<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Token.inc.php');
require_once('../Mailer/sendmail.php');

$config     = new Config();
$connection = new Database();
$controller = new Controller();
$users = new Users($connection);
$token_controller = new Token($connection);
$mailer = new SendEmail();
?>

<?php
$notify_login = "";
$errors = array();

if (isset($_POST['forget'])) {

    $email    = mysqli_real_escape_string( $connection->getConn(), $_POST['email'] );
    if(!empty($email)){
        $user_info = $users->getUserByEmail($email);

        if($user_info !== Null){

            $name = "";
            $token_var = bin2hex(random_bytes(32));
            $expiry = date("Y-m-d H:i:s", strtotime("+10 minutes"));

            $template = "
                Hello {{username}},
                <br>
                We received a request to reset your password.
                <br><br>
                To reset your password, please click the link below (or copy and paste it into your browser):
                <br>
                {{reset_link}}
                <br><br>
                This link will expire in 10 minutes for security reasons.
                <br>
                If you did not request a password reset, please ignore this email. Your account will remain secure.
                <br>
                If you need help, contact our support team.
                <br><br><br>
                Thanks,<br>
                <i><strong>{{company_name}}</strong></i> Team
            ";

            $emailBody = str_replace(
                ['{{username}}','{{company_name}}', '{{reset_link}}'],
                [$user_info['name'], 'Darklio', "{$config->host}reset/{$token_var}"],
                $template
            );

            $data['host'] = $config->host;
            $data['default_email'] = $config->default_email;
            $mailer->send($email, $user_info['name'], "Password Reset Request", $emailBody);
            $token_controller->deleteExistingTokenByEmail($email);
            $token_controller->insertToken($email, $token_var, $expiry);
            $errors[] = "110";
        }else{
            $errors[] = "108";
        }
    }else{
        $errors[] = "101";
    }

    if (sizeof($errors) > 0) {
        $code = $errors;
        $_SESSION["msg_forgot"] = $code;
        header('Location: ' . $config->host. "forget");
        exit();
    }
}

if (isset($_SESSION["msg_forgot"])) {
    $notify_login = $config->makeNotifyText($_SESSION["msg_forgot"]);
    unset($_SESSION["msg_forgot"]);
}
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Forget - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/login',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Forget - Darklio', '')
] );


$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '' ] );
?>

<div class="login-page">

    <!-- Background blobs -->
    <div class="bg-blobs">
        <div class="blob purple"></div>
        <div class="blob orange"></div>
    </div>

    <!-- Card -->
    <div class="login-wrapper">
        <div class="login-card">

            <!-- Header -->
            <div class="login-header">
                <div class="login-logo">
                    <img src="<?php echo $config->host; ?>styles/img/logo.svg" alt="Logo">
                </div>

                <h1>Password Recovery</h1>
<!--                <p>Log in to your Darklio account</p>-->
            </div>
            <?php echo $notify_login; ?>

            <!-- Form -->
            <form class="login-form" action="" method="POST">


                <div class="input-wrap">
                    <label>Email</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                        <input type="email" name="email" placeholder="you@example.com" required>
                    </div>
                </div>

                <button class="primary-btn" type="submit" name="forget">
                    Recover
                    <?php echo $config->getIcon('RightArrow2'); ?>
                </button>

            </form>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>

