<?php

namespace Mu7ic\RussianRequisites\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * A rule that checks one requisite on its own. Values must be strings, because an integer
 * would already have lost the leading zeros an INN or SNILS may have.
 */
abstract class RequisiteRule implements ValidationRule
{
    abstract protected function passes(string $value): bool;

    /**
     * Key in the package's validation translations.
     */
    abstract protected function messageKey(): string;

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! $this->passes($value)) {
            $fail('russian-requisites::validation.'.$this->messageKey())->translate();
        }
    }
}
