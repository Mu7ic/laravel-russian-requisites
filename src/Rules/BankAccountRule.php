<?php

namespace Mu7ic\RussianRequisites\Rules;

use Closure;
use Illuminate\Contracts\Validation\DataAwareRule;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Arr;

/**
 * A bank account is checked together with the BIK of its bank, taken from another field.
 */
abstract class BankAccountRule implements DataAwareRule, ValidationRule
{
    /** @var array<string, mixed> */
    private array $data = [];

    /**
     * @param  string  $bikAttribute  Name of the field with the BIK, in dot notation for nested data.
     */
    public function __construct(private readonly string $bikAttribute) {}

    abstract protected function passes(string $account, string $bik): bool;

    abstract protected function messageKey(): string;

    /**
     * @param  array<string, mixed>  $data
     */
    public function setData(array $data): static
    {
        $this->data = $data;

        return $this;
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $bik = Arr::get($this->data, $this->bikAttribute);

        if (! is_string($value) || ! is_string($bik) || ! $this->passes($value, $bik)) {
            $fail('russian-requisites::validation.'.$this->messageKey())->translate();
        }
    }
}
