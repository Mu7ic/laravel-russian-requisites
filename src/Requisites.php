<?php

namespace Mu7ic\RussianRequisites;

/**
 * Format and check digit validation of Russian company and personal requisites.
 *
 * A check digit catches almost every typo and swapped pair of digits, but it cannot tell whether
 * the number was actually issued. Use the official registers when you need that.
 */
final class Requisites
{
    /**
     * An INN of either an organization (10 digits) or an individual or sole trader (12 digits).
     */
    public static function isInn(string $value): bool
    {
        return self::isLegalInn($value) || self::isPersonalInn($value);
    }

    /**
     * A 10-digit INN of an organization.
     */
    public static function isLegalInn(string $value): bool
    {
        if (! self::hasDigits($value, 10)) {
            return false;
        }

        $digits = self::digits($value);

        return self::weightedSum($digits, [2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10 === $digits[9];
    }

    /**
     * A 12-digit INN of an individual, including a sole trader (ИП).
     */
    public static function isPersonalInn(string $value): bool
    {
        if (! self::hasDigits($value, 12)) {
            return false;
        }

        $digits = self::digits($value);

        return self::weightedSum($digits, [7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10 === $digits[10]
            && self::weightedSum($digits, [3, 7, 2, 4, 10, 3, 5, 9, 4, 6, 8]) % 11 % 10 === $digits[11];
    }

    /**
     * A 13-digit OGRN of an organization: the first twelve digits modulo 11, then modulo 10.
     */
    public static function isOgrn(string $value): bool
    {
        return preg_match('/\A[15]\d{12}\z/', $value) === 1
            && self::remainder(substr($value, 0, 12), 11) % 10 === (int) $value[12];
    }

    /**
     * A 15-digit OGRNIP of a sole trader: the first fourteen digits modulo 13, then modulo 10.
     */
    public static function isOgrnip(string $value): bool
    {
        return preg_match('/\A3\d{14}\z/', $value) === 1
            && self::remainder(substr($value, 0, 14), 13) % 10 === (int) $value[14];
    }

    /**
     * A 9-character KPP: tax office code, reason code (digits or capital Latin letters), number.
     * KPP has no check digit, so only the format is checked.
     */
    public static function isKpp(string $value): bool
    {
        return preg_match('/\A\d{4}[\dA-Z]{2}\d{3}\z/', $value) === 1;
    }

    /**
     * An 11-digit SNILS, either bare or written as 123-456-789 01.
     */
    public static function isSnils(string $value): bool
    {
        $snils = preg_replace('/[\s-]/', '', $value) ?? '';

        if (! self::hasDigits($snils, 11)) {
            return false;
        }

        // Numbers up to 001-001-998 were issued before check digits were introduced.
        if ((int) substr($snils, 0, 9) <= 1001998) {
            return true;
        }

        $checksum = self::weightedSum(self::digits($snils), [9, 8, 7, 6, 5, 4, 3, 2, 1]) % 101;

        return ($checksum === 100 ? 0 : $checksum) === (int) substr($snils, 9, 2);
    }

    /**
     * A 9-digit BIK of a bank in Russia, which always starts with 04.
     */
    public static function isBik(string $value): bool
    {
        return preg_match('/\A04\d{7}\z/', $value) === 1;
    }

    /**
     * A 20-digit settlement account (расчётный счёт) opened in the bank with the given BIK.
     */
    public static function isSettlementAccount(string $account, string $bik): bool
    {
        return self::isBik($bik)
            && self::hasDigits($account, 20)
            && self::isAccountKeyValid(substr($bik, -3).$account);
    }

    /**
     * A 20-digit correspondent account (корреспондентский счёт) of the bank with the given BIK.
     */
    public static function isCorrespondentAccount(string $account, string $bik): bool
    {
        return self::isBik($bik)
            && preg_match('/\A301\d{17}\z/', $account) === 1
            && self::isAccountKeyValid('0'.substr($bik, 4, 2).$account);
    }

    private static function isAccountKeyValid(string $number): bool
    {
        $weights = [7, 1, 3];
        $sum = 0;

        foreach (self::digits($number) as $index => $digit) {
            $sum += $digit * $weights[$index % 3] % 10;
        }

        return $sum % 10 === 0;
    }

    private static function hasDigits(string $value, int $length): bool
    {
        return strlen($value) === $length && ctype_digit($value);
    }

    /**
     * @return list<int>
     */
    private static function digits(string $value): array
    {
        return array_map(intval(...), str_split($value));
    }

    /**
     * @param  list<int>  $digits
     * @param  list<int>  $weights
     */
    private static function weightedSum(array $digits, array $weights): int
    {
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += $digits[$index] * $weight;
        }

        return $sum;
    }

    /**
     * Remainder of a long decimal number, without relying on 64-bit integers.
     */
    private static function remainder(string $number, int $divisor): int
    {
        $remainder = 0;

        foreach (str_split($number) as $digit) {
            $remainder = ($remainder * 10 + (int) $digit) % $divisor;
        }

        return $remainder;
    }
}
