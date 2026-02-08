<?php
require_once('../../includes/Database.inc.php');
require_once('../../includes/Users.inc.php');
require_once('../../includes/Licences.inc.php');

$connection = new Database();
$users = new Users($connection);
$license = new Licences($connection);

$result = array();
if (isset($_REQUEST['email']) && isset($_REQUEST['license_code']) && isset($_REQUEST['domain'])) {
    $email = mysqli_real_escape_string($connection->getConn(), $_REQUEST['email']);
    $license_code = mysqli_real_escape_string($connection->getConn(), $_REQUEST['license_code']);
    $domain = mysqli_real_escape_string($connection->getConn(), $_REQUEST['domain']);
    $domain = str_replace("www.", "", $domain);

    $license_info = $license->getLicenseInfo($email, $license_code);
    if($license_info != Null){
        $license_id = $license_info['license_id'];
        $domains_str = $license_info['domains'];
        if(strlen(trim($domains_str)) != 0){
            $domains_arr = explode (",", $domains_str);
        }else{
            $domains_arr = array();
        }

        /* Remove the domain from domain list */
        $domains_arr_new = array();
        foreach ($domains_arr as $single_domain){
            if($single_domain == $domain){
                continue;
            }
            $domains_arr_new[] = $single_domain;
        }

        $domains_str_updated = implode(",",$domains_arr_new);
        $license->updateLicenseDomain($license_id, $domains_str_updated);
        $result = array("status" => 'true');

    }else{
        $result = array("status" => 'false',"msg" => 'Invalid License Code and Email Address');
    }

} else {
    $result = array("status" => 'false');
}

echo json_encode($result,  JSON_UNESCAPED_UNICODE);