<?php
session_start();
/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../Mailer/sendmail.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
$mailer = new SendEmail();
?>

<?php
$notify_login = "";
$errors = array();

if (isset($_POST['submit']) && !empty($_POST['name']) && !empty($_POST['email']) && !empty($_POST['subject']) && !empty($_POST['message'])) {
    $name = mysqli_real_escape_string( $connection->getConn(), $_POST['name'] );
    $email = mysqli_real_escape_string( $connection->getConn(), $_POST['email'] );
    $subject = mysqli_real_escape_string( $connection->getConn(), $_POST['subject'] );
    $message = mysqli_real_escape_string( $connection->getConn(), $_POST['message'] );

    $template = "
                Hello <i><strong>{{company_name}}</strong></i> Team,
                <br>
                I am {{username}}.
                <br><br>
                My query is:
                <br><br>
                {{message}}
                <br><br>
                Replay me on: <a href='mailto:{{replay_link}}'>{{replay_link}}</a>
            ";

    $emailBody = str_replace(
        ['{{username}}','{{company_name}}', '{{message}}', '{{replay_link}}'],
        [$name, 'Darklio', nl2br($message), $email],
        $template
    );
    if($mailer->send($config->support_email, $name, $subject, $emailBody)){
        $errors[] = "114";
    }else{
        $errors[] = "101";
    }


    if (sizeof($errors) > 0) {
        $code = $errors;
        $_SESSION["msg_contact"] = $code;
        header('Location: ' . $config->host. "contact-us");
        exit();
    }
}

if (isset($_SESSION["msg_contact"])) {
    $notify_login = $config->makeNotifyText($_SESSION["msg_contact"]);
    unset($_SESSION["msg_contact"]);
}
?>


<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Contact Us - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/contact-us',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Contact Us - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<?php
$versions = [
    [
        "version"  => "2.5.0",
        "date"     => "December 2024",
        "tag"      => "Latest",
        "tagClass"      => "latest",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Advanced color picker with HSL support" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Floating toggle widget with 12 position options" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "50% faster dark mode switching with optimized CSS" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced compatibility with Gutenberg blocks" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed flash on page load in Safari" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Resolved conflict with popular SEO plugins" ],
        ],
    ],
    [
        "version" => "2.4.2",
        "date"    => "November 2024",
        "items"   => [
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Improved WooCommerce checkout page styling" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better RTL language support" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed toggle button positioning on mobile" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Corrected color inversion for custom logos" ],
        ],
    ],
    [
        "version"  => "2.4.0",
        "date"     => "October 2024",
        "tag"      => "Major Update",
        "tagClass"      => "major",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Custom CSS editor for Pro users" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "White label option for agencies" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Export/import settings functionality" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Redesigned admin interface with modern UI" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Added 8 new preset color themes" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed compatibility with WordPress 6.4" ],
        ],
    ],
    [
        "version" => "2.3.5",
        "date"    => "September 2024",
        "items"   => [
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Performance optimizations - reduced bundle size by 30%" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better caching plugin compatibility" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed issue with sticky headers" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Resolved color contrast on buttons" ],
        ],
    ],
    [
        "version" => "2.3.0",
        "date"    => "August 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Auto-detection of system dark mode preference" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Schedule dark mode by time of day" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced Elementor widget support" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed image brightness adjustment" ],
        ],
    ],
    [
        "version" => "2.2.0",
        "date"    => "July 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Developer API with WordPress hooks" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Live preview in customizer" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Improved mobile responsiveness" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Better color contrast algorithms" ],
        ],
    ],
    [
        "version" => "2.1.0",
        "date"    => "June 2024",
        "items"   => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Multi-site network support" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Enhanced security measures" ],
            [ "type" => "fix", "icon" => $config->getIcon("Bug"), "text" => "Fixed menu dropdown styling" ],
        ],
    ],
    [
        "version"  => "2.0.0",
        "date"     => "May 2024",
        "tag"      => "Major Release",
        "tagColor" => "from-cyan-500 to-blue-500",
        "items"    => [
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Complete UI redesign" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Advanced customization options" ],
            [ "type" => "new", "icon" => $config->getIcon("Sparkle"), "text" => "Pro version launch" ],
            [ "type" => "improvement", "icon" => $config->getIcon("Zap"), "text" => "Rewritten core for better performance" ],
        ],
    ],
];
$typeConfig = [
    "new" => [
        "label" => "New",
        "class" => "new"
    ],
    "improvement" => [
        "label" => "Improved",
        "class" => "improved"
    ],
    "fix" => [
        "label" => "Fixed",
        "class" => "fixed"
    ],
];
?>

<div class="contact-section">
    <div class="contact-container">

        <!-- Header -->
        <div class="contact-header">
            <div class="badge">Contact Us</div>
            <h1>Get in Touch</h1>
            <p>Have a question or need help? Our team is here to assist you.</p>
        </div>

        <!-- Main Grid -->
        <div class="contact-grid">

            <!-- Left Panel -->
            <div>

                <!-- Email -->
                <div class="contact-card info-card">
                    <div class="icon-box icon-purple">
                        <?= $config->getIcon("Mail"); ?>
                    </div>
                    <h3>Email Us</h3>
                    <p>We typically respond within 24 hours</p>
                    <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a>
                </div>

                <!-- Chat -->
<!--                <div class="contact-card info-card">-->
<!--                    <div class="icon-box icon-pink">-->
<!--                        --><?php //= $config->getIcon("MessageSquare"); ?>
<!--                    </div>-->
<!--                    <h3>Live Chat</h3>-->
<!--                    <p>Chat with our support team</p>-->
<!--                    <button>Start Chat →</button>-->
<!--                </div>-->

                <!-- Help -->
                <div class="contact-card help">
                    <h3>Quick Help</h3>
                    <p>Check our documentation for instant answers</p>
                    <a href="<?= $config->host ?>docs" class="disabled">View Docs</a>
                </div>

            </div>

            <!-- Form -->
            <div style="grid-column: span 2 / span 2;">
                <div class="contact-card form-card">

                    <form class="contact-form" method="post" action="">
                        <?php echo $notify_login; ?>
                        <div class="form-grid">

                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" required>
                            </div>

                        </div>

                        <div class="form-group">
                            <label>Subject</label>
                            <input type="text" name="subject" required>
                        </div>

                        <div class="form-group">
                            <label>Message</label>
                            <textarea rows="6" name="message" required></textarea>
                        </div>

                        <button type="submit" name="submit" class="submit-btn">
                            Send Message <?= $config->getIcon("Send"); ?>
                        </button>

                    </form>

                </div>
            </div>

        </div>

    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
