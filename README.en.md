# Russian requisites validation for Laravel: INN, OGRN, OGRNIP, KPP, SNILS, BIK and bank accounts

[![Tests](https://github.com/Mu7ic/laravel-russian-requisites/actions/workflows/tests.yml/badge.svg)](https://github.com/Mu7ic/laravel-russian-requisites/actions/workflows/tests.yml)
[![Latest version](https://img.shields.io/packagist/v/mu7ic/laravel-russian-requisites.svg)](https://packagist.org/packages/mu7ic/laravel-russian-requisites)
[![License](https://img.shields.io/github/license/Mu7ic/laravel-russian-requisites)](LICENSE)

[Русская версия](README.md)

Laravel validation rules for Russian company and personal identifiers, with check digit validation.
They catch typos and swapped digits in a form before a wrong tax number ends up in a contract or
an invoice.

| Identifier | String rule | Rule object | What is checked |
| --- | --- | --- | --- |
| INN of an organization or individual | `inn` | `new Inn` | 10 or 12 digits, check digits |
| INN of an organization | `inn_legal` | `Inn::legal()` | 10 digits, check digit |
| INN of an individual or sole trader | `inn_personal` | `Inn::personal()` | 12 digits, two check digits |
| OGRN (primary state registration number) | `ogrn` | `new Ogrn` | 13 digits starting with 1 or 5, check digit |
| OGRNIP (same, for sole traders) | `ogrnip` | `new Ogrnip` | 15 digits starting with 3, check digit |
| KPP (tax registration reason code) | `kpp` | `new Kpp` | format: 4 digits, 2 digits or capital Latin letters, 3 digits |
| SNILS (personal insurance number) | `snils` | `new Snils` | 11 digits, optionally with dashes and a space, check number |
| BIK (bank identifier code) | `bik` | `new Bik` | 9 digits starting with 04 |
| Settlement account | `settlement_account:bik_field` | `new SettlementAccount('bik_field')` | 20 digits, account key with the BIK |
| Correspondent account | `correspondent_account:bik_field` | `new CorrespondentAccount('bik_field')` | 20 digits starting with 301, key with the BIK |

Supports Laravel 12 and 13 on PHP 8.2 or newer.

## How it differs from other packages

- **All common identifiers in one package.** INN, OGRN, OGRNIP, KPP, SNILS, BIK and both kinds of
  bank accounts, without a separate dependency for each number.
- **Accounts are checked with the BIK.** The key of a settlement or correspondent account is
  calculated with the BIK from another form field, nested ones included: `settlement_account:bank.bik`.
- **Current Laravel versions.** Laravel 12 and 13 are supported and tested on every PHP and
  Laravel combination in CI.
- **Easy to use.** String rules, rule objects and static methods for checks outside the validator.
  Error messages in Russian and English.
- **No external requests.** Everything is calculated locally from the check digit algorithms, with
  no API or reference data.
- **Tested code.** 58 tests, PHPStan at the max level and Pint in CI.

## Installation

```bash
composer require mu7ic/laravel-russian-requisites
```

The service provider is discovered automatically.

## Usage

```php
use Mu7ic\RussianRequisites\Rules\Inn;
use Mu7ic\RussianRequisites\Rules\SettlementAccount;

$request->validate([
    'inn' => ['required', 'inn'],
    'director_inn' => ['required', Inn::personal()],
    'ogrn' => ['required', 'ogrn'],
    'bik' => ['required', 'bik'],
    'account' => ['required', 'settlement_account:bik'],
    'bank.account' => ['required', new SettlementAccount('bank.bik')],
]);
```

Bank accounts are validated together with the BIK from another field, which may be nested in dot
notation. Without a valid BIK the account fails too.

The checks also work without the validator:

```php
use Mu7ic\RussianRequisites\Requisites;

Requisites::isInn('7707083893');                                      // true
Requisites::isSettlementAccount('40702810938000012345', '044525225'); // true
```

## Messages

Messages are included in Russian and English and follow the application locale. Override one by
adding a key named after the rule to your own `lang/{locale}/validation.php`, or publish the
package translations:

```bash
php artisan vendor:publish --tag=russian-requisites-translations
```

## Good to know

- Values must be strings. Integers are rejected, because an INN or SNILS may start with a zero.
- A valid check digit means the number has no typo, not that it was ever issued. Use the official
  registers (EGRUL/EGRIP) when you need to know that the company exists.
- KPP has no check digit, so only its format is validated.
- SNILS numbers up to 001-001-998 were issued without a check number and are accepted by format.

## Author

Built and maintained by [Mu7ic](https://devfolio.su), a Laravel developer for web applications,
admin panels and integrations. Need help with a project? Get in touch at
[devfolio.su](https://devfolio.su/contact).

## License

MIT, see [LICENSE](LICENSE).
