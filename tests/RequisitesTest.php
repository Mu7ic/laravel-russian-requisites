<?php

namespace Mu7ic\RussianRequisites\Tests;

use Mu7ic\RussianRequisites\Requisites;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

/**
 * Valid examples are public requisites of Sberbank and commonly published sample numbers.
 */
class RequisitesTest extends TestCase
{
    #[TestWith(['7707083893', true])]
    #[TestWith(['0274062111', true])]
    #[TestWith(['7707083894', false])]
    #[TestWith(['770708389', false])]
    #[TestWith(['77070838931', false])]
    #[TestWith(['770708389a', false])]
    #[TestWith([' 7707083893', false])]
    public function test_legal_inn(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isLegalInn($value));
    }

    #[TestWith(['500100732259', true])]
    #[TestWith(['500100732258', false])]
    #[TestWith(['500100732269', false])]
    #[TestWith(['50010073225', false])]
    public function test_personal_inn(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isPersonalInn($value));
    }

    public function test_inn_accepts_both_kinds(): void
    {
        $this->assertTrue(Requisites::isInn('7707083893'));
        $this->assertTrue(Requisites::isInn('500100732259'));
        $this->assertFalse(Requisites::isInn('77070838930'));
    }

    #[TestWith(['1027700132195', true])]
    #[TestWith(['1027700132196', false])]
    #[TestWith(['3027700132195', false])]
    #[TestWith(['102770013219', false])]
    public function test_ogrn(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isOgrn($value));
    }

    #[TestWith(['304500116000157', true])]
    #[TestWith(['304500116000158', false])]
    #[TestWith(['104500116000157', false])]
    #[TestWith(['30450011600015', false])]
    public function test_ogrnip(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isOgrnip($value));
    }

    #[TestWith(['773601001', true])]
    #[TestWith(['7736AB001', true])]
    #[TestWith(['7736ab001', false])]
    #[TestWith(['77360100', false])]
    #[TestWith(['A73601001', false])]
    public function test_kpp(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isKpp($value));
    }

    #[TestWith(['11223344595', true])]
    #[TestWith(['112-233-445 95', true])]
    #[TestWith(['112-233-445 96', false])]
    #[TestWith(['1122334459', false])]
    #[TestWith(['001-001-998 00', true])]
    #[TestWith(['112-233-445 9x', false])]
    public function test_snils(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isSnils($value));
    }

    public function test_snils_with_a_checksum_of_100_or_more(): void
    {
        // 999999999: weighted sum 405, 405 % 101 = 1. 123456789: sum 165, 165 % 101 = 64.
        $this->assertTrue(Requisites::isSnils('99999999901'));
        $this->assertTrue(Requisites::isSnils('12345678964'));
        $this->assertFalse(Requisites::isSnils('12345678965'));
    }

    #[TestWith(['044525225', true])]
    #[TestWith(['144525225', false])]
    #[TestWith(['04452522', false])]
    public function test_bik(string $value, bool $isValid): void
    {
        $this->assertSame($isValid, Requisites::isBik($value));
    }

    public function test_settlement_account_is_checked_against_the_bik(): void
    {
        $this->assertTrue(Requisites::isSettlementAccount('40702810938000012345', '044525225'));
        $this->assertFalse(Requisites::isSettlementAccount('40702810838000012345', '044525225'));
        $this->assertFalse(Requisites::isSettlementAccount('40702810938000012345', '044525226'));
        $this->assertFalse(Requisites::isSettlementAccount('4070281093800001234', '044525225'));
        $this->assertFalse(Requisites::isSettlementAccount('40702810938000012345', 'not-a-bik'));
    }

    public function test_correspondent_account_is_checked_against_the_bik(): void
    {
        $this->assertTrue(Requisites::isCorrespondentAccount('30101810400000000225', '044525225'));
        $this->assertFalse(Requisites::isCorrespondentAccount('30101810400000000226', '044525225'));
        $this->assertFalse(Requisites::isCorrespondentAccount('30101810400000000225', '044030653'));
        $this->assertFalse(Requisites::isCorrespondentAccount('40702810938000012345', '044525225'));
    }
}
