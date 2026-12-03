<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * 15-digit OGRNIP of a sole trader.
 */
final class Ogrnip extends RequisiteRule
{
    protected function passes(string $value): bool
    {
        return Requisites::isOgrnip($value);
    }

    protected function messageKey(): string
    {
        return 'ogrnip';
    }
}
