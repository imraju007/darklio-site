<?php

class Licences
{
    private $db;

    function __construct( $db )
    {
        $this->db = $db;
    }

    public function getLicenceById($id){
        $sql = "SELECT * FROM licenses WHERE id = '$id'";
        $data = $this->db->executeQuery($sql);
        if ($data != Null) {
            if(sizeof($data) > 0){
                return $data[0];
            }else{
                return Null;
            }
        }else{
            return Null;
        }
    }

    public function getLicenceByUserId($user_id){
        $sql = "SELECT * FROM licenses WHERE user_id = '$user_id'";
        $data = $this->db->executeQuery($sql);
        if ($data != Null) {
            if(sizeof($data) > 0){
                return $data;
            }else{
                return Null;
            }
        }else{
            return Null;
        }
    }

    public function saveLicence($user_id, $order_id, $licence_key , $plan, $max_site)
    {
        $sql = "INSERT INTO licenses (user_id, order_id, licence_key, plan, max_site, domains)
							VALUES ('$user_id', '$order_id', '$licence_key', '$plan', '$max_site', ' ')";
        $this->db->insertQuery($sql);
        return true;
    }

    public function updateDomains($id, $domains)
    {
        $sql = "UPDATE licenses SET domains = '$domains' WHERE id = '$id'";
        $this->db->insertQuery($sql);
        return true;
    }

    public function verifyLicense($email, $license_code){
        $sql = "SELECT 
                    licenses.id as license_id,  
                    licenses.max_site as max_domain, 
                    licenses.domains as domains
                FROM licenses, users 
                WHERE 
                    licenses.licence_key = '$license_code' AND
                    users.id = licenses.user_id AND 
                    users.email = '$email' AND 
                    users.status = 'active'";
        $result = $this->db->executeQuery($sql);
        if ($result != Null) {
            return $result[0];
        }else{
            return Null;
        }
    }

    public function getLicenseInfo($email, $license_code){
        $sql = "SELECT 
                    licenses.id as license_id, 
                    licenses.domains as domains
                FROM licenses, users 
                WHERE 
                    licenses.licence_key = '$license_code' AND 
                    users.id = licenses.user_id AND 
                    users.email = '$email' AND 
                    users.status = 'active'";
        $result = $this->db->executeQuery($sql);
        if ($result != Null) {
            return $result[0];
        }else{
            return Null;
        }
    }

    public function updateLicenseDomain($license_id, $domains)
    {
        $sql = "UPDATE licenses SET domains = '$domains' WHERE id='$license_id'";
        $this->db->insertQuery($sql);
        return true;
    }


    /* ====== License Code Generator ====== */
    public function checkKeyExits($key)
    {
        $sql = "SELECT licence_key FROM licenses WHERE licence_key = '$key'";
        $data = $this->db->executeQuery($sql)[0];
        return ($data != Null);
    }
    public function generateRandomKey()
    {
        return substr(str_shuffle(str_repeat($x = '0123456789', ceil(4 / strlen($x)))), 1, 4);
    }
    public function generateLicenseKey($key = "0")
    {
        if($key == "0"){
            $key = $this->generateRandomKey()."-".$this->generateRandomKey()."-".$this->generateRandomKey()."-".$this->generateRandomKey()."-".$this->generateRandomKey();
        }
        while ($this->checkKeyExits($key)) {
            $key = $this->generateLicenseKey();
        }
        return $key;
    }
    /* ====== License Code Generator ====== */



}