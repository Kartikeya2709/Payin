<?php

namespace App\Services;

class CPAPIEncryptionService
{
    private $headerPublicKey;
    // protected $headerPrivateKey;
    private $bodyPublicKey;
    // protected $bodyPrivateKey;

    private $payNinjaPrivateKey;

    private $partnerId = 20221140;
    private $headerPartnerId = 'CP00446';
    private $headerToken = 'YcuPJkww2u-eb1yTXV9LI-t9Bdi-k5WBS-cPdjEsuBqB';
    private $partnerToken = 'Q1AwMDQ0NjokMnkkMTIkZ09PQmlJTzhoNHZiNGx5dUpyUEFYT0lxM1ZnQWRsR2djMXhxSy5ySzViMC5wQXZGRFQ0YTY=';

    public function __construct()
    {
        // Load the public and private keys for headers from files
        $this->headerPublicKey = file_get_contents(storage_path('keys/cp_header_public_key.pem'));

        // Load the public and private keys for body from files
        $this->bodyPublicKey = file_get_contents(storage_path('keys/cp_body_public_key.pem'));
    
        // Load the private key for payninja from files
        $this->payNinjaPrivateKey = file_get_contents(storage_path('keys/payninja_cp_private_key.pem'));
    }

    public function getjwttoken()
    {
        $reqId = rand(111111, 999999);
        $tokendata = [
            "timestamp" => date('Y-m-d H:i:s'),
            "partnerId" => $this->partnerId,
            "reqId" => $reqId,
        ];
        $header = $header = [
            'alg' => 'HS256',
            'typ' => 'JWT'
        ];

        $secret = $this->partnerToken;

        return $this->generateJwt($header, $tokendata, $secret);
    }

    function generateJwt($header, $payload, $secret)
    {
        $headerEncoded = $this->base64UrlEncode(json_encode($header));
        $payloadEncoded = $this->base64UrlEncode(json_encode($payload));
        $signature = hash_hmac('sha256', $headerEncoded . '.' . $payloadEncoded, $secret, true);
        $signatureEncoded = $this->base64UrlEncode($signature);
        return $headerEncoded . '.' . $payloadEncoded . '.' . $signatureEncoded;
    }

    function base64UrlEncode($data)
    {
        $urlSafeData = strtr(base64_encode($data), '+/', '-_');
        return rtrim($urlSafeData, '=');
    }
    private function generateAesKey($salt)
    {
        $salt = hex2bin($salt);
        $passphrase = 'CipherPay API Payout';
        $iterationCount = 10000;
        $keySize = 128;
        $hashAlgorithm = 'sha1';
        $key = openssl_pbkdf2($passphrase, $salt, $keySize / 8, $iterationCount, $hashAlgorithm);
        $this->aesKey = $key;
        $this->aesIv = bin2hex($salt);
        return [$key, bin2hex($salt)];
    }

    /**
     * encrypt data using the body private key.
     *
     * @param array $body
     * @return array
     */

    public function encryptData(array $body)
    {
        $salt = bin2hex(openssl_random_pseudo_bytes(8));
        $aesData = $this->generateAesKey($salt);
        $aesKey = $aesData[0]; // AES Encryption Key
        $aesIv = $aesData[1]; // AES Encryption IV

        $encryptedData = $this->encryptDataWithAes($body, $aesKey, $aesIv);
        $encryptedSalt = $this->encryptSaltWithRsa($salt);
        $encryptedHeader = $this->encryptHeadersData([
            'partnerId' => $this->headerPartnerId,
            'headerToken' => $this->headerToken
        ]);

        $secrets = [
            'aesKey' => $aesKey,
            'aesIv' => $aesIv
        ];
        return [
            'Auth' => $encryptedHeader,
            'Key' => $encryptedSalt,
            'requestData' => $encryptedData,
            'secrets' => $secrets
        ];
    }

    /**
     * Decrypt data, the data from the CP response
     *
     * @param array $data
     * @param array $secrets
     * @return array
     */

    public function decryptData($data, $secrets) {

        $aesKey = $secrets['aesKey'];
        $aesIv = $secrets['aesIv'];

        $responseData = $data['returnData'];
        $encrypted = base64_decode($responseData);

        $decryptedData = openssl_decrypt($encrypted, 'aes-128-cbc', $aesKey, OPENSSL_RAW_DATA, $aesIv);
        return json_decode($decryptedData, true);
    }

    /**
     * Encrypt headers using the header public key.
     *
     * @param array $headers
     * @return string
     */
    private function encryptHeadersData(array $headers): string
    {
			$headers = json_encode($headers);
			openssl_public_encrypt($headers, $encryptedData, $this->headerPublicKey);
			return base64_encode(string: $encryptedData);
    }

    /**
     * Create a 16-character hexadecimal salt.
     *
     * @return string
     */
    private function createSalt()
    {
        return bin2hex(openssl_random_pseudo_bytes(8));
    }

    /**
     * Encrypt data using AES.
     *
     * @param string $data
     * @param string $key
     * @return string
     */

    private function encryptDataWithAes(array $data, $key, $iv): string|null
    {
        if(empty($data)) {
            return null;
        }
        $data = json_encode($data);
        $encryptedData = openssl_encrypt($data, 'aes-128-cbc', $key,OPENSSL_RAW_DATA, $iv);
        return base64_encode($encryptedData);
    }

    /**
     * Encrypt the salt using RSA.
     *
     * @param string $salt
     * @return string
     */
    private function encryptSaltWithRsa($salt)
    {
        openssl_public_encrypt($salt, $encryptedSalt, $this->bodyPublicKey);
        return base64_encode($encryptedSalt);
    }

    public function consumeCallback($headerKey, $requestData) {
        $key = base64_decode($headerKey);
        $requestData = base64_decode($requestData);
        $privateKey = $this->payNinjaPrivateKey;
        openssl_private_decrypt($key, $salt, $privateKey);
        $aesKey = $this->generateAesKey($salt)[0];
        $output = openssl_decrypt($requestData, 'AES-128-CBC', $aesKey, OPENSSL_RAW_DATA, $salt);
        $output = json_decode($output, true);
        return $output;
    }
}