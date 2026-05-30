<?php

class Encryption
{
    private const CIPHER    = 'AES-256-CBC';
    private const IV_LENGTH = 16;   // AES block size is always 16 bytes
    private const KEY_SIZE  = 32;   // 32 bytes = 256 bits

    public static function generateRawKey(): string
    {
        return random_bytes(self::KEY_SIZE);
    }

    
    private static function deriveAesKey(string $password): string
    {
        return hash('sha256', $password, true);
    }

    // ── Master KEY encryption (wraps the KEY with the login password) ────────

    /**
     * Encrypt the master KEY for storage in the database.
     * Called once at registration, and again whenever the login password changes.
     *
     * @param string $rawKey   The 32-byte master key (binary)
     * @param string $password The user's plain login password
     * @return string          base64( IV + ciphertext )  — safe for TEXT columns
     */
    public static function encryptKey(string $rawKey, string $password): string
    {
        $aesKey     = self::deriveAesKey($password);
        $iv         = random_bytes(self::IV_LENGTH);
        $ciphertext = openssl_encrypt($rawKey, self::CIPHER, $aesKey, OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            throw new RuntimeException('Key encryption failed.');
        }

        return base64_encode($iv . $ciphertext);
    }

    /**
     * Decrypt the master KEY from the database using the login password.
     * Called at login time — the result is stored in the session.
     *
     * @param string $encoded  base64( IV + ciphertext ) from the DB
     * @param string $password The user's plain login password
     * @return string          The original 32-byte master key (binary)
     */
    public static function decryptKey(string $encoded, string $password): string
    {
        $aesKey     = self::deriveAesKey($password);
        $raw        = base64_decode($encoded, true);
        $iv         = substr($raw, 0, self::IV_LENGTH);
        $ciphertext = substr($raw, self::IV_LENGTH);

        $rawKey = openssl_decrypt($ciphertext, self::CIPHER, $aesKey, OPENSSL_RAW_DATA, $iv);

        if ($rawKey === false) {
            throw new RuntimeException('Key decryption failed — wrong password?');
        }

        return $rawKey;
    }

  

    /**
     * Encrypt a service password using the master KEY.
     * The master KEY is 32 raw bytes — usable directly as an AES-256 key.
     *
     * @param string $plaintext The service password to encrypt
     * @param string $rawKey    32-byte master key (from session)
     * @return string           base64( IV + ciphertext )
     */
    public static function encryptWithKey(string $plaintext, string $rawKey): string
    {
        $iv         = random_bytes(self::IV_LENGTH);
        $ciphertext = openssl_encrypt($plaintext, self::CIPHER, $rawKey, OPENSSL_RAW_DATA, $iv);

        if ($ciphertext === false) {
            throw new RuntimeException('Password encryption failed.');
        }

        return base64_encode($iv . $ciphertext);
    }

    /**
     * Decrypt a saved service password.
     *
     * @param string $encoded  base64( IV + ciphertext ) from the DB
     * @param string $rawKey   32-byte master key (from session)
     * @return string          The original plaintext password
     */
    public static function decryptWithKey(string $encoded, string $rawKey): string
    {
        $raw        = base64_decode($encoded, true);
        $iv         = substr($raw, 0, self::IV_LENGTH);
        $ciphertext = substr($raw, self::IV_LENGTH);

        $plaintext = openssl_decrypt($ciphertext, self::CIPHER, $rawKey, OPENSSL_RAW_DATA, $iv);

        if ($plaintext === false) {
            throw new RuntimeException('Password decryption failed.');
        }

        return $plaintext;
    }
}
