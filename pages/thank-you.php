<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once( '../includes/Database.inc.php' );
require_once( '../includes/Users.inc.php' );

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Thank You - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/thank-you',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Thank You - Darklio', '')
] );


$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<div class="thank-you-page">
    <div class="thank-you-container">
        <div class="thank-you-content">
            <h1 class="gradient-text">Thank you for your purchase!</h1>
            <p>Once your payment is approved, you will get the license code and plugin download link via email.</p>
            <p>Feel free to let us know in case of any issue on using Darklio.</p>
            <div class="actions">
                <a href="<?= $config->host; ?>contact-us" class="thank-you-btn secondary">Contact Us</a>
                <a href="<?= $config->host; ?>login" class="thank-you-btn primary">Login <?= $config->getIcon("RightArrow2"); ?></a>
            </div>

        </div>
    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>

