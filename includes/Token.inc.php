<?php


class Token
{
    private $db;

    function __construct( $db )
    {
        $this->db = $db;
    }

    public function hashPassword($password){
        return password_hash($password, PASSWORD_DEFAULT);
    }

    public function verifyPassword($password, $hash){
        return password_verify($password, $hash);
    }

    public function insertToken($email, $token, $expiry)
    {
        $sql = "INSERT INTO tokens (email, token, expiry) VALUES ('$email', '$token', '$expiry')";
        $this->db->insertQuery($sql);
        return true;
    }

    public function deleteExistingToken($token)
    {
        $sql = "DELETE FROM tokens WHERE token = '$token'";
        $this->db->insertQuery($sql);
    }

    public function validateToken($token){
        $sql = "SELECT * FROM tokens WHERE token = '$token' AND expiry > NOW() LIMIT 1";
        $data = $this->db->executeQuery($sql);
        if ($data != Null) {
            return True;
        }else{
            return False;
        }
    }

    public function getEmailByToken($token){
        $sql = "SELECT * FROM tokens WHERE token = '$token'";
        $data = $this->db->executeQuery($sql);
        if ($data != Null) {
            if(sizeof($data) > 0){
                return $data[0]['email'];
            }else{
                return Null;
            }
        }else{
            return Null;
        }
    }

    public function deleteExistingTokenByEmail($email){
        $sql = "DELETE FROM tokens WHERE email = '$email'";
        $this->db->insertQuery($sql);
    }

}