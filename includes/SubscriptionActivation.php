<?php

class SubscriptionActivation
{
    private $db;

    private $tnx_record_file_name;
    function __construct($db)
    {
        $this->db = $db;
        $this->tnx_record_file_name = $_SERVER['DOCUMENT_ROOT'] . "darklio" . "/transactions.txt";
    }

    public function paddleGetTransactionInfo($transaction_id)
    {
        $ch = curl_init("https://api.paddle.com/transactions/".$transaction_id);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json', 'Authorization: Bearer pdl_sdbx_apikey_01kgbzef2pm9g1qe5gj72pk9ww_n23sYG9MDK12KMyYJQgDEF_AqJ'));
        curl_setopt( $ch, CURLOPT_CUSTOMREQUEST, 'GET' );
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        $data = curl_exec($ch);
        $obj = json_decode($data, true);
        curl_close($ch);
        return $obj;
    }

    public function paddleShouldProcessOrder($transaction_id)
    {
        if (file_exists($this->tnx_record_file_name)) {
            $lines = file($this->tnx_record_file_name, FILE_IGNORE_NEW_LINES);
            if (in_array($transaction_id, $lines)) {
                return False;
            }
        }
        return True;
    }

    public function completeProcessingOrder($transaction_id)
    {
        $tnx_record_file = fopen($this->tnx_record_file_name, 'a');
        if ($tnx_record_file) {
            fwrite($tnx_record_file, $transaction_id . PHP_EOL);
            fclose($tnx_record_file);
        }
    }


}