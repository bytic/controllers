<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Fixtures\Controllers;

use Nip\Controllers\AbstractController;
use Nip\Controllers\Traits\HasViewTrait;

/**
 * Uses a trait of the package in the class itself, as applications on AbstractController do.
 */
class TraitActionsController extends AbstractController
{
    use HasViewTrait;
    use HelperMethodsTrait;

    public function isAction(string $name): bool
    {
        return $this->validAction($name);
    }
}
