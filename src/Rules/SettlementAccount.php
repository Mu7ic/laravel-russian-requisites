<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * Settlement account (расчётный счёт) checked against the BIK of its bank.
 */
final class SettlementAccount extends BankAccountRule
{
    protected function passes(string $account, string $bik): bool
    {
        return Requisites::isSettlementAccount($account, $bik);
    }

    protected function messageKey(): string
    {
        return 'settlement_account';
    }
}
