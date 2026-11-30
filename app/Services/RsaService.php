<?php

namespace App\Services;

class RsaService
{
    protected $privateKeyPath;
    protected $publicKeyPath;

    public function __construct()
    {
        // Define key storage locations
        $this->privateKeyPath = storage_path('app/keys/private.pem');
        $this->publicKeyPath = storage_path('app/keys/public.pem');
    }

    /**
     * Generates a 2048-bit RSA keypair if keys do not already exist.
     */
    public function generateKeys(): void
    {
        $dir = dirname($this->privateKeyPath);
        if (!file_exists($dir)) {
            mkdir($dir, 0700, true);
        }

        if (!file_exists($this->privateKeyPath) || !file_exists($this->publicKeyPath)) {
            $config = [
                "digest_alg" => "sha256",
                "private_key_bits" => 2048,
                "private_key_type" => OPENSSL_KEYTYPE_RSA,
            ];

            // Generate keypair
            $res = openssl_pkey_new($config);

            // Export private key
            openssl_pkey_export($res, $privKey);

            // Export public key
            $keyDetails = openssl_pkey_get_details($res);
            $pubKey = $keyDetails["key"];

            // Write to files
            file_put_contents($this->privateKeyPath, $privKey);
            file_put_contents($this->publicKeyPath, $pubKey);

            // Set secure permissions
            chmod($this->privateKeyPath, 0600);
            chmod($this->publicKeyPath, 0644);
        }
    }

    /**
     * Retrieves the Private Key.
     */
    public function getPrivateKey(): string
    {
        $this->generateKeys();
        return file_get_contents($this->privateKeyPath);
    }

    /**
     * Retrieves the Public Key.
     */
    public function getPublicKey(): string
    {
        $this->generateKeys();
        return file_get_contents($this->publicKeyPath);
    }

    /**
     * Signs data using the RSA Private Key.
     */
    public function sign(string $data): string
    {
        $privateKey = openssl_pkey_get_private($this->getPrivateKey());
        if (!$privateKey) {
            throw new \RuntimeException('Failed to load private key for signing.');
        }

        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return base64_encode($signature);
    }

    /**
     * Verifies data signature using the RSA Public Key.
     */
    public function verify(string $data, string $signatureBase64): bool
    {
        $publicKey = openssl_pkey_get_public($this->getPublicKey());
        if (!$publicKey) {
            throw new \RuntimeException('Failed to load public key for verification.');
        }

        $signature = base64_decode($signatureBase64);
        $result = openssl_verify($data, $signature, $publicKey, OPENSSL_ALGO_SHA256);
        return $result === 1;
    }
}
