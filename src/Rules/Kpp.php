<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * 9-character KPP of an organization; only the format can be checked.
 */
final class Kpp extends RequisiteRule
{
    protected function passes(string $value): bool
    {
        return Requisites::isKpp($value);
    }

    protected function messageKey(): string
    {
        return 'kpp';
    }
}
