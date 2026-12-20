# External Providers for Direct Mail

[![CI](https://github.com/xperseguers/t3ext-direct_mail_userfunc/actions/workflows/ci.yml/badge.svg?branch=master)](https://github.com/xperseguers/t3ext-direct_mail_userfunc/actions/workflows/ci.yml)
[![Latest Stable Version](https://poser.pugx.org/causal/direct_mail_userfunc/v/stable)](https://extensions.typo3.org/extension/direct_mail_userfunc/)
![GitHub license](https://img.shields.io/github/license/xperseguers/t3ext-direct_mail_userfunc.svg?style=flat-square&label=License)
[![Total Downloads](https://poser.pugx.org/causal/direct_mail_userfunc/d/total)](https://packagist.org/packages/causal/direct_mail_userfunc)

This extension adds support for external providers to [Direct Mail](https://github.com/DirectMailTeam/direct_mail).
It extends the types of recipient lists handled by Direct Mail with an entry for parameterized custom lists. These
custom lists are prepared by user functions and may easily reuse your own business logic.

## Compatibility

| Extension | TYPO3 | PHP       | EXT:direct_mail |
|-----------|-------|-----------|-----------------|
| 2.4.x     | 12–13 | 8.1 – 8.4 | 12.x, 13.x      |

The integration with EXT:direct_mail (PSR-14 events `RecipientListCompileMailGroupEvent` and
`DmailCompileMailGroupEvent`) is stable and is expected to work with any TYPO3 v13 fork of the original extension.
It is however only tested against
[our own fork](https://github.com/xperseguers/direct_mail) (branches `12.x` and `13.x`), which is what the continuous
integration uses.

## Full Documentation

Please head to https://docs.typo3.org/p/causal/direct_mail_userfunc/main/en-us/ for the complete extension manual.

## Contributing

Pull requests are welcome. Before submitting one, please make sure that the code style, the static analysis and the
tests pass locally:

```bash
composer install
composer cs     # Check the code style (use "composer csfix" to fix it)
composer stan   # Static analysis (PHPStan)
composer test   # Unit tests
composer test-functional   # Functional tests (set typo3DatabaseDriver=pdo_sqlite to use SQLite)
```

The CI additionally verifies PSR-4 compliance and runs the tests on every supported combination of PHP and TYPO3.

## Security

Please see [SECURITY.md](SECURITY.md) for how to report a vulnerability.
