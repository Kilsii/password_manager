<?php
/**
 * PasswordGenerator  —  generates random passwords with configurable character sets.
 *
 * Satisfies task requirement #5 (marked optional):
 *   "Create own class passwords for generating, according to selected parameters:
 *    secret length, uppercase, lowercase, numbers, special characters quantity"
 *
 * Example: generate(9, 2, 3, 2, 2) might produce  aF$3E.D5s
 *   (2 lowercase, 3 uppercase, 2 special, 2 numbers = 9 total)
 *
 * random_int() is used instead of rand() because it is
 * cryptographically secure (uses OS entropy).
 */
class PasswordGenerator
{
    private const LOWERCASE = 'abcdefghijklmnopqrstuvwxyz';
    private const UPPERCASE = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    private const NUMBERS   = '0123456789';
    private const SPECIAL   = '!@#$%^&*()-_=+[]{}|;:,.?';

    /**
     * Generate a random password.
     *
     * @param int $length     Total character count
     * @param int $lowercase  Number of lowercase letters required
     * @param int $uppercase  Number of uppercase letters required
     * @param int $numbers    Number of digits required
     * @param int $special    Number of special characters required
     *
     * @throws InvalidArgumentException if counts exceed the total length
     */
    public function generate(
        int $length,
        int $lowercase,
        int $uppercase,
        int $numbers,
        int $special
    ): string {
        $total = $lowercase + $uppercase + $numbers + $special;

        if ($total > $length) {
            throw new InvalidArgumentException(
                "Sum of character counts ($total) exceeds total length ($length)."
            );
        }

        $chars = [];

        // Add the exact required characters from each set
        $chars = array_merge(
            $chars,
            $this->pickRandom(self::LOWERCASE, $lowercase),
            $this->pickRandom(self::UPPERCASE, $uppercase),
            $this->pickRandom(self::NUMBERS,   $numbers),
            $this->pickRandom(self::SPECIAL,   $special)
        );

        // Fill any remaining slots with characters from all sets
        $remaining = $length - count($chars);
        $all = self::LOWERCASE . self::UPPERCASE . self::NUMBERS . self::SPECIAL;
        $chars = array_merge($chars, $this->pickRandom($all, $remaining));

        // Shuffle so character types are not grouped at the start
        shuffle($chars);

        return implode('', $chars);
    }

    /**
     * Pick $count random characters from $charset.
     * Uses random_int() for cryptographic quality randomness.
     */
    private function pickRandom(string $charset, int $count): array
    {
        $result = [];
        $max    = strlen($charset) - 1;

        for ($i = 0; $i < $count; $i++) {
            $result[] = $charset[random_int(0, $max)];
        }

        return $result;
    }
}
