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
    'seo_head_title' => "Terms & Conditions - Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/terms',  'components/footer' ],
    'schema_markup' => $config->schemaMarkupGenerator($config->host, 'Terms & Conditions - Darklio', '')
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
                    Introduction
                </h2>
                <div class="terms-card-body">
                    <p>These Terms of Service (the “Agreement”) set forth the terms and conditions that apply to your access and use of the internet website owned and operated by Darklio, and located at darklio.com and *.darklio.com (the “Site”) including all subsidiary webpages and access to any optimized version of the Site via a wireless device, and access and use of the services available thereon, including, without limitation, the services that enable you to create, test and host promotion-specific custom landing pages for online marketing purposes (the “Services”). This Agreement is legally binding between you, the person using this Site, and Darklio. Terms such as “we,” “our” and “us” refer to Darklio.</p>

                    <p class="terms-qsn">YOU ACCEPT AND AGREE TO THIS AGREEMENT AND CONSENT TO DARKLIO’S PRIVACY POLICY LOCATED AT <a href="<?= $config->host; ?>privacy-policy"><?= $config->host; ?>privacy-policy</a> (THE “PRIVACY POLICY”), BY DOING ANY ONE OF THE FOLLOWING ITEMS:</p>

                    <ul>
                        <li>VISITING THIS SITE;</li>
                        <li>MAKING A PURCHASE OR SUBMITTING CONTENT THROUGH THE SITE;</li>
                        <li>COMPLETING THE ONLINE APPLICATION PROCESS BY CLICKING A BOX INDICATING YOUR ACCEPTANCE;</li>
                        <li>BY EXECUTING A SUBSCRIPTION THAT REFERENCES THIS AGREEMENT.</li>
                    </ul>

                    <p>If you are entering into this Agreement on behalf of a company or other legal entity, you represent that you have the authority to bind such entity to these terms and conditions, in which case the terms “you” or “your” shall refer to such entity. If you do not have such authority, or if you do not agree with these terms and conditions, you must not accept this Agreement and may not use the services.</p>
                </div>
            </section>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        Communications
                    </h2>
                    <div class="terms-card-body">
                        <p>By using our Service, you agree to subscribe to newsletters, marketing or promotional materials and other information we may send. However, you may opt out of receiving any, or all, of these communications from us by following the unsubscribe link or by emailing at <strong><?= $config->support_email; ?></strong>.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        Fees
                    </h2>
                    <div class="terms-card-body">
                        <p>You shall pay all fees specified in any subscription to Services or use of the Site (“Subscription”). We will charge you a periodic fee based on the Subscription you choose. Such fees shall be billed in advance for each period and are non-refundable except as specifically mentioned in these Terms of Service. Except for refunds provided for cancellation of Subscriptions within the first fourteen (14) days (as described in the section below entitled Cancellation and Termination and in the Darklio Refund Policy), there will be no refunds or credits for partial months of service or for periods in which your Subscription remains active but you do not use the Services.</p>

                        <p>We reserve the right to modify our billing rates at any time upon thirty (30) days written notice by posting such fee changes to the Services or on the Site.</p>

                        <p>All prices listed, fees, charges and refunds are issued in USD. We make no guarantees as to the exchange rate between any currencies, or that the exchange rate will remain unchanged during any period of time. The cost of Services may increase or decrease over a given period of time depending on the currency you choose to pay with and the specific exchange rate at that time. Refunds are likewise issued in USD and are subject to exchange rate volatility. There will be no additional refunds or credits issued in consideration of current or eventual exchange rates. You are responsible for any currency exchange taxes, fees, or other costs that may incur by making a purchase of our Services.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("CircleCheck", "terms-icon") ?>
                        Payment and Refunds
                    </h2>
                    <div class="terms-card-body">
                        <p class="terms-qsn">Payment:</p>
                        <p>Darklio Pro is offered as a one-time payment with lifetime access. All prices are in USD and processed through secure payment processors. You will receive your license key immediately after successful payment.</p>

                        <p class="terms-qsn">Refund Policy:</p>
                        <p>Refunds can only be processed if they are requested within 14 days after purchasing. Once you cancel your subscription you will not be charged for any subsequent years. Please read our <strong><a href="<?= $config->host; ?>refund-policy">Refund Policy</a></strong>, which describes more about our Refund system.</p>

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
                    <h2>
                        Contents
                    </h2>
                    <div class="terms-card-body">
                        <p>Our Service may allow you to post, link, store, share and otherwise make available certain information, text, graphics, videos, or other material (“Content”). You are responsible for Content that you post on or through Service, including its legality, reliability, and appropriateness.</p>

                        <p class="terms-qsn">By posting Content on or through Service, You represent and warrant that:</p>

                        <ul>
                            <li>Content is yours (you own it) and/or you have the right to use it and the right to grant us the rights and license as provided in these Terms.</li>
                            <li>The posting of your Content on or through Service does not violate the privacy rights, publicity rights, copyrights, contract rights or any other rights of any person or entity. We reserve the right to terminate the account of anyone found to be infringing on a copyright.</li>
                        </ul>

                        <p>Darklio has the right but not the obligation to monitor and edit all Content provided by users.</p>

                        <p>In addition, Content found on or through this Service are the property of Darklio or used with permission. You may not distribute, modify, transmit, reuse, download, repost, copy, or use said Content, whether in whole or in part, for commercial purposes or for personal gain, without express advance written permission from us.</p>

                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>Copyright Policy</h2>
                    <div class="terms-card-body">
                        <p>We respect the intellectual property rights of others. It is our policy to respond to any claim that Content posted on Service infringes on the copyright or other intellectual property rights (“Infringement”) of any person or entity.</p>

                        <p>If you are a copyright owner, or authorized on behalf of one, and you believe that the copyrighted work has been copied in a way that constitutes copyright infringement, please submit your claim via email to <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a>, with the subject line: “Copyright Infringement” and include in your claim a detailed description of the alleged Infringement as detailed below, under “DMCA Notice and Procedure for Copyright Infringement Claims”.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        DMCA Notice and Procedure for Copyright Infringement Claims
                    </h2>
                    <div class="terms-card-body">
                        <p class="terms-qsn">You may submit a notification pursuant to the Digital Millennium Copyright Act (DMCA) by providing our Copyright Agent with the following information in writing (see 17 U.S.C 512(c)(3) for further detail):</p>

                        <ul>
                            <li>0.1. an electronic or physical signature of the person authorized to act on behalf of the owner of the copyright’s interest;</li>
                            <li>0.2. a description of the copyrighted work that you claim has been infringed, including the URL (i.e., web page address) of the location where the copyrighted work exists or a copy of the copyrighted work;</li>
                            <li>0.3. identification of the URL or other specific location on Service where the material that you claim is infringing is located;</li>
                            <li>0.4. your address, telephone number, and email address;</li>
                            <li>0.5. a statement by you that you have a good faith belief that the disputed use is not authorized by the copyright owner, its agent, or the law;</li>
                            <li>0.6. a statement by you, made under penalty of perjury, that the above information in your notice is accurate and that you are the copyright owner or authorized to act on the copyright owner’s behalf.</li>
                        </ul>
                        <p>You can contact our Copyright Agent via email at <a href="mailto:<?= $config->support_email; ?>"><?= $config->support_email; ?></a>.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>Links To Other Web Sites</h2>
                    <div class="terms-card-body">
                        <p>Our Service may contain links to third party web sites or services that are not owned or controlled by Darklio.</p>

                        <p>You acknowledge and agree that We shall not be responsible or liable, directly or indirectly, for any damage or loss caused or alleged to be caused by or in connection with use of or reliance on any such content, goods or services available on or through any such third party web sites or services.</p>

                        <p>We strongly advise you to read the terms of service and privacy policies of any third party web sites or services that you visit.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        <?= $config->getIcon("Alert", "terms-icon orange") ?>
                        Disclaimer Of Warranty
                    </h2>
                    <div class="terms-card-body">
                        <p>All content and/or services are provided by Darklio on an "as is" and "as available" basis. Darklio hereby expressly disclaims any representations or warranties of any kind, express or implied, including without limitation warranties of merchantability, fitness for any particular purpose, non-infringement, or as to the operation of this website, services or the content. Darklio does not warrant or make any representations as to the security of this website, the services, or content. You acknowledge that any information sent may be intercepted in transmission or otherwise. Darklio does not warrant that the website, services, content, or the servers which make this website available or electronic communications or services sent by Darklio are free from viruses or any other harmful elements.</p>

                        <p>The use of the website, or services or the downloading or other use of any products through the website is done at your own discretion and risk and with your agreement that you will be solely responsible for any damage to your computer system, loss of data, or other harm that results from such activities. Darklio assumes no liability for any computer virus or other similar software code that is downloaded to your computer from the website or in connection with any services or products offered through the website. No advice or information, whether oral or written, obtained by you from Darklio or from the website shall create any warranty not expressly stated in these terms of service.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        Limitation of Liability
                    </h2>
                    <div class="terms-card-body">
                        <p>Except as prohibited by law, you will hold us and our officers, directors, employees, and agents harmless for any indirect, punitive, special, incidental, or consequential damage, however it arises (including attorneys’ fees and all related costs and expenses of litigation and arbitration, or at trial or on appeal, if any, whether or not litigation or arbitration is instituted), whether in an action of contract, negligence, or other tortious action, or arising out of or in connection with this agreement, including without limitation any claim for personal injury or property damage, arising from this agreement and any violation by you of any federal, state, or local laws, statutes, rules, or regulations, even if company has been previously advised of the possibility of such damage. Except as prohibited by law, if there is liability found on the part of company, it will be limited to the amount paid for the products and/or services, and under no circumstances will there be consequential or punitive damages. Some states do not allow the exclusion or limitation of punitive, incidental or consequential damages, so the prior limitation or exclusion may not apply to you.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>
                        Cancellation and Termination
                    </h2>
                    <div class="terms-card-body">
                        <p>If you wish to cancel your Subscription, you can do so by logging into your account and proceeding with cancelation option. If you are unable to find this option or if you have questions or need assistance, please contact Support and they can assist you with the cancellation process. You will remain liable for all charges accrued on your account up to the time that you downgrade or cancel your Subscription, provided however that if you cancel your Subscription within the first fourteen (14) days of opening your Darklio Account, you will receive a refund of your Subscription fee.</p>

                        <p>Upon cancellation of your Subscription, Darklio is under no obligation to maintain or store your account information or Content. Darklio may, at its option, either delete your information and Content immediately or retain it (in full or in part) in accordance with Darklio’s processes and practices.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>Changes to Service</h2>
                    <div class="terms-card-body">
                        <p>We reserve the right to withdraw or amend our Service, and any service or material we provide via Service, in our sole discretion without notice. We will not be liable if for any reason all or any part of Service is unavailable at any time or for any period. From time to time, we may restrict access to some parts of Service, or the entire Service, to users, including subscription holders.</p>
                    </div>
                </section>
            </div>

            <div class="terms-card-inner">
                <section>
                    <h2>Contact Information</h2>
                    <div class="terms-card-body">
                        <p>If you have any questions about these Terms & Conditions, please contact us:</p>
                        <ul class="terms-contact-us">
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
