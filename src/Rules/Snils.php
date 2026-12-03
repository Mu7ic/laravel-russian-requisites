<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * SNILS, bare or written as 123-456-789 01.
 */
final class Snils extends RequisiteRule
{
    protected function passes(string $value): bool
    {
        return Requisites::isSnils($value);
    }

    protected function messageKey(): string
    {
        return 'snils';
    }
}
