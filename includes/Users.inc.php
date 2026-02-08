<?php


class Users
{
    private $db;

    function __construct($db)
    {
        $this->db = $db;
    }

    /* =========  Auth ============*/
    public function getUserInfo(){
        $email = base64_decode($_COOKIE['email']);
        $password = base64_decode($_COOKIE['password']);
        $sql = "SELECT * FROM users WHERE email = '$email' AND password = '$password' AND status = 'active'";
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


    public function verifyPassord($email, $password){
        $sql = "SELECT * FROM users WHERE email = '$email' AND BINARY password = '$password' AND status = 'active'";
        $admin = $this->db->executeQuery($sql);
        if ($admin != Null) {
            return True;
        }else{
            return False;
        }
    }

    public function checkLogin()
    {
        if(isset($_COOKIE['email']) && isset($_COOKIE['password'])){
            if($this->verifyPassord(base64_decode($_COOKIE['email']), base64_decode($_COOKIE['password'])) == True){
                return True;
            }
        }else{
            return False;
        }

    }

    public function checkPasswordPattern($password)
    {
        if( !preg_match("/^(?=.*[a-zA-Z])(?=.*\d)(?=.{8,}).+$/", $password ) ) {
            return False;
        }
        return True;
    }

    public function checkNamePattern($name)
    {
        if( !preg_match("/^([a-zA-Z.\-' ]{3,}+)$/", $name ) ) {
            return False;
        }
        return True;
    }

    public function checkEmailPattern($email)
    {
        if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return False;
        }
        return True;
    }

    public function saveUser($email, $name, $password, $ip, $secure)
    {
        $sql = "INSERT INTO users (email, password, name, ip, secure, status)
							VALUES ('$email', '$password', '$name', '$ip', '$secure', 'active')";
        $this->db->insertQuery($sql);
        return true;
    }
    /* =========  Auth ============*/

    public function getUserByEmail($email){
        $sql = "SELECT * FROM users WHERE email = '$email'";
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

    public function updatePassword($email, $password)
    {
        $sql = "UPDATE `users` SET password = '$password' WHERE email = '$email' AND status = 'active'";
        $this->db->insertQuery($sql);

        return true;
    }

}