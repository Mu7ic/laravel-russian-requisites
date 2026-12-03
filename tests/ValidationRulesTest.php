<?php

namespace Mu7ic\RussianRequisites\Tests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ServiceProvider;
use Mu7ic\RussianRequisites\Rules\Bik;
use Mu7ic\RussianRequisites\Rules\CorrespondentAccount;
use Mu7ic\RussianRequisites\Rules\Inn;
use Mu7ic\RussianRequisites\Rules\Kpp;
use Mu7ic\RussianRequisites\Rules\Ogrn;
use Mu7ic\RussianRequisites\Rules\Ogrnip;
use Mu7ic\RussianRequisites\Rules\SettlementAccount;
use Mu7ic\RussianRequisites\Rules\Snils;
use Mu7ic\RussianRequisites\RussianRequisitesServiceProvider;
use Orchestra\Testbench\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class ValidationRulesTest extends TestCase
{
    /**
     * @return list<class-string<ServiceProvider>>
     */
    protected function getPackageProviders($app): array
    {
        return [RussianRequisitesServiceProvider::class];
    }

    /**
     * @return array<string, array{ValidationRule|string, string, string}>
     */
    public static function rules(): array
    {
        return [
            'inn object' => [new Inn, '7707083893', '7707083894'],
            'inn string' => ['inn', '500100732259', '500100732258'],
            'legal inn object' => [Inn::legal(), '7707083893', '500100732259'],
            'legal inn string' => ['inn_legal', '7707083893', '500100732259'],
            'personal inn object' => [Inn::personal(), '500100732259', '7707083893'],
            'personal inn string' => ['inn_personal', '500100732259', '7707083893'],
            'ogrn object' => [new Ogrn, '1027700132195', '1027700132196'],
            'ogrn string' => ['ogrn', '1027700132195', '1027700132196'],
            'ogrnip object' => [new Ogrnip, '304500116000157', '304500116000158'],
            'ogrnip string' => ['ogrnip', '304500116000157', '304500116000158'],
            'kpp object' => [new Kpp, '773601001', '77360100'],
            'kpp string' => ['kpp', '773601001', '77360100'],
            'snils object' => [new Snils, '112-233-445 95', '112-233-445 96'],
            'snils string' => ['snils', '11223344595', '11223344596'],
            'bik object' => [new Bik, '044525225', '144525225'],
            'bik string' => ['bik', '044525225', '144525225'],
        ];
    }

    #[DataProvider('rules')]
    public function test_rules_accept_valid_and_reject_invalid_values(ValidationRule|string $rule, string $valid, string $invalid): void
    {
        $this->assertTrue(Validator::make(['value' => $valid], ['value' => [$rule]])->passes());
        $this->assertTrue(Validator::make(['value' => $invalid], ['value' => [$rule]])->fails());
    }

    public function test_integers_are_rejected_because_leading_zeros_would_be_lost(): void
    {
        $this->assertTrue(Validator::make(['inn' => 7707083893], ['inn' => [new Inn]])->fails());
        $this->assertTrue(Validator::make(['inn' => 7707083893], ['inn' => 'inn'])->fails());
    }

    /**
     * @return array<string, array{array<string, mixed>}>
     */
    public static function bankAccountRules(): array
    {
        return [
            'objects' => [[
                'account' => [new SettlementAccount('bank.bik')],
                'correspondent' => [new CorrespondentAccount('bank.bik')],
            ]],
            'strings' => [[
                'account' => 'settlement_account:bank.bik',
                'correspondent' => 'correspondent_account:bank.bik',
            ]],
        ];
    }

    /**
     * @param  array<string, mixed>  $rules
     */
    #[DataProvider('bankAccountRules')]
    public function test_bank_accounts_are_checked_against_the_bik_from_another_field(array $rules): void
    {
        $valid = ['bank' => ['bik' => '044525225'], 'account' => '40702810938000012345', 'correspondent' => '30101810400000000225'];

        $this->assertTrue(Validator::make($valid, $rules)->passes());

        $otherBank = Validator::make(['bank' => ['bik' => '044030653']] + $valid, $rules);
        $this->assertSame(['account', 'correspondent'], $otherBank->errors()->keys());

        $this->assertTrue(Validator::make(['bank' => []] + $valid, $rules)->fails());
    }

    public function test_messages_follow_the_current_locale(): void
    {
        App::setLocale('ru');
        $this->assertSame(
            'Поле inn должно содержать корректный ИНН.',
            Validator::make(['inn' => '1'], ['inn' => 'inn'])->errors()->first('inn'),
        );
        $this->assertSame(
            'Поле ogrnip должно содержать корректный ОГРНИП из 15 цифр.',
            Validator::make(['ogrnip' => '1'], ['ogrnip' => [new Ogrnip]])->errors()->first('ogrnip'),
        );

        App::setLocale('en');
        $this->assertSame(
            'The inn field must be a valid INN.',
            Validator::make(['inn' => '1'], ['inn' => 'inn'])->errors()->first('inn'),
        );
        $this->assertSame(
            'The kpp field must be a 9-character KPP.',
            Validator::make(['kpp' => '1'], ['kpp' => [new Kpp]])->errors()->first('kpp'),
        );
    }

    public function test_the_application_can_override_a_message(): void
    {
        App::setLocale('en');
        Lang::addLines(['validation.inn' => 'Check the :attribute, please.'], 'en');

        $this->assertSame(
            'Check the company inn, please.',
            Validator::make(['company_inn' => '1'], ['company_inn' => 'inn'], [], ['company_inn' => 'company inn'])->errors()->first('company_inn'),
        );
    }
}
