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
    'seo_head_title' => "Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/privacy',  'components/footer' ]
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<div class="privacy">
    <div class="privacy-container">

        <!-- Header -->
        <header class="privacy-header">
            <span class="badge">Privacy Policy</span>

            <h1>
                Your Privacy<br>
                <span>Matters</span>
            </h1>

            <p class="updated">Last updated: January 25, 2026</p>
        </header>

        <!-- Highlights -->
        <div class="privacy-features">
            <div class="feature">
                <?= $config->getIcon("Eye", "feature_icon") ?>
                <h3>No Tracking</h3>
                <p>We don't track your users or collect analytics data</p>
            </div>

            <div class="feature">
                <?= $config->getIcon("Lock", "feature_icon") ?>
                <h3>Data Privacy</h3>
                <p>Your data stays on your server, not ours</p>
            </div>

            <div class="feature">
                <?= $config->getIcon("Palette", "feature_icon") ?>
                <h3>GDPR Compliant</h3>
                <p>Fully compliant with EU privacy regulations</p>
            </div>

            <div class="feature">
                <?= $config->getIcon("UserCheck", "feature_icon") ?>
                <h3>User Control</h3>
                <p>Users have full control over their preferences</p>
            </div>
        </div>

        <!-- Content -->
        <article class="policy-card">

            <section>
                <h2>
                    <?= $config->getIcon("Database", "privacy-icon") ?>
                    Information We Collect
                </h2>
                <div class="privacy-card-body">
                    <p>Darklio operates entirely on your server and does not send user data externally.</p>

                    <p class="privacy-qsn">What we collect:</p>
                    <ul>
                        <li>License key validation (Pro users)</li>
                        <li>Plugin & WordPress version</li>
                        <li>Site URL (license validation)</li>
                    </ul>

                    <p class="privacy-qsn">What we don’t collect:</p>
                    <ul>
                        <li>Visitor behavior or analytics</li>
                        <li>Personal data</li>
                        <li>IP or location data</li>
                    </ul>
                </div>
            </section>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Palette", "privacy-icon") ?>
                        Cookies & Local Storage
                    </h2>
                    <div class="privacy-card-body">
                        <p>We store preferences locally in your browser only.</p>

                        <ul>
                            <li><code>darklio_mode</code> – light/dark preference</li>
                            <li><code>darklio_settings</code> – optional customization</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Lock", "privacy-icon") ?>
                        Data Security
                    </h2>
                    <div class="privacy-card-body">
                        <ul>
                            <li>SSL/TLS encrypted communication</li>
                            <li>No payment data stored</li>
                            <li>Regular security audits</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Shield", "privacy-icon") ?>
                        GDPR Compliance
                    </h2>
                    <div class="privacy-card-body">
                        <ul>
                            <li>Data minimization</li>
                            <li>Right to deletion</li>
                            <li>Transparent processing</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Third-Party Services</h2>
                    <div class="privacy-card-body">
                        <ul>
                            <li><strong>WordPress.org</strong> – updates</li>
                            <li><strong>License Server</strong> – Pro validation</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Your Rights</h2>
                    <div class="privacy-card-body">
                        <ul>
                            <li>Access</li>
                            <li>Correction</li>
                            <li>Deletion</li>
                            <li>Export</li>
                        </ul>

                        <p>
                            To exercise these rights, please contact us at
                            <a href="mailto:privacy@darklio.com">privacy@darklio.com</a>
                        </p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Children’s Privacy</h2>
                    <div class="privacy-card-body">
                        <p>We do not knowingly collect data from children under 13.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Policy Updates</h2>
                    <div class="privacy-card-body">
                        <p>This page will reflect any future updates.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Contact Us</h2>
                    <div class="privacy-card-body">
                        <p>If you have any questions about this Privacy Policy, please contact us:</p>
                        <ul class="privacy-contact-us">
                            <li>Email: <a href="mailto:<?= $config->contact_email; ?>"><?= $config->contact_email; ?></a></li>
                            <li>Contact Form: <a href="<?= $config->contact_form; ?>">Click Here</a></li>
                        </ul>
                    </div>
                </section>
            </div>

        </article>

    </div>
</div>



<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
