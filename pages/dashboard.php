<?php
session_start();

/* Required Files */
require_once( '../Config.php' );
require_once( '../models/Controller.php' );
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Licences.inc.php');

$config     = new Config();
$controller = new Controller();
$connection = new Database();
$users = new Users($connection);
$licences = new Licences($connection);

if( !$users->checkLogin() ){
    header('Location: ' . $config->host . "login");
    exit();
}

$user_info = $users->getUserInfo();
?>

<?php
/* Display Header */
$controller->render_view( "../views/header.view.php", [
    'host'           => $config->host,
    'seo_head_title' => "Darklio",
    'styles'         => [ 'style', 'components/nav', 'pages/dashboard',  'components/footer' ]
] );

$controller->render_view( "../views/components/nav.php", [ "host" => $config->host, 'selected' => '', 'isLoggedIn' => $users->checkLogin() ] );
?>

<?php
$licences_arr = $licences->getLicenceByUserId((int)$user_info['id']);
if (!empty($licences_arr)) {
    foreach ($licences_arr as &$license) {
        // check if 'domains' key exists and is not empty
        if (!empty($license['domains'])) {
            // convert comma-separated string into array
            $license['domains'] = explode(',', $license['domains']);
        } else {
            $license['domains'] = [];
        }
    }
    unset($license); // break reference
}
?>

<div class="dashboard-section">
    <div class="dashboard-container">
        <div class="dashboard-header">

            <div>
                <h1>Dashboard</h1>
                <p>Manage your dark mode settings</p>
            </div>
            <div class="dashboard-header-action">
                <a href="<?= $config->host; ?>change_password">Change Password</a>
                <a class="gray" href="<?= $config->host; ?>logout">Logout</a>
            </div>

        </div>
        <div class="dashboard-grid">
            <?php foreach ($licences_arr as $key => $licence):
                $number_of_used_domain = count($licence['domains']);
                if($number_of_used_domain === 1 &&  empty(trim($licence['domains'][0])) ) $number_of_used_domain = 0;

                ?>
                <div class="dashboard-card">
                    <h3>
                        <span data-clipboard-text="<?= $licence['licence_key']; ?>">
                            <?= $licence['licence_key']; ?>
                            <?= $config->getIcon("Copy", "copy-icon"); ?>
                        </span>

                        <span class="tag"><?= $licence['plan']; ?></span>
                    </h3>
                    <div class="dashboard-info">
                        <div class="dashboard-info-item">
                            <?= $config->getIcon("Domain", "green") ?>

                            <?php if ((int) $licence['max_site'] > 5000) : ?>
                                <span>Unlimited</span>
                            <?php else: ?>
                                <span><?= $number_of_used_domain; ?>/<?= $licence['max_site']; ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="dashboard-card-action">
<!--                        <button>-->
<!--                            --><?php //= $config->getIcon("Calender") ?>
<!--                            <span>Renew</span>-->
<!--                        </button>-->
                        <button class="" onclick="downloadFile(`<?= $config->download_plugin_link; ?>`)">
                            <?= $config->getIcon("Download") ?>
                            <span>Download</span>
                        </button>
                        <button class="blue" onclick="openModal(this, `<?= $licence['id']; ?>`)">
                            <?= $config->getIcon("Domain") ?>
                            <span>Manage Domain</span>
                        </button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div id="modal" class="right-modal glass">
        <div class="modal-header">
            <h3 id="modal-title"></h3>
            <span id="modal-plan"></span>
        </div>
        <div id="modal-items" class="modal-body">
            <div class="modal-card">
                <a href="" target="_blank"></a>
                <button></button>
            </div>
            <div class="modal-card">
                <a href="" target="_blank"></a>
                <button></button>
            </div>
            <div class="modal-card">
                <a href="" target="_blank"></a>
                <button></button>
            </div>
        </div>

        <button class="close-modal" onclick="closeModal()"><?= $config->getIcon("Close") ?></button>
    </div>
</div>
<script>
    window.darklio = {
        host: "<?= $config->host; ?>",
        licences : <?= json_encode($licences_arr); ?>,
        delete_icon: `<?= $config->getIcon("Delete"); ?>`
    };
</script>

<?php $controller->render_view( "../views/footer.view.php", [ "host" => $config->host ] ); ?>
