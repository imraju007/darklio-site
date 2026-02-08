<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Token.inc.php');

$config     = new Config();
$connection = new Database();
$controller = new Controller();
$users = new Users($connection);
$token = new Token($connection);
?>

<?php
$expired = false;
$errors = array();
if (isset($_REQUEST['token'])) {
    $token_var    = mysqli_real_escape_string( $connection->getConn(), $_REQUEST['token'] );
    if(empty($token_var) || !$token->validateToken( $token_var ) ){
        $expired = true;
    }
}else{
    header('Location: ' . $config->host);
    exit();
}
?>

<?php
$notify_confirm = "";
$errors = [];

if (isset($_POST['confirm'])) {

    $password_val = mysqli_real_escape_string( $connection->getConn(), $_POST['password'] );
    $confirm_password_val   = mysqli_real_escape_string( $connection->getConn(), $_POST['confirm_password'] );


    if($password_val !== $confirm_password_val){
        $errors[] = "111";
    }else{
        $users->updatePassword($token->getEmailByToken($token_var), $password_val);
        $token->deleteExistingToken($token_var);
        $errors[] = "112";
    }

    if (sizeof($errors) > 0) {
        $code = $errors;
        $_SESSION["msg_confirm"] = $code;
        header('Location: ' . $config->host. "reset/$token_var");
        exit();
    }
}
?>

<?php
$isMessage = false;
if (isset($_SESSION["msg_confirm"])) {
    $isMessage = true;
    $notify_confirm = $config->makeNotifyText($_SESSION["msg_confirm"]);
    unset($_SESSION["msg_confirm"]);
}
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/login',  'components/footer' ]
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

            <?php if($expired && !$isMessage){ ?>
                <p style="font-size: 20px;"><strong style="font-size: 34px; color: rgba(249,115,22,0.5);">Expired! </strong><br><br> The link you used to reset your Account Password has been expired or used already.</p>
            <?php } elseif ($isMessage){?>
                <p style="font-size: 20px;"><strong style="font-size: 34px; color: rgba(40,167,69,0.37);">Success </strong><br><br>Your password successfully updated.<br>Go to Log in Page.</p>
            <?php } else { ?>

            <!-- Header -->
            <div class="login-header">
                <div class="login-logo">
                    <img src="<?php echo $config->host; ?>styles/img/logo.svg" alt="Logo">
                </div>

                <h1>Reset Password</h1>
            </div>
            <?php echo $notify_confirm; ?>

            <!-- Form -->
            <form class="login-form" action="" method="POST">


                <div class="input-wrap">
                    <label>New Password</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="input-wrap">
                    <label>Confirm Password</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" name="confirm_password" placeholder="••••••••" required>
                    </div>
                </div>

                <button class="primary-btn" type="submit" name="confirm">
                    Update
                    <?php echo $config->getIcon('RightArrow2'); ?>
                </button>

            </form>
            <?php } ?>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
