<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');

$config     = new Config();
$connection = new Database();
$controller = new Controller();
$users = new Users($connection);

if( $users->checkLogin() ){
    header('Location: ' . $config->host . "dashboard");
    exit();
}
?>

<?php
$notify_login = "";
$errors = array();

if (isset($_POST['login'])) {

    $email    = mysqli_real_escape_string( $connection->getConn(), $_POST['email'] );
    $password = mysqli_real_escape_string( $connection->getConn(), $_POST['password'] );

    $login_status = $users->verifyPassord( $email, $password );

    if($login_status == True){
        $time = 1;
        if(isset($_POST['remember'])){
            $remember    = mysqli_real_escape_string( $connection->getConn(), $_POST['remember'] );
            if($remember === 'on'){
                $time = 30;
            }
        }
        setcookie('email', base64_encode($email), time() + (86400 * $time), "/");
        setcookie('password', base64_encode($password), time() + (86400 * $time), "/");
        header('Location: ' . $config->host . "dashboard");
        exit();
    }else{
        $errors[] = "108";
    }

    if (sizeof($errors) > 0) {
        $code = $errors;
        $_SESSION["msg_login"] = $code;
        header('Location: ' . $config->host. "login");
        exit();
    }
}

if (isset($_SESSION["msg_login"])) {
    $notify_login = $config->makeNotifyText($_SESSION["msg_login"]);
    unset($_SESSION["msg_login"]);
}
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Login - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/login',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Login - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'login' ] );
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

                <h1>Welcome back</h1>
                <p>Log in to your Darklio account</p>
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

                <div class="input-wrap">
                    <div class="row">
                        <label>Password</label>
                        <a href="<?php echo $config->host; ?>forget" class="link">Forgot?</a>
                    </div>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember" name="remember" checked>
                    <label for="remember">Remember me for 30 days</label>
                </div>

                <button class="primary-btn" type="submit" name="login">
                    Log In
                    <?php echo $config->getIcon('RightArrow2'); ?>
                </button>

            </form>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>

