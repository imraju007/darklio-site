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

    $license_status = $license->verifyLicense($email, $license_code);

    if($license_status != Null){
        $license_id = $license_status['license_id'];
        $max_domain = $license_status['max_domain'];
        $domains_str = $license_status['domains'];

        if(strlen(trim($domains_str)) != 0){
            $domains_arr = explode (",", $domains_str);
        }else{
            $domains_arr = array();
        }


        /* Check if domain already recorded */
        $is_recorded = False;
        foreach ($domains_arr as $single_domain){
            if($single_domain == $domain){
                $is_recorded = True;
                break;
            }
        }

        /* Record domain if not recorded */
        if(!$is_recorded){
            if(sizeof($domains_arr) < $max_domain){
                $domains_arr[] = $domain;
                $domains_str_updated = implode(",",$domains_arr);
                $license->updateLicenseDomain($license_id, $domains_str_updated);
                $result = array("status" => 'true');
            }else{
                $result = array("status" => 'false',"msg" => 'Maximum Domain Usage Exceeded');
            }
        }else{
            $result = array("status" => 'true');
        }
    }else{
        $result = array("status" => 'false',"msg" => 'Invalid License Code and Email Address');
    }

} else {
    $result = array("status" => 'false');
}

echo json_encode($result,  JSON_UNESCAPED_UNICODE);