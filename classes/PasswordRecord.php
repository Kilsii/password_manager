<?php

class PasswordRecord extends BaseModel
{
    /**
     * Save a new service password record.
     *
     * @param int    $userId       Logged-in user's ID
     * @param string $rawKey       32-byte master key (from session)
     * @param string $serviceName  e.g. 'Facebook', 'Gmail', 'Netflix'
     * @param string $password     The plaintext password to store
     * @return int                 The new record's database ID
     */
    public function save(int $userId, string $rawKey, string $serviceName, string $password): int
    {
        $encrypted = Encryption::encryptWithKey($password, $rawKey);

        $this->execute(
            'INSERT INTO saved_passwords (user_id, service_name, encrypted_password)
             VALUES (?, ?, ?)',
            [$userId, $serviceName, $encrypted]
        );

        return (int) $this->lastInsertId();
    }

    /**
     * Get all saved passwords for a user.
     * Passwords are decrypted on-the-fly before being returned.
     *
     * @param int    $userId
     * @param string $rawKey  32-byte master key (from session)
     * @return array          Each row has: id, service_name, plain_password, created_at
     */
    public function getAllForUser(int $userId, string $rawKey): array
    {
        $records = $this->fetchAll(
            'SELECT * FROM saved_passwords WHERE user_id = ? ORDER BY created_at DESC',
            [$userId]
        );

        foreach ($records as &$row) {
            $row['plain_password'] = Encryption::decryptWithKey($row['encrypted_password'], $rawKey);
        }
        unset($row); // always unset a reference after a foreach

        return $records;
    }

    /**
     * Delete a record — only if it belongs to the given user (security check).
     */
    public function delete(int $recordId, int $userId): bool
    {
        return $this->execute(
            'DELETE FROM saved_passwords WHERE id = ? AND user_id = ?',
            [$recordId, $userId]
        );
    }
}
