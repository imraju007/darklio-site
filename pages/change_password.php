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

if( !$users->checkLogin() ){
    header('Location: ' . $config->host);
    exit();
}

$user_info = $users->getUserInfo();
?>

<?php
$notify_confirm = "";
$errors = [];

if (isset($_POST['confirm'])) {

    $old_password_val = mysqli_real_escape_string( $connection->getConn(), $_POST['old_password'] );
    $new_password_val   = mysqli_real_escape_string( $connection->getConn(), $_POST['new_password'] );


    if($old_password_val === $new_password_val){
        $errors[] = "113";
    }else{
        $users->updatePassword($user_info['email'], $new_password_val);
        setcookie('email', base64_encode($user_info['email']), time() + (86400 * 30), "/");
        setcookie('password', base64_encode($new_password_val), time() + (86400 * 30), "/");
        header('Location: ' . $config->host . "dashboard");
        exit();
    }

    if (sizeof($errors) > 0) {
        $code = $errors;
        $_SESSION["msg_confirm"] = $code;
        header('Location: ' . $config->host. "change_password");
        exit();
    }
}
?>

<?php
if (isset($_SESSION["msg_confirm"])) {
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

                <!-- Header -->
                <div class="login-header">
                    <div class="login-logo">
                        <img src="<?= $config->host; ?>styles/img/logo.svg" alt="Logo">
                    </div>

                    <h1>Change Password</h1>
                </div>
                <?= $notify_confirm; ?>

                <!-- Form -->
                <form class="login-form" action="" method="POST">


                    <div class="input-wrap">
                        <label>Old Password</label>
                        <div style="position: relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <input type="password" name="old_password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <div class="input-wrap">
                        <label>New Password</label>
                        <div style="position: relative">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                            <input type="password" name="new_password" placeholder="••••••••" required>
                        </div>
                    </div>

                    <button class="primary-btn" type="submit" name="confirm">
                        Change
                        <?php echo $config->getIcon('RightArrow2'); ?>
                    </button>

                </form>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
