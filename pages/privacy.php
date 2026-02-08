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
    'seo_head_title' => "Privacy Policy - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/privacy',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Privacy Policy - Darklio', '')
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
                    Introduction
                </h2>
                <div class="privacy-card-body">

                    <p class="privacy-qsn">Your privacy is very important to us. At Darklio we have a few fundamental principles that we follow:</p>
                    <ul>
                        <li>We don’t ask you for personal information unless we truly need it. (We can’t stand services that ask you for things like your gender or income level for no apparent reason.)</li>
                        <li>We don’t share your personal information with anyone except to comply with the law, develop our products, or protect our rights.</li>
                        <li>We don’t store personal information on our servers unless required for the on-going operation of our site.</li>
                    </ul>

                    <p>Darklio may operate several websites in the future including <strong>"darklio.com"</strong>. It is Darklio’s policy to respect your privacy regarding any information we may collect while operating our websites.</p>

                </div>
            </section>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        Website Visitors
                    </h2>
                    <div class="privacy-card-body">
                        <p>Like most website operators, Darklio collects non-personally-identifying information of the sort that web browsers and servers typically make available, such as the browser type, language preference, referring site, and the date and time of each visitor request. Darklio’s purpose in collecting non-personally identifying information is to better understand how Darklio’s visitors use its website.</p>

                        <p>Darklio also collects potentially personally-identifying information like Internet Protocol (IP) addresses. Other identifying information such as Name, Email Address, Phone Number are collected from Customers to manage their product licenses.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        Gathering of Personally-Identifying Information
                    </h2>
                    <div class="privacy-card-body">
                        <p>Certain visitors to Darklio’s websites choose to interact with Darklio in ways that require Darklio to gather personally-identifying information. The amount and type of information that Darklio gathers depends on the nature of the interaction. For example, those who wish to receive Darklio's updates via email, we collect their emails. In each case, Darklio collects such information only as it is necessary to fulfill the purpose of the visitor’s interaction with Darklio. Darklio does not disclose personally-identifying information other than as described.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>
                        Aggregated Statistics
                    </h2>
                    <div class="privacy-card-body">
                        <p>Darklio may collect statistics about the behavior of visitors to its websites. For instance, Darklio may monitor the most popular pages on the Darklio.com site. Darklio may display this information publicly or provide it to others. However, Darklio does not disclose personally-identifying information other than as described.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Cookies</h2>
                    <div class="privacy-card-body">
                        <p>A cookie is a string of information that a website stores on a visitor’s computer, and that the visitor’s browser provides to the website each time the visitor returns. Darklio uses cookies to help Darklio identify and track visitors, their usage on Darklio's website, and their website access preferences. Darklio visitors who do not wish to have cookies placed on their computers should set their browsers to refuse cookies before using Darklio’s websites, with the drawback that certain features of Darklio’s websites may not function properly without the aid of cookies.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Usage Tracking</h2>
                    <div class="privacy-card-body">
                        <p>Darklio collects certain information through usage tracking. The purpose of usage tracking helps Darklio to better understand our users and their website needs by looking at a range of variables in their Darklio plugin, WordPress, and web host. This information allows us to continuously improve our product as well as our Q&A / testing process. The information may include the license key (and type), plugin activation dates, form and entry statistics to help us make sure our features and updates get tested in situations that closely match our customers' site environments and Darklio usage.</p>
                        <p>Our usage tracking includes collecting information as to the WordPress active theme/plugins, locale, timezone, whether SSL enabled, or if a site is a multisite, and the site URL. In addition, the usage tracking includes determining the PHP and MySQL Versions in order to help us make sure our testing procedures have proper coverage to avoid compatibility issues, and determining the server software, which is used for testing purposes.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Business Transfers</h2>
                    <div class="privacy-card-body">
                        <p>If Darklio, or substantially all of its assets were acquired, or in the unlikely event that Darklio goes out of business or enters bankruptcy, user information would be one of the assets that is transferred or acquired by a third party. You acknowledge that such transfers may occur, and that any acquirer of Darklio may continue to use your personal information as set forth in this policy.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Ads</h2>
                    <div class="privacy-card-body">
                        <p>Ads appearing on any of our websites may be delivered to users by advertising partners, who may set cookies. These cookies allow the ad server to recognize your computer each time they send you an online advertisement to compile information about you or others who use your computer. This information allows ad networks to, among other things, deliver targeted advertisements that they believe will be of most relevant to you. This Privacy Policy covers the use of cookies by Darklio and does not cover the use of cookies by any advertisers.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Privacy Policy Changes</h2>
                    <div class="privacy-card-body">
                        <p>Although most changes are likely to be minor, Darklio may change its Privacy Policy from time to time, and in Darklio’s sole discretion. Darklio encourages visitors to frequently check this page for any changes to its Privacy Policy. Your continued use of this site after any change in this Privacy Policy will constitute your acceptance of such change.</p>
                    </div>
                </section>
            </div>

            <div class="privacy-card-inner">
                <section>
                    <h2>Contact Us</h2>
                    <div class="privacy-card-body">
                        <p>If you have any questions about this Privacy Policy, please contact us:</p>
                        <ul class="privacy-contact-us">
                            <li>Email: <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a></li>
                            <li>Contact Form: <a href="<?= $config->host; ?>contact-us">Click Here</a></li>
                        </ul>
                    </div>
                </section>
            </div>

        </article>

    </div>
</div>



<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
