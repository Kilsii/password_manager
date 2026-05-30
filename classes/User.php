<?php

class User extends BaseModel
{
    /**
     * Register a new user.
     *
     * @throws RuntimeException if username or email already taken
     */
    public function register(string $username, string $email, string $password): bool
    {
        // 1. Check that username and email are not already in use
        $existing = $this->fetchOne(
            'SELECT id FROM users WHERE username = ? OR email = ?',
            [$username, $email]
        );
        if ($existing) {
            throw new RuntimeException('Username or email is already taken.');
        }

        // 2. Hash the login password with bcrypt (cost 12 is a good balance of speed vs security)
        $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

        // 3. Generate a random 32-byte master KEY
        $rawKey = Encryption::generateRawKey();

        // 4. Encrypt the KEY with the plain password so it can be safely stored in DB
        $encryptedKey = Encryption::encryptKey($rawKey, $password);

        // 5. Insert the new user
        $this->execute(
            'INSERT INTO users (username, email, password_hash, encrypted_key)
             VALUES (?, ?, ?, ?)',
            [$username, $email, $passwordHash, $encryptedKey]
        );

        return true;
    }

   
    public function login(string $username, string $password): ?array
    {
        $user = $this->fetchOne(
            'SELECT * FROM users WHERE username = ?',
            [$username]
        );

        if (!$user) {
            return null;  // username not found
        }

        // password_verify() compares the plain password against the stored bcrypt hash
        if (!password_verify($password, $user['password_hash'])) {
            return null;  // wrong password
        }

        // Decrypt the master KEY using the plain password
        $rawKey = Encryption::decryptKey($user['encrypted_key'], $password);

        return [
            'id'       => (int) $user['id'],
            'username' => $user['username'],
            'email'    => $user['email'],
            // base64_encode because PHP sessions serialize data as strings
            'raw_key'  => base64_encode($rawKey),
        ];
    }

    /**
     * Change the login password.
     * Re-encrypts the master KEY with the new password.
     * The KEY VALUE itself never changes.
     *
     * @throws RuntimeException if old password is incorrect
     */
    public function changePassword(int $userId, string $oldPassword, string $newPassword): bool
    {
        $user = $this->fetchOne('SELECT * FROM users WHERE id = ?', [$userId]);

        if (!$user || !password_verify($oldPassword, $user['password_hash'])) {
            throw new RuntimeException('Current password is incorrect.');
        }

        // Decrypt the KEY using the OLD password — this gives us the raw KEY bytes
        $rawKey = Encryption::decryptKey($user['encrypted_key'], $oldPassword);

        // Re-encrypt the SAME KEY bytes with the NEW password
        $newEncryptedKey = Encryption::encryptKey($rawKey, $newPassword);

        // Hash the new login password
        $newHash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);

        // Update both fields in the database
        $this->execute(
            'UPDATE users SET password_hash = ?, encrypted_key = ? WHERE id = ?',
            [$newHash, $newEncryptedKey, $userId]
        );

        return true;
    }

    /** Find a user by ID — returns only safe fields (no hashes, no keys). */
    public function findById(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT id, username, email, created_at FROM users WHERE id = ?',
            [$id]
        );
    }
}
