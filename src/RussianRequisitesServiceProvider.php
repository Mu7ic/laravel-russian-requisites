<?php

namespace Mu7ic\RussianRequisites;

use Illuminate\Contracts\Translation\Translator;
use Illuminate\Support\Arr;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Factory;
use Illuminate\Validation\Validator;

/**
 * Registers string validation rules, such as 'inn' or 'settlement_account:bik', and their messages.
 */
class RussianRequisitesServiceProvider extends ServiceProvider
{
    /** @var array<string, callable(string): bool> */
    private const SINGLE_VALUE_RULES = [
        'inn' => [Requisites::class, 'isInn'],
        'inn_legal' => [Requisites::class, 'isLegalInn'],
        'inn_personal' => [Requisites::class, 'isPersonalInn'],
        'ogrn' => [Requisites::class, 'isOgrn'],
        'ogrnip' => [Requisites::class, 'isOgrnip'],
        'kpp' => [Requisites::class, 'isKpp'],
        'snils' => [Requisites::class, 'isSnils'],
        'bik' => [Requisites::class, 'isBik'],
    ];

    /**
     * Rules that take the name of the BIK field as their parameter.
     *
     * @var array<string, callable(string, string): bool>
     */
    private const BANK_ACCOUNT_RULES = [
        'settlement_account' => [Requisites::class, 'isSettlementAccount'],
        'correspondent_account' => [Requisites::class, 'isCorrespondentAccount'],
    ];

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'russian-requisites');
        $this->publishes([__DIR__.'/../lang' => $this->app->langPath('vendor/russian-requisites')], 'russian-requisites-translations');

        $this->callAfterResolving('validator', function (Factory $validator): void {
            foreach (self::SINGLE_VALUE_RULES as $rule => $check) {
                $validator->extend($rule, function (string $attribute, mixed $value, array $parameters, Validator $validation) use ($rule, $check): bool {
                    $this->useMessage($validation, $rule);

                    return is_string($value) && $check($value);
                });
            }

            foreach (self::BANK_ACCOUNT_RULES as $rule => $check) {
                $validator->extend($rule, function (string $attribute, mixed $value, array $parameters, Validator $validation) use ($rule, $check): bool {
                    $this->useMessage($validation, $rule);
                    $bikAttribute = $parameters[0] ?? null;
                    $bik = Arr::get($validation->getData(), is_string($bikAttribute) ? $bikAttribute : 'bik');

                    return is_string($value) && is_string($bik) && $check($value, $bik);
                });
            }
        });
    }

    /**
     * Messages are looked up at validation time so they follow the current locale. A message
     * the application defines for the rule in its own lang/validation.php still wins.
     */
    private function useMessage(Validator $validation, string $rule): void
    {
        $message = $this->app->make(Translator::class)->get('russian-requisites::validation.'.$rule);

        $validation->fallbackMessages[$rule] ??= is_string($message) ? $message : $rule;
    }
}
