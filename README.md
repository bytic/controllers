# Controllers
ByTIC Controller component

[![Latest Version on Packagist](https://img.shields.io/packagist/v/bytic/controllers.svg?style=flat-square)](https://packagist.org/packages/bytic/controllers)
[![Latest Stable Version](https://poser.pugx.org/bytic/controllers/v/stable)](https://packagist.org/packages/bytic/controllers)
[![Latest Unstable Version](https://poser.pugx.org/bytic/controllers/v/unstable)](https://packagist.org/packages/bytic/controllers)

[![Software License](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE)
[![Build Status](https://img.shields.io/travis/bytic/controllers/master.svg?style=flat-square)](https://travis-ci.org/bytic/framework)
[![SensioLabsInsight](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd/mini.png)](https://insight.sensiolabs.com/projects/92329f47-7940-4b14-91e9-45330b887bdd)
[![Quality Score](https://img.shields.io/scrutinizer/g/bytic/controllers.svg?style=flat-square)](https://scrutinizer-ci.com/g/bytic/controllers)
[![StyleCI](https://styleci.io/repos/119902214/shield?branch=master)](https://styleci.io/repos/119902214)
[![Total Downloads](https://img.shields.io/packagist/dt/bytic/controllers.svg?style=flat-square)](https://packagist.org/packages/bytic/controllers)

## Symfony Compatibility

This package now includes **Symfony-compatible controller methods** through the `AbstractController` class, making it easier to write Symfony-style code while maintaining backwards compatibility.

See [SYMFONY_COMPATIBILITY.md](SYMFONY_COMPATIBILITY.md) for detailed documentation on:
- Using Symfony-style methods (`json()`, `render()`, `redirectToRoute()`, etc.)
- Migration guide from `Controller` to `AbstractController`
- Security, forms, and flash message handling
- Differences from Symfony and future migration path

## Which methods are pages

Public methods of your controllers, and of your own traits, can be opened as pages. Mark a public
helper method with an attribute to keep it out:

```php
use Nip\Controllers\Attributes\NotAnAction;

#[NotAnAction]
public function helper() {}
```

## Redirects

`$this->redirect($url)` stops the action, and the kernel sends the response. So middleware and
listeners of the response also run for redirects. Steps after the action, such as `afterAction()`,
are skipped, as in earlier versions.
