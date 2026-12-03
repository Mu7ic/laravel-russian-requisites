<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * 9-digit BIK of a bank in Russia.
 */
final class Bik extends RequisiteRule
{
    protected function passes(string $value): bool
    {
        return Requisites::isBik($value);
    }

    protected function messageKey(): string
    {
        return 'bik';
    }
}
