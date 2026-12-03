<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * INN of an organization or an individual; use legal() or personal() to accept only one kind.
 */
final class Inn extends RequisiteRule
{
    private const ANY = 'inn';

    private const LEGAL = 'inn_legal';

    private const PERSONAL = 'inn_personal';

    private string $kind = self::ANY;

    /**
     * Only a 10-digit INN of an organization.
     */
    public static function legal(): self
    {
        $rule = new self;
        $rule->kind = self::LEGAL;

        return $rule;
    }

    /**
     * Only a 12-digit INN of an individual or a sole trader.
     */
    public static function personal(): self
    {
        $rule = new self;
        $rule->kind = self::PERSONAL;

        return $rule;
    }

    protected function passes(string $value): bool
    {
        return match ($this->kind) {
            self::LEGAL => Requisites::isLegalInn($value),
            self::PERSONAL => Requisites::isPersonalInn($value),
            default => Requisites::isInn($value),
        };
    }

    protected function messageKey(): string
    {
        return $this->kind;
    }
}
