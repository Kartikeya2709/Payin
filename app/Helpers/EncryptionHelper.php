<?php

namespace App\Helpers;
// use Illuminate\Support\Facades\Crypt;

class EncryptionHelper 
{
    public static function encrypt_decrypt($action, $string, $key, $iv)
    {
        $output = false;
        $encrypt_method = "AES-256-CBC";

        if ($action == 'encrypt') {
            $output = openssl_encrypt($string, $encrypt_method, $key, OPENSSL_RAW_DATA, $iv);
            $output = base64_encode($output);
        } elseif ($action == 'decrypt') {
            $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key, OPENSSL_RAW_DATA, $iv);
        }
        return $output;
    }
    public static function encrypt($id)
    {
        return base64_encode($id);
    }

    public static function decrypt($encryptedId)
    {
        return base64_decode($encryptedId);
    }
    public static function calculate_hmac($secret, $timestamp, $body, $path, $query_string = '', $method = 'GET')
    {
        $message = $method . "\n" . $path . "\n" . $query_string . "\n" . $body . "\n" . $timestamp . "\n";
        return hash_hmac('sha512', $message, $secret);
    }
}

