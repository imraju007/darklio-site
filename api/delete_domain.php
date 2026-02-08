<?php
require_once('../Config.php');
require_once('../includes/Database.inc.php');
require_once('../includes/Users.inc.php');
require_once('../includes/Licences.inc.php');

$config = new Config();
$connection = new Database();
$users = new Users($connection);
$licences = new Licences($connection);

/* Check if logged */
if ($users->checkLogin() == False) {
    exit();
}

$result = array();
if(isset($_REQUEST['licence_id']) && isset($_REQUEST['domain'])){
    $licence_id = mysqli_real_escape_string($connection->getConn(), $_REQUEST['licence_id']);
    $domain = mysqli_real_escape_string($connection->getConn(), $_REQUEST['domain']);

    if(strlen(trim($licence_id))>0 && strlen(trim($domain))>0){

        $licence_data = $licences->getLicenceById((int)$licence_id);
        $domains = explode(',', $licence_data['domains']);
        $key = array_search($domain, $domains);
        if ($key !== false) {
            unset($domains[$key]);
            $domains = array_values($domains);
        }
        $domains = implode(',', $domains);

        if($licences->updateDomains((int)$licence_id, $domains)){
            $result['status'] = 'true';
            $result['msg'] = ', "Deleted Successfully".';
        }else{
            $result['status'] = 'false';
            $result['msg'] = 'Something went wrong.';
        }

    }else{
        $result = array("status" => 'false', "msg" => "All the fields are required");
    }


}else{
    $result = array("status" => 'false', "msg" => "Something went wrong.");
}



echo json_encode($result,  JSON_UNESCAPED_UNICODE);
?>