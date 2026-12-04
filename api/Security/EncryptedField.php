<?php

namespace FaithGuard\Security;

use InvalidArgumentException;
use RuntimeException;

final class EncryptedField
{
    private $key;

    public function __construct(string $base64Key)
    {
        $key = base64_decode($base64Key, true);
        if ($key === false || strlen($key) !== 32) {
            throw new InvalidArgumentException('The configured encryption key must decode to 32 bytes.');
        }

        $this->key = $key;
    }

    public function encrypt(string $plaintext): array
    {
        $nonce = random_bytes(12);
        $tag = '';
        $ciphertext = openssl_encrypt(
            $plaintext,
            'aes-256-gcm',
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            '',
            16
        );

        if ($ciphertext === false || strlen($tag) !== 16) {
            throw new RuntimeException('Unable to encrypt private data.');
        }

        return [
            'ciphertext' => $ciphertext,
            'nonce' => $nonce,
            'auth_tag' => $tag,
        ];
    }

    public function decrypt($ciphertext, string $nonce, string $tag): string
    {
        if (is_resource($ciphertext)) {
            $ciphertext = stream_get_contents($ciphertext);
        }
        if (!is_string($ciphertext) || strlen($nonce) !== 12 || strlen($tag) !== 16) {
            throw new InvalidArgumentException('Encrypted data is malformed.');
        }

        $plaintext = openssl_decrypt(
            $ciphertext,
            'aes-256-gcm',
            $this->key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            ''
        );

        if ($plaintext === false) {
            throw new RuntimeException('Unable to decrypt private data.');
        }

        return $plaintext;
    }
}
