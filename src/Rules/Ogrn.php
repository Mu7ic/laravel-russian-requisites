<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * 13-digit OGRN of an organization.
 */
final class Ogrn extends RequisiteRule
{
    protected function passes(string $value): bool
    {
        return Requisites::isOgrn($value);
    }

    protected function messageKey(): string
    {
        return 'ogrn';
    }
}
