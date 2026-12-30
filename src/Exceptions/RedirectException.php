<?php

declare(strict_types=1);

namespace Nip\Controllers\Exceptions;

use Symfony\Component\HttpFoundation\Response;

/**
 * Stops the running action, so that the kernel can send this redirect and finish the request.
 *
 * It is an Error, so that a "catch (\Exception $e)" around a redirect() does not stop it.
 *
 * @internal
 */
final class RedirectException extends \Error
{
    public function __construct(private readonly Response $response)
    {
        parent::__construct('The action stopped with a redirect.');
    }

    public function getResponse(): Response
    {
        return $this->response;
    }
}
