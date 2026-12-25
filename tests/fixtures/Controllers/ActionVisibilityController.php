<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Fixtures\Controllers;

use Nip\Http\Response\Response;

/**
 * Class ActionVisibilityController.
 */
class ActionVisibilityController extends ParentActionsController
{
    public function index()
    {
        return new Response('index');
    }

    protected function protectedMethod()
    {
        return new Response('protected');
    }

    private function privateMethod()
    {
        return new Response('private');
    }
}
