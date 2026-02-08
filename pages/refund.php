<?php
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
    'seo_head_title' => "Refund Policy - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/refund',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Refund Policy - Darklio', '')
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<div class="refund">
    <div class="refund-container">

        <!-- Header -->
        <header class="refund-header">

            <span class="badge orange">Refund Policy</span>

            <h1>
                Refund <span>Policy</span>
            </h1>

            <p class="updated">Last updated: January 25, 2026</p>

        </header>

        <!-- Content -->
        <article class="refund-card">

            <section>
                <h2>
                    <?= $config->getIcon("File", "refund-icon") ?>
                    Trial License
                </h2>
                <div class="refund-card-body">
                    <p>You can use the free version of Darklio available on <a href="<?= $config->free_plugin_url; ?>">WordPress</a> to explore the plugin and its core features before purchasing a paid plan. No credit card is required to use the free version.</p>
                </div>
            </section>

            <div class="refund-card-inner">
                <section>
                    <h2>
                        Paid subscription
                    </h2>
                    <div class="refund-card-body">
                        <p>When you decide to purchase a paid subscription, you must select a plan and provide billing and payment details. You will only be charged once you complete the purchase.</p>

                        <p>By purchasing a subscription, you agree to be responsible for all applicable charges associated with your selected plan.</p>
                    </div>
                </section>
            </div>

            <div class="refund-card-inner">
                <section>
                    <h2>
                        Refund Policy
                    </h2>
                    <div class="refund-card-body">
                        <p>If you are not satisfied with Darklio, you may request a <strong>full refund within 14 days of your initial purchase,</strong> no questions asked. Refund requests made after the 14-day period will not be eligible.</p>

                        <p>To request a refund, please contact us at <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a></p>
                    </div>
                </section>
            </div>

            <div class="refund-card-inner">
                <section>
                    <h2>Cancelling the license</h2>
                    <div class="refund-card-body">
                        <p>You may cancel your paid subscription at any time by contacting us at <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a> or via the contact page on our website.Upon cancellation, access to premium features will end at the conclusion of the current billing period.</p>
                    </div>
                </section>
            </div>

            <div class="refund-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("CircleCheck", "refund-icon") ?>
                        Right to refuse service
                    </h2>
                    <div class="refund-card-body">
                        <p>We reserve the right to refuse service in cases of abuse or misuse. This does not affect your statutory refund rights.</p>
                    </div>
                </section>
            </div>

            <div class="refund-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("CircleCheck", "refund-icon") ?>
                        Additional Information
                    </h2>
                    <div class="refund-card-body">
                        <p>For more details about how we handle your data and provide our services, please review our <a href="<?= $config->host ?>privacy-policy">Privacy Policy</a> and <a href="<?= $config->host ?>terms-and-conditions">Terms and Conditions</a> on our website.</p>
                    </div>
                </section>
            </div>

        </article>

    </div>
</div>


<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
