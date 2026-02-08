<?php
/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Token.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
$token = new Token($connection);
?>

<?php
$expired = false;
$errors = array();
if (isset($_REQUEST['token'])) {
    $token_var    = mysqli_real_escape_string( $connection->getConn(), $_REQUEST['token'] );
    if(empty($token_var) || $token->validateToken($token_var) == False){
        $expired = true;
    }
}else{
    header('Location: ' . $config->host);
    exit();
}
?>



<?php
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Registration",
    'styles'         => [ 'style', 'components/nav', 'pages/registration',  'components/footer' ]
] );
$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '' ] );
$notify_confirm="";
?>

<div class="registration-page">

    <!-- Background blobs -->
    <div class="bg-blobs">
        <div class="blob purple"></div>
        <div class="blob orange"></div>
    </div>

    <!-- Card -->
    <div class="registration-wrapper">
        <div class="registration-card">
            <?php if($expired){ ?>
                <p style="font-size: 20px;"><strong style="font-size: 34px; color: rgba(249,115,22,0.5);">Error! </strong><br><br> The link you used to create your Account has been expired. Please contact to Support Team.</p>
            <?php } else { ?>

            <!-- Header -->
            <div class="registration-header">
                <div class="registration-logo">
                    <img src="<?php echo $config->host; ?>styles/img/logo.svg" alt="Logo">
                </div>

                <h1>Get started</h1>
                <p>Create your Darklio account</p>
            </div>
            <?php echo $notify_confirm; ?>

            <!-- Form -->
            <form class="registration-form" action="" method="POST">
                <div class="input-wrap">
                    <label>Full Name</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
                        <input type="text" name="name" placeholder="John Doe" required>
                    </div>
                </div>

                <div class="input-wrap">
                    <label>Email</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="20" height="16" x="2" y="4" rx="2"></rect><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path></svg>
                        <input type="email" name="email" placeholder="you@example.com" required>
                    </div>
                </div>

                <div class="input-wrap">
                    <label>Password</label>
                    <div style="position: relative">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class=""><rect width="18" height="11" x="3" y="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>
                    <p>Must be at least 8 characters</p>
                </div>

                <div class="remember">
                    <input type="checkbox" id="remember" name="remember" checked>
                    <label for="remember">I agree to the <a href="">Terms of Service</a> and <a href="">Privacy Policy</a></label>
                </div>

                <button class="primary-btn" type="submit" name="register">
                    Create Account
                    <?php echo $config->getIcon('RightArrow2'); ?>
                </button>

                <!-- Divider -->
                <div class="divider">
                    <span>or</span>
                </div>

                <div class="signup">
                    Already have an account?
                    <a href="#">Log in</a>
                </div>

            </form>
            <?php } ?>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
