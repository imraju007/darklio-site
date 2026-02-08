<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Licences.inc.php');
require_once('../Mailer/sendmail.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
$licences = new Licences($connection);
$mailer = new SendEmail();

function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Can contain multiple IPs — take the first one
        return explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } elseif (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
        // Cloudflare
        return $_SERVER['HTTP_CF_CONNECTING_IP'];
    } else {
        return $_SERVER['REMOTE_ADDR'];
    }
}
?>

<?php
$notify_msg = "";
$errors = array();
if (isset($_REQUEST['type'])) {
    $type    = mysqli_real_escape_string( $connection->getConn(), $_REQUEST['type'] );
    if(empty($type)) {
        header('Location: ' . $config->host);
        exit();
    }
}else{
    header('Location: ' . $config->host);
    exit();
}
?>

<?php
if (isset($_POST['register'])) {
    $name    = mysqli_real_escape_string( $connection->getConn(), $_POST['name'] );
    $email    = mysqli_real_escape_string( $connection->getConn(), $_POST['email'] );
    $password = mysqli_real_escape_string( $connection->getConn(), $_POST['password'] );
    $type = mysqli_real_escape_string( $connection->getConn(), $_GET['type'] );


    /* ======  Password ======= */
    if(!$users->checkPasswordPattern($password)){
        $errors[] = "116";
    }
    /* ======  Name ======= */
    if(!$users->checkNamePattern($name)){
        $errors[] = "117";
    }
    /* ======  Email ======= */
    if($users->getUserByEmail($email) != Null){
        $errors[] = "102";
    }
    if(!$users->checkEmailPattern($email)){
        $errors[] = "118";
    }


    if (sizeof($errors) == 0) {
        $secure = uniqid();

        $result = $users->saveUser($email, $name, $password,  get_client_ip(), $secure);
        if ($result != false) {


            $template = "
                Hello {{username}},
                <br>
                Thank you for creating an account with us!
                <br><br>
                Please visit your account by clicking the link below:
                <br>
                {{dashboard_link}}
                <br><br>
                <br>
                If you need any assistance, feel free to contact our support team.
                <br><br><br>
                Thanks,<br>
                <i><strong>{{company_name}}</strong></i> Team
            ";

            $emailBody = str_replace(
                ['{{username}}','{{company_name}}', '{{dashboard_link}}'],
                [$name, 'Darklio', "{$config->host}dashboard"],
                $template
            );

            $data['host'] = $config->host;
            $data['default_email'] = $config->default_email;
            $mailer->send($email, $name, "Welcome to Darklio.", $emailBody);

            $user_id = $users->getUserByEmail($email)['id'];
            $order_id = $secure;
            $licence_key = $secure;
            $plan = $type;
            if($type === "standard"){
                $max_site = 2;
            }
            if($type === "premium"){
                $max_site = 10;
            }
            if($type === "enterprise"){
                $max_site = 100;
            }
            $licences->saveLicence($user_id, $order_id, $licence_key, $plan, $max_site);


            /* Auto login the user */
            setcookie('email', base64_encode($email), time() + (86400 * 30), "/");
            setcookie('password', base64_encode($password), time() + (86400 * 30), "/");
            header('Location: ' . $config->host.'/dashboard');
            exit();

        }
    }else{
        $code = $errors;
        $_SESSION["msg_registration"] = $code;
        header('Location: ' . $config->host. "registration?type=" . $type);
        exit();
    }

}

if (isset($_SESSION["msg_registration"])) {
    $notify_msg = $config->makeNotifyText($_SESSION["msg_registration"]);
    unset($_SESSION["msg_registration"]);
}

?>

<?php
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Registration - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/registration',  'components/footer' ]
] );
$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '' ] );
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

            <!-- Header -->
            <div class="registration-header">
                <div class="registration-logo">
                    <img src="<?= $config->host; ?>styles/img/logo.svg" alt="Logo">
                </div>

                <h1>Get started</h1>
                <p>Create your Darklio account</p>
            </div>
            <?= $notify_msg; ?>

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
                    <?= $config->getIcon('RightArrow2'); ?>
                </button>

                <!-- Divider -->
                <div class="divider">
                    <span>or</span>
                </div>

                <div class="signup">
                    Already have an account?
                    <a href="<?= $config->host ?>login">Log in</a>
                </div>

            </form>

        </div>
    </div>
</div>

<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
