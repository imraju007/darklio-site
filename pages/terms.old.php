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
    'styles'         => [ 'style', 'components/nav', 'pages/terms',  'components/footer' ]
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<div class="terms">
    <div class="terms-container">

        <!-- Header -->
        <header class="terms-header">

            <span class="badge orange">Terms of Service</span>

            <h1>
                Terms &amp;<br>
                <span>Conditions</span>
            </h1>

            <p class="updated">Last updated: January 25, 2026</p>

        </header>

        <!-- Content -->
        <article class="terms-card">

            <section>
                <h2>
                    <?= $config->getIcon("File", "terms-icon") ?>
                    1. Agreement to Terms
                </h2>
                <div class="terms-card-body">
                    <p>By accessing and using Darklio ("the Plugin"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to these Terms of Service, you should not use the Plugin.</p>
                    <p>These Terms apply to all visitors, users, and others who access or use the Plugin, whether you're using the free version or the Pro version.</p>
                </div>
            </section>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Scale", "terms-icon") ?>
                        2. License Grant
                    </h2>
                    <div class="terms-card-body">
                        <p class="terms-qsn">Free Version:</p>
                        <p>The free version of Darklio is licensed under the GNU General Public License v2 or later (GPL-2.0+). You are free to use, modify, and distribute the Plugin in accordance with the GPL license terms.</p>

                        <p class="terms-qsn">Pro Version:</p>
                        <p>When you purchase Darklio Pro, you are granted a non-exclusive, non-transferable license to use the Plugin on unlimited websites. The license includes:</p>

                        <ul>
                            <li>Lifetime access to the Pro version</li>
                            <li>Unlimited website installations</li>
                            <li>Free updates and security patches</li>
                            <li>Priority support</li>
                        </ul>
                        <p>The Pro license is bound to the email address used at purchase and cannot be transferred to another email without written permission.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        3. Acceptable Use
                    </h2>
                    <div class="terms-card-body">
                        <p>You agree to use Darklio only for lawful purposes. You must not:</p>
                        <ul>
                            <li>Use the Plugin in any way that violates any applicable national or international law</li>
                            <li>Attempt to reverse engineer, decompile, or disassemble the Pro version</li>
                            <li>Remove or modify any proprietary notices or labels</li>
                            <li>Share your Pro license key publicly or with unauthorized users</li>
                            <li>Use the Plugin to transmit malware or malicious code</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("CircleCheck", "terms-icon") ?>
                        4. Payment and Refunds
                    </h2>
                    <div class="terms-card-body">
                        <p class="terms-qsn">Payment:</p>
                        <p>Darklio Pro is offered as a one-time payment with lifetime access. All prices are in USD and processed through secure payment processors. You will receive your license key immediately after successful payment.</p>

                        <p class="terms-qsn">Refund Policy:</p>
                        <p>We offer a 30-day money-back guarantee for Darklio Pro. If you're not satisfied with your purchase for any reason, contact us within 30 days of purchase for a full refund. After 30 days, all sales are final.</p>

                        <ul>
                            <li>Refunds are processed within 5-7 business days</li>
                            <li>Your license key will be deactivated upon refund</li>
                            <li>No refunds for violations of these Terms</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>5. Updates and Support</h2>
                    <div class="terms-card-body">
                        <p class="terms-qsn">Updates:</p>
                        <p>We regularly release updates to improve functionality, security, and compatibility. Updates are:</p>
                        <ul>
                            <li>Free for all users (both Free and Pro versions)</li>
                            <li>Delivered automatically through WordPress</li>
                            <li>Optional - you control when to update</li>
                        </ul>

                        <p class="terms-qsn">Support:</p>
                        <ul>
                            <li>Free version: Community support through forums</li>
                            <li>Pro version: Priority email support with 24-hour response time</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>6. Intellectual Property</h2>
                    <div class="terms-card-body">
                        <p>The Plugin, including its code, design, graphics, and documentation, is protected by copyright and other intellectual property laws. Except as expressly permitted by these Terms or the GPL license (for the free version):</p>
                        <ul>
                            <li>You may not copy, modify, or distribute the Pro version</li>
                            <li>All trademarks, service marks, and trade names are proprietary to Darklio</li>
                            <li>Pro users may white label the Plugin for client projects</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Alert", "terms-icon orange") ?>
                        7. Disclaimer of Warranties
                    </h2>
                    <div class="terms-card-body">
                        <p>THE PLUGIN IS PROVIDED "AS IS" WITHOUT WARRANTY OF ANY KIND. WE DISCLAIM ALL WARRANTIES, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO:</p>
                        <ul>
                            <li>Warranties of merchantability and fitness for a particular purpose</li>
                            <li>Guarantees of uninterrupted or error-free operation</li>
                            <li>Compatibility with all WordPress themes and plugins</li>
                        </ul>
                        <p>While we strive for 100% compatibility, we cannot guarantee the Plugin will work with every theme, plugin, or WordPress configuration.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        8. Limitation of Liability
                    </h2>
                    <div class="terms-card-body">
                        <p>TO THE MAXIMUM EXTENT PERMITTED BY LAW, DARKLIO SHALL NOT BE LIABLE FOR ANY INDIRECT, INCIDENTAL, SPECIAL, CONSEQUENTIAL, OR PUNITIVE DAMAGES, OR ANY LOSS OF PROFITS OR REVENUES, WHETHER INCURRED DIRECTLY OR INDIRECTLY, OR ANY LOSS OF DATA, USE, GOODWILL, OR OTHER INTANGIBLE LOSSES.</p>
                        <p>Our total liability shall not exceed the amount you paid for the Plugin (if applicable).</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>9. Termination</h2>
                    <div class="terms-card-body">
                        <p>We reserve the right to terminate or suspend your license without prior notice if you violate these Terms. Upon termination:</p>
                        <ul>
                            <li>Your right to use the Plugin will immediately cease</li>
                            <li>You must delete all copies of the Pro version</li>
                            <li>No refunds will be provided for violations</li>
                        </ul>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>10. Changes to Terms</h2>
                    <div class="terms-card-body">
                        <p>We reserve the right to modify these Terms at any time. We will notify users of any material changes by:</p>
                        <ul>
                            <li>Posting the updated Terms on this page</li>
                            <li>Updating the "Last updated" date</li>
                            <li>Sending email notifications to Pro users (for significant changes)</li>
                        </ul>
                        <p>Your continued use of the Plugin after changes constitutes acceptance of the new Terms.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>11. Governing Law</h2>
                    <div class="terms-card-body">
                        <p>These Terms shall be governed by and construed in accordance with the laws of the United States, without regard to its conflict of law provisions.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>12. Contact Information</h2>
                    <div class="terms-card-body">
                        <p>If you have any questions about these Terms, please contact us:</p>
                        <ul class="terms-contact-us">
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
