<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Fixtures\Controllers;

use Nip\Controllers\Controller;
use Nip\Http\Response\Response;

/**
 * Class ParentActionsController.
 */
class ParentActionsController extends Controller
{
    public function inherited()
    {
        return new Response('inherited');
    }
}
