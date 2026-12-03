<?php

namespace Mu7ic\RussianRequisites\Rules;

use Mu7ic\RussianRequisites\Requisites;

/**
 * Correspondent account (корреспондентский счёт) checked against the BIK of the bank.
 */
final class CorrespondentAccount extends BankAccountRule
{
    protected function passes(string $account, string $bik): bool
    {
        return Requisites::isCorrespondentAccount($account, $bik);
    }

    protected function messageKey(): string
    {
        return 'correspondent_account';
    }
}
