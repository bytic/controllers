<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Fixtures\Controllers;

use Nip\Controllers\Attributes\NotAnAction;
use Nip\Http\Response\Response;

trait HelperMethodsTrait
{
    public function fromTrait()
    {
        return new Response('fromTrait');
    }

    #[NotAnAction]
    public function helper()
    {
        return new Response('helper');
    }
}
