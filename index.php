<?php
session_start();
/* Required Files */
require_once( './Config.php' );
require_once( './models/Controller.php' );
require_once('./includes/Database.inc.php');
require_once('./includes/Users.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
?>

<?php
/* Display Header */
$controller->display_header(
    [
        'host'           => $config->host,
        'seo_head_title' => "Darklio",
        'styles'         => [ 'style', 'components/nav', 'components/hero', 'components/features', 'components/demo', 'components/compatibility', 'components/pricing', 'components/testimonials', 'components/faq', 'components/footer' ],
        'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Darklio', 'home')
    ]
);
$controller->render_view( "views/components/nav.php", [
    "host" => $config->host,
    'selected' => 'home',
    'isLoggedIn' => $users->checkLogin()
] );

$controller->render_view( "views/components/hero.php", ["host" => $config->host] );
$controller->render_view( "views/components/features.php", ["host" => $config->host, 'icons' => $config->getAllIcons()] );
$controller->render_view( "views/components/demo.php", ["host" => $config->host] );
$controller->render_view( "views/components/compatibility.php", ["host" => $config->host, "compatibility_list" => $config->compatibility_list] );
$controller->render_view( "views/components/pricing.php", [ "host" => $config->host, "pricing_list" => $config->pricing_list ] );
$controller->render_view( "views/components/testimonials.php", [ "host" => $config->host, "testimonials_list" => $config->testimonials_list ] );
$controller->render_view( "views/components/faq.php", [ "host" => $config->host, "faq_list" => $config->faq_list ] );


$controller->render_view( "views/footer.view.php", [ "host" => $config->host ] );
?>