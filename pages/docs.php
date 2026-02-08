<?php

echo "hello";
return;

session_start();
/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
?>

<?php


/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Docs - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/docs',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Docs - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => 'docs', 'isLoggedIn' => $users->checkLogin() ] );

?>


<div class="docs-section">

    <div class="docs-container">

        <div class="docs-header">
            <span class="docs-badge">Documentation</span>
            <h1>How to use Darklio</h1>
            <p>Everything you need to know to get started and master dark mode</p>
        </div>

        <div class="docs-grid">

            <div class="docs-card yellow">
                <div class="docs-icon"><?php echo $config->getIcon('Zap'); ?></div>
                <h3>Getting Started</h3>
                <p>Install and activate Darklio in minutes</p>
            </div>

            <div class="docs-card purple">
                <div class="docs-icon"><?php echo $config->getIcon('Settings'); ?></div>
                <h3>Configuration</h3>
                <p>Learn how to customize your dark mode settings</p>
            </div>

            <div class="docs-card blue">
                <div class="docs-icon"><?php echo $config->getIcon('Palette'); ?></div>
                <h3>Theming Guide</h3>
                <p>Create custom color schemes for your brand</p>
            </div>

            <div class="docs-card green">
                <div class="docs-icon"><?php echo $config->getIcon('Code'); ?></div>
                <h3>Developer API</h3>
                <p>Advanced customization with hooks and filters</p>
            </div>

        </div>

        <div class="docs-quickstart">
            <h3>Quick Start</h3>

            <div class="docs-step">
                <span>1. Install via WordPress</span>
                <pre>Plugins → Add New → Search "Darklio" → Install → Activate</pre>
            </div>

            <div class="docs-step">
                <span>2. Or upload manually</span>
                <pre>wp-content/plugins/darklio/</pre>
            </div>

            <div class="docs-step">
                <span>3. Configure settings</span>
                <pre>Dashboard → Darklio → Enable Dark Mode</pre>
            </div>
        </div>

    </div>

</div>




<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
