# Проверка реквизитов для Laravel: ИНН, ОГРН, ОГРНИП, КПП, СНИЛС, БИК и счета

[![Tests](https://github.com/Mu7ic/laravel-russian-requisites/actions/workflows/tests.yml/badge.svg)](https://github.com/Mu7ic/laravel-russian-requisites/actions/workflows/tests.yml)
[![Latest version](https://img.shields.io/packagist/v/mu7ic/laravel-russian-requisites.svg)](https://packagist.org/packages/mu7ic/laravel-russian-requisites)
[![License](https://img.shields.io/github/license/Mu7ic/laravel-russian-requisites)](LICENSE)

[English version](README.en.md)

Правила валидации Laravel для российских реквизитов с проверкой контрольных чисел. Пакет ловит
опечатки и переставленные цифры ещё в форме, до того как неверный ИНН попадёт в договор, счёт или
закрывающие документы.

| Реквизит | Строковое правило | Объект правила | Что проверяется |
| --- | --- | --- | --- |
| ИНН организации или физлица | `inn` | `new Inn` | 10 или 12 цифр, контрольные числа |
| ИНН организации | `inn_legal` | `Inn::legal()` | 10 цифр, контрольное число |
| ИНН физлица или ИП | `inn_personal` | `Inn::personal()` | 12 цифр, два контрольных числа |
| ОГРН | `ogrn` | `new Ogrn` | 13 цифр, начинается с 1 или 5, контрольное число |
| ОГРНИП | `ogrnip` | `new Ogrnip` | 15 цифр, начинается с 3, контрольное число |
| КПП | `kpp` | `new Kpp` | формат: 4 цифры, 2 цифры или заглавные латинские буквы, 3 цифры |
| СНИЛС | `snils` | `new Snils` | 11 цифр, можно с дефисами и пробелом, контрольное число |
| БИК | `bik` | `new Bik` | 9 цифр, начинается с 04 |
| Расчётный счёт | `settlement_account:поле_бик` | `new SettlementAccount('поле_бик')` | 20 цифр, ключ счёта вместе с БИК |
| Корреспондентский счёт | `correspondent_account:поле_бик` | `new CorrespondentAccount('поле_бик')` | 20 цифр, начинается с 301, ключ вместе с БИК |

Поддерживаются Laravel 12 и 13 и PHP 8.2 и новее.

## Чем отличается от других пакетов

- **Все основные реквизиты в одном пакете.** ИНН, ОГРН, ОГРНИП, КПП, СНИЛС, БИК и оба вида
  счетов, без отдельных зависимостей под каждый номер.
- **Счёт проверяется вместе с БИК.** Ключ расчётного и корреспондентского счёта считается по БИК
  из соседнего поля формы, в том числе вложенного: `settlement_account:bank.bik`.
- **Актуальные версии Laravel.** Пакет поддерживает Laravel 12 и 13 и проверяется на каждой
  связке PHP и Laravel в CI.
- **Удобно подключать.** Есть строковые правила, объекты правил и статические методы для проверки
  без валидатора. Сообщения об ошибках есть на русском и английском.
- **Без внешних запросов.** Всё считается локально по алгоритмам контрольных чисел, без API и
  справочников.
- **Проверенный код.** 58 тестов, PHPStan на максимальном уровне и Pint в CI.

## Установка

```bash
composer require mu7ic/laravel-russian-requisites
```

Сервис-провайдер подключается автоматически.

## Использование

Строковые правила:

```php
$request->validate([
    'inn' => ['required', 'inn'],
    'ogrn' => ['required', 'ogrn'],
    'kpp' => ['nullable', 'kpp'],
    'bik' => ['required', 'bik'],
    'account' => ['required', 'settlement_account:bik'],
    'correspondent_account' => ['required', 'correspondent_account:bik'],
]);
```

Объекты правил, если нужна подсказка IDE:

```php
use Mu7ic\RussianRequisites\Rules\Inn;
use Mu7ic\RussianRequisites\Rules\Ogrnip;
use Mu7ic\RussianRequisites\Rules\SettlementAccount;
use Mu7ic\RussianRequisites\Rules\Snils;

$request->validate([
    'inn' => ['required', Inn::personal()],
    'ogrnip' => ['required', new Ogrnip],
    'snils' => ['required', new Snils],
    'bank.account' => ['required', new SettlementAccount('bank.bik')],
]);
```

Для счетов указывается поле с БИК, в том числе вложенное через точку. Если БИК не заполнен или
неверен, счёт тоже не пройдёт проверку.

Проверку можно вызвать и без валидатора:

```php
use Mu7ic\RussianRequisites\Requisites;

Requisites::isInn('7707083893');                                   // true
Requisites::isOgrnip('304500116000157');                           // true
Requisites::isSettlementAccount('40702810938000012345', '044525225'); // true
```

## Сообщения об ошибках

Сообщения есть на русском и английском и выбираются по текущей локали приложения. Чтобы изменить
текст, добавьте ключ с именем правила в свой `lang/ru/validation.php`:

```php
'inn' => 'Проверьте ИНН: похоже, в нём опечатка.',
```

Или опубликуйте переводы пакета и поправьте их:

```bash
php artisan vendor:publish --tag=russian-requisites-translations
```

## Что важно знать

- Значения должны быть строками. Число вместо строки отклоняется: ИНН и СНИЛС могут начинаться с
  нуля, а у числа ведущие нули теряются.
- Пробелы по краям обрезает стандартный middleware Laravel `TrimStrings`. Внутри значения пробелы
  допускаются только в СНИЛС.
- Контрольное число доказывает, что в номере нет опечатки, но не то, что номер выдан. Существование
  организации проверяйте по ЕГРЮЛ/ЕГРИП или через сервисы ФНС.
- У КПП нет контрольного числа, поэтому проверяется только формат.
- СНИЛС до 001-001-998 выдавались без контрольного числа, такие номера принимаются по формату.

## Разработка

```bash
composer install
composer test
composer analyse
composer format
```

## Автор

Пакет написан и поддерживается [Mu7ic](https://devfolio.su) — разработка на Laravel под ключ:
веб-приложения, админки и интеграции. Если нужна помощь с проектом, пишите через
[devfolio.su](https://devfolio.su/contact).

## Лицензия

MIT, подробнее в файле [LICENSE](LICENSE).
